#!/usr/bin/env python3
"""Levanta POLI Salud sobre una base TEMPORAL con datos ficticios para grabar los tutoriales.

Nunca toca la base de trabajo: copia solo el esquema y los catálogos (igual que las
pruebas aisladas), crea una cuenta ficticia por rol y la elimina al terminar.

Uso:  python3 scripts/tutoriales/entorno-demo.py            (se mantiene hasta Ctrl+C)
La configuración temporal queda en .local/tutoriales-demo.json mientras está activo.
"""
from pathlib import Path
import datetime, json, os, re, runpy, secrets, signal, socket, subprocess, sys, tempfile, time

ROOT = Path(__file__).resolve().parents[2]
if os.environ.get('POLI_TEST_MODE'): raise SystemExit('No se permite anidar entornos de prueba.')
# PostgreSQL en macOS se niega a iniciar sin una configuración regional válida.
os.environ.setdefault('LC_ALL', 'en_US.UTF-8'); os.environ.setdefault('LANG', 'en_US.UTF-8')
m = runpy.run_path(str(ROOT / 'scripts/dev.py'), run_name='dev_module')
cfg = m['prepare'](); m['db_start'](cfg)
PG, PHP, sql = m['PG'], m['PHP'], m['sql']
db = 'pconsultorio_pruebas_' + secrets.token_hex(4)
folder = Path(tempfile.mkdtemp(prefix=datetime.datetime.now().strftime('%Y%m%d-%H%M%S-tutoriales-'), dir=ROOT / '.local/backups'))
catalogs = ['medic.cie10', 'medic.schema_versions', 'public.grado', 'public.unidad', 'public.configuracion_memo', 'public.migrations']
connection = ['-h', cfg['DB_HOST'], '-p', cfg['DB_PORT'], '-U', cfg['DB_USER']]
env = os.environ.copy(); env['PGPASSWORD'] = cfg['DB_PASSWORD']
STATE = ROOT / '.local/tutoriales-demo.json'

# Equipo ficticio que aparece en los videos (nombres inventados, sin relación con personas reales).
EQUIPO = {
    'admin':      ('LAURA',  'MENDOZA', 'ROJAS',  'LIC.'),
    'medico':     ('CARLOS', 'VARGAS',  'QUISPE', 'DR.'),
    'pediatra':   ('ELENA',  'TORREZ',  'LIMA',   'DRA.'),
    'odontologo': ('MARCO',  'SALAZAR', 'PINTO',  'DR.'),
    'psicologo':  ('SOFIA',  'ARANDA',  'CRUZ',   'LIC.'),
    'enfermera':  ('ROSA',   'CHOQUE',  'MAMANI', 'LIC.'),
    'recepcion':  ('ANA',    'FLORES',  'VELASCO','SR.'),
}

def run(args, **kw): return subprocess.run([str(x) for x in args], cwd=ROOT, env=env, check=True, **kw)

def source_fingerprint():
    return sql(cfg, "SELECT md5(string_agg(x,'' ORDER BY x)) FROM (SELECT 'personal:'||p::text x FROM public.personal p UNION ALL SELECT 'users:'||u::text FROM public.users u UNION ALL SELECT 'paciente:'||p::text FROM medic.paciente p UNION ALL SELECT 'historial:'||h::text FROM medic.historial h) rows")

def demo_sql(query):
    e = os.environ.copy(); e['PGPASSWORD'] = ''
    return subprocess.run([str(PG / 'psql'), '-X', '-v', 'ON_ERROR_STOP=1', '-h', str(m['SOCKET']), '-p', cfg['DB_PORT'], '-U', 'postgres', '-d', db, '-At', '-c', query], env=e, check=True, capture_output=True, text=True).stdout.strip()

stop = False
def _stop(*_):
    global stop; stop = True
signal.signal(signal.SIGTERM, _stop); signal.signal(signal.SIGINT, _stop)

before = source_fingerprint(); created = False; web = None
try:
    run([PG / 'pg_dump', *connection, '-d', cfg['DB_NAME'], '-Fc', '--schema-only', '-f', folder / 'schema.dump'])
    args = [PG / 'pg_dump', *connection, '-d', cfg['DB_NAME'], '-Fc', '--data-only', '-f', folder / 'catalogos.dump']
    for table in catalogs: args += ['-t', table]
    run(args)
    sql(cfg, 'CREATE DATABASE "' + db + '" OWNER pconsultorio_owner TEMPLATE template0', True); created = True
    for dump in ['schema.dump', 'catalogos.dump']:
        run([PG / 'pg_restore', '-h', m['SOCKET'], '-p', cfg['DB_PORT'], '-U', 'postgres', '--role=pconsultorio_owner', '-d', db, '--no-owner', '--no-privileges', '--exit-on-error', folder / dump], stdout=subprocess.DEVNULL)
    with socket.socket() as sock: sock.bind(('127.0.0.1', 0)); port = sock.getsockname()[1]
    password = 'Tutorial-' + secrets.token_hex(8)
    demo = dict(cfg, DB_NAME=db, APP_BASE_URL='http://127.0.0.1:' + str(port) + '/', DEV_PASSWORD=password, APP_KEY=secrets.token_hex(32), CI_ENV='production', SESION_MINUTOS='120')
    config = folder / 'config.json'; config.write_text(json.dumps(demo)); config.chmod(0o600)
    env.update(demo); env.update(POLI_TEST_MODE='1', POLI_TEST_CONFIG=str(config), POLI_TEST_ADMIN_HOST=str(m['SOCKET']), POLI_TEST_ADMIN_USER='postgres')
    maintenance = dict(env, MAINTENANCE_DB_USER='postgres', MAINTENANCE_DB_HOST=str(m['SOCKET']), MAINTENANCE_DB_PASSWORD='')
    subprocess.run([str(PHP), str(ROOT / 'scripts/asegurar-permisos.php'), '--apply'], env=maintenance, cwd=ROOT, check=True, stdout=subprocess.DEVNULL)
    run([PHP, ROOT / 'scripts/seed.php'], stdout=subprocess.DEVNULL)
    for user, (nombre, paterno, materno, grado) in EQUIPO.items():
        demo_sql("UPDATE public.personal SET nombre='%s', apellido_paterno='%s', apellido_materno='%s', grado='%s' WHERE ci='DEV-%s'" % (nombre, paterno, materno, grado, user.upper()))
    demo_sql("UPDATE public.destino SET destino_comando='POLICONSULTORIO', unidad='POLICONSULTORIO CENTRAL'")
    with (folder / 'web.log').open('w') as log:
        web_env = {k: v for k, v in env.items() if not k.startswith(('MAINTENANCE_', 'POLI_TEST_ADMIN_'))}
        web = subprocess.Popen([str(PHP), '-d', 'opcache.enable_cli=0', '-d', 'display_errors=0', '-d', 'log_errors=1', '-S', '127.0.0.1:' + str(port), '-t', str(ROOT), str(ROOT / 'dev-router.php')], cwd=ROOT, env=web_env, stdout=log, stderr=subprocess.STDOUT)
    for _ in range(100):
        if web.poll() is not None: raise RuntimeError('El servidor de demostración no inició.')
        if m['port_open'](port): break
        time.sleep(.1)
    else: raise RuntimeError('El servidor de demostración no responde.')
    STATE.write_text(json.dumps({'url': demo['APP_BASE_URL'], 'password': password, 'database': db, 'log': str(folder / 'web.log')})); STATE.chmod(0o600)
    print('Demostración lista en ' + demo['APP_BASE_URL'] + ' (base ' + db + ').', flush=True)
    while not stop and web.poll() is None: time.sleep(.5)
finally:
    if STATE.exists(): STATE.unlink()
    if web is not None:
        web.terminate()
        try: web.wait(timeout=10)
        except subprocess.TimeoutExpired: web.kill(); web.wait()
    if created:
        if not re.fullmatch(r'pconsultorio_pruebas_[a-f0-9]{8}', db): raise RuntimeError('Nombre de base temporal inválido.')
        sql(cfg, 'DROP DATABASE "' + db + '" WITH (FORCE)', True)
    private = folder / 'config.json'
    if private.exists(): private.unlink()
    unchanged = before == source_fingerprint()
    print('Base de demostración eliminada. Datos de trabajo ' + ('sin cambios.' if unchanged else 'CAMBIARON: revisar.'), flush=True)
