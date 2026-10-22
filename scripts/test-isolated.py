#!/usr/bin/env python3
"""Run regression on a disposable DB containing schema/catalogs only, never on working data."""
from pathlib import Path
import datetime,json,os,re,runpy,secrets,socket,subprocess,sys,tempfile,time
ROOT=Path(__file__).resolve().parent.parent
if os.environ.get('POLI_TEST_MODE'):raise SystemExit('No se permite anidar entornos de prueba.')
m=runpy.run_path(str(ROOT/'scripts/dev.py'),run_name='dev_module');cfg=m['prepare']();m['db_start'](cfg)
PG=m['PG'];PHP=m['PHP'];sql=m['sql'];db='pconsultorio_pruebas_'+secrets.token_hex(4)
folder=Path(tempfile.mkdtemp(prefix=datetime.datetime.now().strftime('%Y%m%d-%H%M%S-'),dir=ROOT/'.local/backups'))
# The only data copied are catalogs/configuration; people, users and clinical rows never enter the test copy.
catalogs=['medic.cie10','medic.schema_versions','public.grado','public.unidad','public.configuracion_memo','public.migrations']
connection=['-h',cfg['DB_HOST'],'-p',cfg['DB_PORT'],'-U',cfg['DB_USER']];env=os.environ.copy();env['PGPASSWORD']=cfg['DB_PASSWORD']
def run(args,**kw):return subprocess.run([str(x) for x in args],cwd=ROOT,env=env,check=True,**kw)
def source_fingerprint():
 return sql(cfg,"SELECT md5(string_agg(x,'' ORDER BY x)) FROM (SELECT 'personal:'||p::text x FROM public.personal p UNION ALL SELECT 'users:'||u::text FROM public.users u UNION ALL SELECT 'paciente:'||p::text FROM medic.paciente p UNION ALL SELECT 'historial:'||h::text FROM medic.historial h) rows")
before=source_fingerprint();created=False;web=None;result=1
try:
 run([PG/'pg_dump',*connection,'-d',cfg['DB_NAME'],'-Fc','--schema-only','-f',folder/'schema.dump'])
 args=[PG/'pg_dump',*connection,'-d',cfg['DB_NAME'],'-Fc','--data-only','-f',folder/'catalogos.dump']
 for table in catalogs:args+=['-t',table]
 run(args)
 sql(cfg,'CREATE DATABASE "'+db+'" OWNER pconsultorio_owner TEMPLATE template0',True);created=True
 for dump in ['schema.dump','catalogos.dump']:
  run([PG/'pg_restore','-h',m['SOCKET'],'-p',cfg['DB_PORT'],'-U','postgres','--role=pconsultorio_owner','-d',db,'--no-owner','--no-privileges','--exit-on-error',folder/dump],stdout=subprocess.DEVNULL)
 with socket.socket() as sock:sock.bind(('127.0.0.1',0));port=sock.getsockname()[1]
 test=dict(cfg,DB_NAME=db,APP_BASE_URL='http://127.0.0.1:'+str(port)+'/',DEV_PASSWORD='Prueba-'+secrets.token_hex(10),APP_KEY=secrets.token_hex(32))
 config=folder/'config.json';config.write_text(json.dumps(test));config.chmod(0o600)
 env.update(test);env.update(POLI_TEST_MODE='1',POLI_TEST_CONFIG=str(config),POLI_TEST_ADMIN_HOST=str(m['SOCKET']),POLI_TEST_ADMIN_USER='postgres')
 maintenance=dict(env,MAINTENANCE_DB_USER='postgres',MAINTENANCE_DB_HOST=str(m['SOCKET']),MAINTENANCE_DB_PASSWORD='')
 subprocess.run([str(PHP),str(ROOT/'scripts/asegurar-permisos.php'),'--apply'],env=maintenance,cwd=ROOT,check=True,stdout=subprocess.DEVNULL)
 run([PHP,ROOT/'scripts/seed.php'],stdout=subprocess.DEVNULL)
 with (folder/'web.log').open('w') as log:
  web_env={k:v for k,v in env.items() if not k.startswith(('MAINTENANCE_','POLI_TEST_ADMIN_'))}
  web=subprocess.Popen([str(PHP),'-d','opcache.enable_cli=0','-d','display_errors=1','-d','log_errors=1','-d','error_reporting=32767','-S','127.0.0.1:'+str(port),'-t',str(ROOT),str(ROOT/'dev-router.php')],cwd=ROOT,env=web_env,stdout=log,stderr=subprocess.STDOUT)
 for _ in range(100):
  if web.poll() is not None:raise RuntimeError('El servidor aislado no inició.')
  if m['port_open'](port):break
  time.sleep(.1)
 else:raise RuntimeError('El servidor aislado no responde.')
 print('Pruebas aisladas en '+db+'; los datos de trabajo se conservan.',flush=True)
 process=run([sys.executable,ROOT/'scripts/dev.py','test']);result=process.returncode
finally:
 if web is not None:
  web.terminate()
  try:web.wait(timeout=10)
  except subprocess.TimeoutExpired:web.kill();web.wait()
 if created:
  if not re.fullmatch(r'pconsultorio_pruebas_[a-f0-9]{8}',db):raise RuntimeError('Nombre de base temporal inválido.')
  sql(cfg,'DROP DATABASE "'+db+'" WITH (FORCE)',True)
 private=folder/'config.json'
 if private.exists():private.unlink()
 after=source_fingerprint();unchanged=before==after
 report={'database':db,'created':created,'temporary_database_removed':created,'working_data_unchanged':unchanged,'exit_code':result}
 (ROOT/'.local/pruebas-aislamiento.json').write_text(json.dumps(report,indent=2))
 print('Base de pruebas eliminada. Datos de trabajo '+('sin cambios.' if unchanged else 'cambiaron durante la prueba.'),flush=True)
 if not unchanged:raise RuntimeError('Los datos de trabajo cambiaron durante la prueba; revisar antes de continuar.')
sys.exit(result)
