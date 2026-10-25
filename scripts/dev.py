#!/usr/bin/env python3
"""Local macOS development environment. No global PostgreSQL changes."""
from pathlib import Path
import sys, os, re, secrets, subprocess, time, socket, signal, json
import urllib.request, urllib.parse, urllib.error, http.cookiejar

ROOT=Path(__file__).resolve().parent.parent
LOCAL=ROOT/'.local'
PHP=Path('/opt/homebrew/opt/php@8.3/bin/php')
PG=Path('/opt/homebrew/opt/postgresql@18/bin')
PGDATA=LOCAL/'postgres'
SOCKET=LOCAL/'socket'

def run(args, **kw):
    return subprocess.run([str(x) for x in args], cwd=ROOT, check=True, **kw)

def settings():
    test_config=os.environ.get('POLI_TEST_CONFIG')
    if test_config:
        cfg=json.loads(Path(test_config).read_text())
        if os.environ.get('POLI_TEST_MODE')!='1' or not re.fullmatch(r'pconsultorio_pruebas_[a-f0-9]{8}',cfg.get('DB_NAME','')) or cfg.get('DB_HOST')!='127.0.0.1':
            raise RuntimeError('Configuración de pruebas aisladas no válida.')
        return cfg
    return dict(re.findall(r'^([A-Z_]+)="([^"]*)"$', (ROOT/'.env').read_text(), re.M))

def port_open(port):
    with socket.socket() as sock:
        sock.settimeout(.3)
        return sock.connect_ex(('127.0.0.1',int(port)))==0

def prepare():
    if not PHP.exists() or not (PG/'initdb').exists():
        raise RuntimeError('Faltan dependencias: brew install php@8.3 postgresql@18')
    LOCAL.mkdir(exist_ok=True,mode=0o700); LOCAL.chmod(0o700)
    for directory in [SOCKET,ROOT/'application/cache/sessions',ROOT/'application/logs',LOCAL/'backups']:
        directory.mkdir(parents=True,exist_ok=True,mode=0o700)
    if not (ROOT/'.env').exists():
        cfg={'APP_BASE_URL':'http://127.0.0.1:8085/','APP_KEY':secrets.token_hex(32),'DB_HOST':'127.0.0.1','DB_PORT':'55433','DB_NAME':'pconsultorio_dev','DB_USER':'pconsultorio_app','DB_PASSWORD':secrets.token_hex(24),'DEV_PASSWORD':'Clinico-'+secrets.token_hex(6)}
        (ROOT/'.env').write_text(''.join(f'{k}="{v}"\n' for k,v in cfg.items()))
    (ROOT/'.env').chmod(0o600)
    cfg=settings()
    if cfg['DB_HOST']!='127.0.0.1' or cfg['DB_NAME']!='pconsultorio_dev' or cfg['DB_USER']!='pconsultorio_app':
        raise RuntimeError('Estos scripts solo administran la base local pconsultorio_dev.')
    if not re.fullmatch(r'\d+',cfg['DB_PORT']): raise RuntimeError('Puerto invalido')
    if not (LOCAL/'admin-password').exists():
        (LOCAL/'admin-password').write_text(secrets.token_hex(32))
        (LOCAL/'admin-password').chmod(0o600)
    return cfg

def db_running():
    return PGDATA.exists() and subprocess.run([str(PG/'pg_ctl'),'-D',str(PGDATA),'status'],stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL).returncode==0

def db_start(cfg):
    if db_running(): return
    if port_open(cfg['DB_PORT']): raise RuntimeError('El puerto PostgreSQL local esta ocupado.')
    if not (PGDATA/'PG_VERSION').exists():
        with (LOCAL/'initdb.log').open('w') as log:
            run([PG/'initdb','-D',PGDATA,'-U','postgres','--encoding=UTF8','--locale=C','--auth-local=trust','--auth-host=scram-sha-256','--pwfile='+str(LOCAL/'admin-password')],stdout=log,stderr=subprocess.STDOUT)
        with (PGDATA/'postgresql.conf').open('a') as f:
            f.write(f"\nlisten_addresses = '127.0.0.1'\nport = {cfg['DB_PORT']}\nunix_socket_directories = '{str(SOCKET).replace(chr(39),chr(39)*2)}'\ntimezone = 'America/La_Paz'\n")
    run([PG/'pg_ctl','-D',PGDATA,'-l',LOCAL/'postgres.log','-w','start'],stdout=subprocess.DEVNULL)

def sql(cfg, query, admin=False):
    env=os.environ.copy();env['PGPASSWORD']=cfg['DB_PASSWORD']
    return run([PG/'psql','-X','-v','ON_ERROR_STOP=1','-h',SOCKET if admin else cfg['DB_HOST'],'-p',cfg['DB_PORT'],'-U','postgres' if admin else cfg['DB_USER'],'-d','postgres' if admin else cfg['DB_NAME'],'-At','-c',query],env=env,capture_output=True,text=True).stdout.strip()

def maintenance_sql(cfg,query):
    if os.environ.get('POLI_TEST_MODE')!='1' or not re.fullmatch(r'pconsultorio_pruebas_[a-f0-9]{8}',cfg.get('DB_NAME','')):
        raise RuntimeError('La preparación privilegiada de pruebas solo se permite en bases temporales.')
    env=os.environ.copy();env['PGPASSWORD']=''
    return run([PG/'psql','-X','-v','ON_ERROR_STOP=1','-h',SOCKET,'-p',cfg['DB_PORT'],'-U','postgres','-d',cfg['DB_NAME'],'-At','-c',query],env=env,capture_output=True,text=True).stdout.strip()

def maintenance_environment(cfg):
    env=os.environ.copy();env.update(cfg)
    env.update(MAINTENANCE_DB_USER='postgres',MAINTENANCE_DB_HOST=str(SOCKET),MAINTENANCE_DB_PASSWORD='')
    if sql(cfg,"SELECT 1 FROM pg_roles WHERE rolname='pconsultorio_owner'",True):env['MAINTENANCE_DB_ROLE']='pconsultorio_owner'
    return env

def new_test_ci(cfg):
    """Reserve a numeric fixture candidate absent from the existing identity tables."""
    while True:
        candidate='9'+str(secrets.randbelow(10**9)).zfill(9)
        count=sql(cfg,"SELECT (SELECT count(*) FROM public.personal WHERE upper(trim(ci))='"+candidate+"')+(SELECT count(*) FROM medic.paciente WHERE upper(trim(ci))='"+candidate+"')")
        if count=='0': return candidate

def normalize_dump(src,dest):
    # Only rewrite SQL outside COPY blocks: preserve all original record bytes.
    copying=False
    with src.open() as inp,dest.open('w') as out:
        for line in inp:
            if not copying:
                if line.startswith('SET default_with_oids ='): continue
                if re.match(r'^ALTER .+ OWNER TO postgres;\s*$',line): continue
                if re.match(r'^(GRANT|REVOKE) ',line): continue
                if line.startswith('COMMENT ON EXTENSION plpgsql '): continue
            out.write(line)
            if copying and line.rstrip()=='\\.': copying=False
            elif line.startswith('COPY ') and line.rstrip().endswith('FROM stdin;'): copying=True
    dest.chmod(0o600)

def setup():
    cfg=prepare();db_start(cfg)
    if not (LOCAL/'restored.json').exists():
        if sql(cfg,"SELECT 1 FROM pg_database WHERE datname='pconsultorio_dev'",True):
            raise RuntimeError('La base existe sin marca de restauracion. Revisar .local/restore.log; no se sobrescribira.')
        dump=LOCAL/'originales/poli.backup'
        if not dump.exists(): raise RuntimeError('Falta .local/originales/poli.backup descargado de Drive.')
        if not sql(cfg,"SELECT 1 FROM pg_roles WHERE rolname='pconsultorio_app'",True):
            escaped=cfg['DB_PASSWORD'].replace("'","''")
            sql(cfg,f"CREATE ROLE pconsultorio_app LOGIN PASSWORD '{escaped}'",True)
        sql(cfg,'CREATE DATABASE pconsultorio_dev OWNER pconsultorio_app ENCODING \'UTF8\' TEMPLATE template0',True)
        normalized=LOCAL/'restore.sql';normalize_dump(dump,normalized)
        env=os.environ.copy();env['PGPASSWORD']=cfg['DB_PASSWORD']
        with (LOCAL/'restore.log').open('w') as log:
            run([PG/'psql','-X','-v','ON_ERROR_STOP=1','--single-transaction','-h',cfg['DB_HOST'],'-p',cfg['DB_PORT'],'-U',cfg['DB_USER'],'-d',cfg['DB_NAME'],'-f',normalized],env=env,stdout=log,stderr=subprocess.STDOUT)
        (LOCAL/'restored.json').write_text(json.dumps({'source':'poli.backup','database':cfg['DB_NAME'],'restored':time.strftime('%Y-%m-%d %H:%M:%S')}))
    maintenance=maintenance_environment(cfg)
    run([PHP,ROOT/'scripts/migrate.php','--apply'],env=maintenance)
    run([PHP,ROOT/'scripts/asegurar-permisos.php','--apply'],env=maintenance)
    run([PHP,ROOT/'scripts/seed.php'])
    roles={'admin':'Administrador Consultorio','medico':'Medico General','pediatra':'Pediatra','odontologo':'Odontologo','psicologo':'Psicologo','enfermera':'Enfermera','recepcion':'Recepcion'}
    credentials='ACCESO LOCAL DE DESARROLLO\nURL: '+cfg['APP_BASE_URL']+'\nContrasena comun: '+cfg['DEV_PASSWORD']+'\n\n'+'\n'.join(k+'@pconsultorio.test — '+v for k,v in roles.items())+'\n\nSolo para esta base local. No son credenciales originales.\n'
    if not (LOCAL/'inicializacion.json').exists():
        (LOCAL/'ACCESOS-LOCALES.txt').write_text(credentials);(LOCAL/'ACCESOS-LOCALES.txt').chmod(0o600)
    print('Base restaurada y entorno preparado. Accesos: .local/ACCESOS-LOCALES.txt')
    return cfg

def web_process():
    f=LOCAL/'web.pid'
    if not f.exists(): return None
    pid=int(f.read_text())
    proc=subprocess.run(['/bin/ps','-p',str(pid),'-o','command='],capture_output=True,text=True)
    if proc.returncode==0 and str(ROOT/'dev-router.php') in proc.stdout: return pid
    return None

def start_backup_worker(web_pid):
    marker=LOCAL/'backup-watch.json'
    if marker.exists():
        try:
            previous=json.loads(marker.read_text())
            proc=subprocess.run(['/bin/ps','-p',str(previous['pid']),'-o','command='],capture_output=True,text=True)
            if proc.returncode==0 and 'backup.py watch' in proc.stdout and previous['web_pid']==web_pid: return
        except (OSError,ValueError,KeyError): pass
    with (LOCAL/'backup-worker.log').open('a') as log:
        proc=subprocess.Popen([sys.executable,str(ROOT/'scripts/backup.py'),'watch','--web-pid',str(web_pid)],cwd=ROOT,stdout=log,stderr=subprocess.STDOUT,start_new_session=True)
    marker.write_text(json.dumps({'pid':proc.pid,'web_pid':web_pid}));marker.chmod(0o600)

def start():
    if os.environ.get('POLI_TEST_MODE')=='1': return settings()
    cfg=setup()
    port=urllib.parse.urlsplit(cfg['APP_BASE_URL']).port or 80
    if web_process():
        start_backup_worker(web_process());print('Sistema ya iniciado: '+cfg['APP_BASE_URL']);return cfg
    if port_open(port): raise RuntimeError('Puerto web ocupado. No se detendra otro proceso.')
    with (LOCAL/'php-server.log').open('a') as log:
        proc=subprocess.Popen([str(PHP),'-d','opcache.enable_cli=0','-d','display_errors=1','-d','log_errors=1','-d','error_reporting=32767','-S',f'127.0.0.1:{port}','-t',str(ROOT),str(ROOT/'dev-router.php')],cwd=ROOT,stdout=log,stderr=subprocess.STDOUT,start_new_session=True,close_fds=True)
    (LOCAL/'web.pid').write_text(str(proc.pid))
    for _ in range(50):
        if port_open(port): break
        if proc.poll() is not None: raise RuntimeError('PHP no inicio. Revisar .local/php-server.log')
        time.sleep(.1)
    else: raise RuntimeError('PHP no responde. Revisar .local/php-server.log')
    start_backup_worker(proc.pid)
    print('Sistema iniciado: '+cfg['APP_BASE_URL'])
    return cfg

def stop():
    pid=web_process()
    if pid: os.kill(pid,signal.SIGTERM)
    if db_running(): run([PG/'pg_ctl','-D',PGDATA,'-m','fast','-w','stop'],stdout=subprocess.DEVNULL)
    print('Sistema y PostgreSQL local detenidos. Los datos se conservan.')

def request(client,base,path,data=None):
    context=getattr(client,'poli_historial','')
    if data is not None:
        data=dict(data)
        data.setdefault('poli_historial',context)
        data.setdefault('poli_edicion',getattr(client,'poli_edicion',''))
        jar=next(h.cookiejar for h in client.handlers if isinstance(h,urllib.request.HTTPCookieProcessor))
        csrf=next((c.value for c in jar if c.name=='poli_csrf_cookie'),None)
        if csrf is None:
            with client.open(base+'Login',timeout=20) as response: response.read()
            csrf=next((c.value for c in jar if c.name=='poli_csrf_cookie'),None)
        data=dict(data,poli_csrf=csrf)
    if data is None and context and 'poli_historial=' not in path:
        path+=('&' if '?' in path else '?')+urllib.parse.urlencode({'poli_historial':context})
    payload=urllib.parse.urlencode(data).encode() if data is not None else None
    try:
        with client.open(base+path,data=payload,timeout=20) as r:
            body=r.read()
            rendered=re.search(rb'<meta name="poli-historial" content="([^"]*)"',body)
            if rendered is not None: client.poli_historial=rendered.group(1).decode('ascii')
            edition=re.search(rb'<meta name="poli-edicion" content="([^"]*)"',body)
            if edition is not None:
                import html
                client.poli_edicion=html.unescape(edition.group(1).decode('ascii'))
            return r.status,body,r.headers
    except urllib.error.HTTPError as e: return e.code,e.read(),e.headers

def tests():
    if os.environ.get('POLI_TEST_MODE')!='1':
        run([sys.executable,ROOT/'scripts/test-isolated.py']);return
    run([sys.executable,ROOT/'scripts/test-portabilidad.py'])
    cfg=start();base=cfg['APP_BASE_URL'];checks=[]
    def check(name,condition):
        checks.append((name,condition));print(('OK  ' if condition else 'FAIL ')+name)
    client=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
    code,body,_=request(client,base,'');check('Pantalla de ingreso',code==200 and b'login-form' in body)
    errors=[b'A PHP Error',b'Fatal error',b'Deprecated',b'Warning:',b'Database Error',b'An uncaught Exception']
    check('Ingreso sin errores PHP',not any(x in body for x in errors))
    for path in ['assets/css/bootstrap.min.css','assets/js/jquery.min.js']:
        code,body,_=request(client,base,path);check('Recurso '+path,code==200 and len(body)>100)
    for path in ['.env','.local/originales/poli.backup','scripts/seed.php','application/config/database.php','.git/config','assets/no-existe.js']:
        code,body,_=request(client,base,path);check('Archivo privado/inexistente bloqueado: '+path,code==404)
    code,body,_=request(client,base,'Paciente/listaparticular');check('Sin sesion vuelve al ingreso',b'login-form' in body)
    for path in ['Estadisticas','Estadisticas/exportar']:
        code,body,_=request(client,base,path);check('Estadisticas requieren sesion: '+path,b'login-form' in body)
    for user in ['admin','medico','pediatra','odontologo','psicologo','enfermera','recepcion']:
        client=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
        code,body,_=request(client,base,'Login/consultar',{'user':user+'@pconsultorio.test','pass':cfg['DEV_PASSWORD']})
        check('Ingreso rol '+user,code==200 and b'data-app-shell' in body and not any(x in body for x in errors))
        if user=='admin':
            check('Menu de estadisticas para administrador',b'href="'+(base+'Estadisticas').encode()+b'"' in body)
            code,stats,_=request(client,base,'Estadisticas')
            check('Panel de estadisticas',code==200 and b'data-stat="consultas"' in stats and not any(x in stats for x in errors))
            code,stats,_=request(client,base,'Estadisticas?desde=2020-01-01&hasta=2020-12-31')
            check('Estadisticas del historial',code==200 and b'data-stat="consultas"' in stats and not any(x in stats for x in errors))
            code,csv,headers=request(client,base,'Estadisticas/exportar?desde=2020-01-01&hasta=2020-12-31')
            check('CSV agregado de estadisticas',code==200 and 'text/csv' in headers.get('Content-Type','') and csv.startswith(b'\xef\xbb\xbf') and 'Consultas registradas'.encode() in csv)
            for query in ['desde=2026-02-30&hasta=2026-03-01','desde=2020-02-02&hasta=2020-02-01','desde[]=2020-01-01&hasta=2020-12-31','desde=1900-01-01&hasta=2020-01-01']:
                code,_,_=request(client,base,'Estadisticas?'+query);check('Rango invalido rechazado: '+query,code==400)
            for path in ['Paciente/listasegurado','Paciente/listabeneficiario','Paciente/listaparticular','Informe/informe_med','Informe/informe_est','Informe/informe_ped','Informe/informe_odn','Informe/informe_psi']:
                code,body,_=request(client,base,path)
                check(path,code==200 and b'data-app-shell' in body and not any(x in body for x in errors))
            ci=new_test_ci(cfg)
            form={'ci':ci,'nombre':'PRUEBA AUTOMATICA','paterno':'DESARROLLO','materno':'LOCAL','tipo':'PARTICULAR','lugar':'EXTERNO','fechanac':'2000-01-01','genero':'MASCULINO','civil':'SOLTERO','lugarnac':'ORURO','profesion':'PRUEBA','telefono':'0','celular':'0','direc':'ENTORNO LOCAL','sangre':'O+'}
            code,body,_=request(client,base,'Paciente/crearParticular',form)
            row=sql(cfg,"SELECT p.id_paciente,h.id_historial FROM medic.paciente p JOIN medic.historial h ON h.fk_id_paciente=p.id_paciente AND h.tipo='PARTICULAR' WHERE p.ci='"+ci+"'")
            check('Registro de paciente desde la aplicacion',code==200 and bool(row) and not any(x in body for x in errors))
            if row:
                patient,history=map(int,row.split('|'))
                try:
                    code,body,_=request(client,base,'Menu/datosPaciente/'+str(history))
                    check('Abrir historial nuevo',code==200 and not any(x in body for x in errors))
                    code,body,_=request(client,base,'Paciente/infopaciente')
                    check('Leer datos del paciente por AJAX',code==200 and ci.encode() in body and not any(x in body for x in errors))
                    form.update({'idpac':str(patient),'nombre':'PRUEBA EDITADA'})
                    code,body,_=request(client,base,'Paciente/updatePart',form)
                    check('Editar paciente desde la aplicacion',code==200 and sql(cfg,'SELECT nombre FROM medic.paciente WHERE id_paciente='+str(patient))=='Prueba Editada' and not any(x in body for x in errors))
                    code,body,headers=request(client,base,'Impresion/prueba',{'antecedente':'on','fisico':'on','bucal':'on','familiar':'on'})
                    if not body.startswith(b'%PDF-'): (LOCAL/'pdf-error.html').write_bytes(body)
                    check('Generar PDF del historial',code==200 and body.startswith(b'%PDF-') and headers.get('Content-Type','').split(';')[0] in ('application/pdf','application/x-download') and body.rstrip().endswith(b'%%EOF'))
                finally:
                    cleanup='BEGIN;'
                    for table in ['responsable','odontograma','bucal','fisico','antecedente','historial_psi']:
                        cleanup+='DELETE FROM medic.'+table+' WHERE fk_id_historial='+str(history)+';'
                    cleanup+='DELETE FROM medic.historial WHERE id_historial='+str(history)+';DELETE FROM medic.paciente WHERE id_paciente='+str(patient)+';COMMIT;'
                    sql(cfg,cleanup)
        if user!='admin':
            check('Estadisticas ocultas para '+user,b'href="'+(base+'Estadisticas').encode()+b'"' not in body)
            for path in ['Estadisticas','Estadisticas/exportar']:
                code,_,_=request(client,base,path);check('Acceso a estadisticas denegado: '+user+' '+path,code==403)
        code,body,_=request(client,base,'Login/salir',{});check('Salida rol '+user,b'login-form' in body)
    for login in [{'user':'admin@pconsultorio.test','pass':'incorrecta'},{'user':"' OR 1=1 --",'pass':cfg['DEV_PASSWORD']}]:
        code,body,_=request(client,base,'Login/consultar',login)
        check('Credenciales invalidas rechazadas',code==200 and 'La cuenta o la contraseña no son correctas'.encode() in body and not any(x in body for x in errors))
    run([PHP,ROOT/'scripts/db-check.php'])
    run([PHP,ROOT/'scripts/test-permisos.php'])
    run([PHP,ROOT/'scripts/test-estadisticas.php'])
    run([sys.executable,ROOT/'scripts/test-roles.py'])
    run([sys.executable,ROOT/'scripts/test-cuentas.py'])
    run([sys.executable,ROOT/'scripts/test-recepcion.py'])
    run([sys.executable,ROOT/'scripts/test-trazabilidad.py'])
    run([PHP,ROOT/'scripts/test-trazabilidad.php'])
    run([PHP,ROOT/'scripts/test-validacion.php'])
    run([sys.executable,ROOT/'scripts/test-validacion.py'])
    run([PHP,ROOT/'scripts/test-integridad.php'])
    run([sys.executable,ROOT/'scripts/test-integridad.py'])
    run([sys.executable,ROOT/'scripts/test-integridad-concurrencia.py'])
    run([sys.executable,ROOT/'scripts/test-seguridad.py'])
    run([sys.executable,ROOT/'scripts/test-altas.py'])
    run([sys.executable,ROOT/'scripts/test-edicion.py'])
    run([sys.executable,ROOT/'scripts/test-pdf.py'])
    run([sys.executable,ROOT/'scripts/test-anulacion.py'])
    run([sys.executable,ROOT/'scripts/test-sesion.py'])
    run([sys.executable,ROOT/'scripts/test-listas.py'])
    run([sys.executable,ROOT/'scripts/test-contexto.py'])
    run([sys.executable,ROOT/'scripts/test-edicion-concurrente.py'])
    run(['node',ROOT/'scripts/test-busqueda-js.js'])
    run([sys.executable,ROOT/'scripts/test-acceso.py'])
    run([sys.executable,ROOT/'scripts/test-despliegue.py'])
    run([PHP,ROOT/'scripts/audit-integridad.php'])
    phpfiles=list((ROOT/'system').rglob('*.php'))+list((ROOT/'application').rglob('*.php'))+[ROOT/'index.php',ROOT/'dev-router.php']+list((ROOT/'scripts').glob('*.php'))
    for file in phpfiles: run([PHP,'-l',file],stdout=subprocess.DEVNULL,stderr=subprocess.PIPE)
    check('Sintaxis PHP: '+str(len(phpfiles))+' archivos',True)
    result={'date':time.strftime('%Y-%m-%d %H:%M:%S'),'checks':[{'name':n,'passed':v} for n,v in checks]}
    (LOCAL/'ultimo-test.json').write_text(json.dumps(result,ensure_ascii=False,indent=2))
    if not all(v for _,v in checks): raise RuntimeError('Hay pruebas fallidas. Revisar .local/php-server.log')
    print(f'Pruebas completadas: {len(checks)} comprobaciones HTTP/sintaxis y CRUD PostgreSQL.')

def backup():
    cfg=prepare();db_start(cfg)
    result=subprocess.run([sys.executable,str(ROOT/'scripts/backup.py'),'run'],cwd=ROOT)
    if result.returncode==1: raise RuntimeError('El respaldo falló. Consulta Respaldos o .local/backup-state.json.')
    if result.returncode==2: print('Advertencia: copia local comprobada; falta completar la copia USB.')


def status():
    print('Web: '+('iniciada' if web_process() else 'detenida'))
    print('PostgreSQL local: '+('iniciado' if db_running() else 'detenido'))
    if (ROOT/'.env').exists(): print('URL: '+settings()['APP_BASE_URL'])

if __name__=='__main__':
    try:
        action=sys.argv[1] if len(sys.argv)>1 else 'status'
        actions={'setup':setup,'start':start,'stop':stop,'test':tests,'backup':backup,'status':status}
        if action not in actions: raise RuntimeError('Usar: setup | start | stop | test | backup | status')
        actions[action]()
    except Exception as exc:
        print('ERROR: '+str(exc),file=sys.stderr);sys.exit(1)
