#!/usr/bin/env python3
"""Instala el ZIP en una base desechable y prueba sus siete roles; nunca inicializa la base de trabajo."""
from pathlib import Path
import argparse,hashlib,http.cookiejar,json,os,re,runpy,secrets,socket,subprocess,sys,tempfile,time,urllib.request,zipfile
ROOT=Path(__file__).resolve().parent.parent
m=runpy.run_path(str(ROOT/'scripts/dev.py'),run_name='module')
p=argparse.ArgumentParser();p.add_argument('--zip',required=True);args=p.parse_args()
source=m['settings']();cfg=None;db='pconsultorio_pruebas_'+secrets.token_hex(4);created=False;web=None;checks=[];exit_code=1
PHP=m['PHP'];PG=m['PG']
def check(name,passed):
 checks.append({'name':name,'passed':bool(passed)});print(('OK  ' if passed else 'FAIL ')+name,flush=True)
 if not passed:raise RuntimeError('Falló: '+name)
def invoke(command,env=None,cwd=ROOT,ok=True):
 result=subprocess.run([str(x) for x in command],env=env,cwd=cwd,capture_output=True)
 if ok and result.returncode:raise RuntimeError('Falló '+Path(str(command[0])).name+'; salida privada conservada solo durante la prueba.')
 return result
def fingerprint():return json.loads(invoke([PHP,ROOT/'scripts/backup-db.php','fingerprint']).stdout)
before=fingerprint()
try:
 with tempfile.TemporaryDirectory(prefix='poli-prueba-entrega-') as td:
  private=Path(td)
  with zipfile.ZipFile(args.zip) as z:
   names=z.namelist();check('ZIP sin rutas peligrosas',all(not Path(n).is_absolute() and '..' not in Path(n).parts and (i.external_attr>>16)&0o170000!=0o120000 for n,i in zip(names,z.infolist())))
   z.extractall(private)
  folder=next(private.glob('POLI-Salud-*'));release=json.loads((folder/'RELEASE.json').read_text())
  check('Paquete sin configuración ni datos privados',not (folder/'.env').exists() and not (folder/'.local').exists() and not any('backup-keys' in n or n.endswith('.pbackup') for n in names))
  check('Paquete sin herramientas de desarrollo',not (folder/'dev-router.php').exists() and not (folder/'scripts/dev.py').exists() and not (folder/'scripts/seed.php').exists() and not list((folder/'scripts').glob('test-*')))
  check('Repositorio operativo de un solo commit',invoke(['git','-C',folder,'rev-list','--count','HEAD']).stdout.strip()==b'1')
  check('Repositorio operativo sin cambios',not invoke(['git','-C',folder,'status','--porcelain']).stdout.strip())
  installer=[sys.executable,folder/'scripts/instalar.py'];options=['--php',PHP,'--pg-bin',PG]
  invoke([*installer,'verificar']);check('Todos los hashes de la entrega coinciden',True)
  changed=folder/'assets/css/clinico.css';original=changed.read_bytes();changed.write_bytes(original+b'\n/* cambio de prueba */\n')
  check('El verificador detecta archivos alterados',invoke([*installer,'verificar'],ok=False).returncode!=0);changed.write_bytes(original)
  invoke([*installer,'requisitos',*options]);check('Herramientas y extensiones disponibles',True)
  m['sql'](source,'CREATE DATABASE "'+db+'" TEMPLATE template0',True);created=True
  with socket.socket() as sock:sock.bind(('127.0.0.1',0));port=sock.getsockname()[1]
  cfg=dict(source,DB_NAME=db,APP_KEY=secrets.token_hex(32),APP_BASE_URL='http://127.0.0.1:'+str(port)+'/',CI_ENV='production',DEV_PASSWORD='Prueba-'+secrets.token_hex(12))
  env=dict(os.environ,**cfg,MAINTENANCE_DB_HOST=str(m['SOCKET']),MAINTENANCE_DB_USER='postgres',MAINTENANCE_DB_PASSWORD='');env.pop('MAINTENANCE_DB_ROLE',None)
  file=folder/'.env';file.write_text(''.join(k+'="'+v+'"\n' for k,v in cfg.items() if k!='DEV_PASSWORD'));file.chmod(0o600)
  output=invoke([*installer,'inicializar',*options],env=env,cwd=folder).stdout
  check('Instalación desde cero completada',b'Base nueva preparada' in output)
  check('Una sola cuenta y persona iniciales',m['sql'](cfg,'SELECT (SELECT count(*) FROM public.users),(SELECT count(*) FROM public.personal),(SELECT count(*) FROM public.destino)')=='1|1|1')
  check('Sin pacientes ni historiales',m['sql'](cfg,'SELECT (SELECT count(*) FROM medic.paciente)+(SELECT count(*) FROM medic.historial)')=='0')
  check('Catálogos y migraciones presentes',m['sql'](cfg,'SELECT (SELECT count(*)>0 FROM medic.cie10) AND (SELECT count(*)>0 FROM public.grado) AND (SELECT count(*)>0 FROM public.unidad) AND (SELECT count(*)=9 FROM medic.schema_versions)')=='t')
  check('Propiedad independiente de la cuenta web',m['sql'](cfg,"SELECT pg_get_userbyid(datdba) FROM pg_database WHERE datname=current_database()")=='pconsultorio_owner')
  access=folder/'.local/ACCESO-ADMIN-INICIAL.txt';credentials=access.read_text();email=re.search(r'^Cuenta: (.+)$',credentials,re.M).group(1);password=re.search(r'^Contraseña inicial: (.+)$',credentials,re.M).group(1)
  check('Contraseña inicial privada y aleatoria',len(password)==32 and (access.stat().st_mode&0o077)==0 and password.encode() not in output)
  count=m['sql'](cfg,'SELECT count(*) FROM public.users')
  check('Reinstalar rechaza una base existente',invoke([*installer,'inicializar',*options],env=env,cwd=folder,ok=False).returncode!=0 and m['sql'](cfg,'SELECT count(*) FROM public.users')==count)
  runtime={k:v for k,v in env.items() if not k.startswith(('MAINTENANCE_','POLI_TEST_ADMIN_'))}
  router=private/'qa-router.php';router.write_text("<?php\n$root="+json.dumps(str(folder))+";\n$path=rawurldecode(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH)?:'/');\n$file=realpath($root.$path);\nif(preg_match('~^/(assets|bootstrap)/[^.].*\\.(css|js|png|jpe?g|gif|svg|ico|woff2?|ttf|eot|map)$~i',$path)&&$file&&str_starts_with($file,$root.'/')&&is_file($file))return false;\n$_SERVER['SCRIPT_NAME']='/index.php';$_SERVER['SCRIPT_FILENAME']=$root.'/index.php';require $root.'/index.php';\n")
  log=(private/'web.log').open('w');web=subprocess.Popen([str(PHP),'-d','opcache.enable_cli=0','-S','127.0.0.1:'+str(port),'-t',str(folder),str(router)],cwd=folder,env=runtime,stdout=log,stderr=subprocess.STDOUT)
  for _ in range(100):
   if web.poll() is not None:raise RuntimeError('Servidor de prueba finalizado antes del inicio.')
   if m['port_open'](port):break
   time.sleep(.1)
  else:raise RuntimeError('Servidor de prueba no inició.')
  browser=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
  code,body,_=m['request'](browser,cfg['APP_BASE_URL'],'Login/consultar',{'user':email,'pass':password})
  check('Ingreso con administrador recién generado',code==200 and b'data-app-shell' in body and b'login-form' not in body)
  # Solo la base desechable recibe cuentas sintéticas; el paquete no contiene seed.php.
  testconfig=private/'config.json';testconfig.write_text(json.dumps(cfg));testconfig.chmod(0o600)
  testenv=dict(runtime,POLI_TEST_MODE='1',POLI_TEST_CONFIG=str(testconfig),POLI_TEST_ADMIN_HOST=str(m['SOCKET']),POLI_TEST_ADMIN_USER='postgres')
  invoke([PHP,ROOT/'scripts/seed.php'],env=testenv)
  roles=invoke([sys.executable,ROOT/'scripts/test-roles.py'],env=testenv,ok=False)
  (ROOT/'.local/pruebas-entrega-roles.log').write_bytes(roles.stdout+roles.stderr)
  check('Flujos y autorizaciones de los siete roles',roles.returncode==0)
  report=json.loads((ROOT/'.local/pruebas-usuarios.json').read_text());check('Todas las verificaciones por rol correctas',all(x['passed'] for x in report['checks']))
  permissions=invoke([PHP,ROOT/'scripts/test-permisos.php'],env=testenv,ok=False);(ROOT/'.local/pruebas-entrega-permisos.log').write_bytes(permissions.stdout+permissions.stderr)
  check('Permisos restringidos de PostgreSQL',permissions.returncode==0)
  integrity=invoke([PHP,folder/'scripts/audit-integridad.php'],env=runtime,ok=False);(ROOT/'.local/pruebas-entrega-integridad.log').write_bytes(integrity.stdout+integrity.stderr)
  check('Integridad referencial de la base instalada',integrity.returncode==0)
  check('Repositorio permanece limpio tras el uso',not invoke(['git','-C',folder,'status','--porcelain']).stdout.strip())
  print('Verificaciones de roles: '+str(len(report['checks'])),flush=True)
  exit_code=0
finally:
 if web is not None:
  web.terminate()
  try:web.wait(timeout=10)
  except subprocess.TimeoutExpired:web.kill();web.wait()
 if created:
  if not re.fullmatch(r'pconsultorio_pruebas_[a-f0-9]{8}',db):raise RuntimeError('Nombre temporal inválido.')
  m['sql'](source,'DROP DATABASE "'+db+'" WITH (FORCE)',True)
 unchanged=before==fingerprint();check('Base de trabajo conservada íntegra',unchanged)
 result={'checks':checks,'exit_code':exit_code,'working_database_unchanged':unchanged,'temporary_database_removed':created,'database':db}
 (ROOT/'.local/pruebas-entrega.json').write_text(json.dumps(result,ensure_ascii=False,indent=2))
print('Entrega: '+str(len(checks))+' correctas; 0 fallidas.')
sys.exit(exit_code)
