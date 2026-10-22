#!/usr/bin/env python3
"""Configuración de producción: entorno, errores, logs, cabeceras y bloqueo de archivos privados."""
from pathlib import Path
import runpy,os,re,shutil,socket,subprocess,tempfile,time,urllib.request,urllib.error,http.cookiejar,xml.etree.ElementTree as ET,datetime,stat
ROOT=Path(__file__).resolve().parent.parent
m=runpy.run_path(str(ROOT/'scripts/dev.py'),run_name='dev_module');cfg=m['settings']();request=m['request'];PHP=m['PHP']
checks=[]
def check(name,ok):
 checks.append({'name':name,'passed':bool(ok)});print(('OK  ' if ok else 'FAIL ')+name,flush=True)
def free_port():
 with socket.socket() as s:s.bind(('127.0.0.1',0));return s.getsockname()[1]
def get(url,data=None):
 try:
  with urllib.request.urlopen(urllib.request.Request(url,data=data),timeout=20) as r:return r.status,r.read(),r.headers
 except urllib.error.HTTPError as e:return e.code,e.read(),e.headers
SENSITIVE=['.env','.local/backups/managed/x.pbackup','.local/backup-keys/master.key','.git/config','application/config/database.php','system/core/CodeIgniter.php','scripts/dev.py','scripts/seed.php','migrations/001_integridad.sql','database/esquema.sql','user_guide/index.html','vendor/autoload.php','README.md','DISENO.md','composer.json','composer.lock','license.txt','Iniciar.command','copia.sql','x/y/z.pbackup','x/y/dump.dump','assets/.hidden']
PUBLIC=['index.php','assets/css/clinico.css','assets/js/tema.js','assets/img/polisalud.ico','bootstrap/css/bootstrap.min.css','Paciente/listasegurado','Login/principal','.well-known/acme-challenge/token']
# 1. Reglas de .htaccess evaluadas con las mismas expresiones que Apache
rules=[re.sub(r'\(\?!','(?!',x) for x in re.findall(r'^\s*RewriteRule\s+(\S+)\s+-\s+\[F[^\]]*\]',(ROOT/'.htaccess').read_text(),re.M)]
def denied(path):return any(re.search(r,path,re.I) for r in rules)
check('.htaccess define reglas de bloqueo',len(rules)>=3)
for p in SENSITIVE:check('.htaccess bloquea: '+p,denied(p))
for p in PUBLIC:check('.htaccess no bloquea: '+p,not denied(p))
# 2. web.config (IIS)
ns={'c':''};tree=ET.parse(ROOT/'web.config').getroot()
hidden={e.get('segment') for e in tree.iter('add') if e.get('segment')};blocked={e.get('fileExtension') for e in tree.iter('add') if e.get('allowed')=='false'}
check('web.config oculta carpetas privadas',{'application','system','scripts','migrations','database','.local','.git','user_guide'}<=hidden)
check('web.config bloquea extensiones sensibles',{'.env','.md','.sql','.pbackup','.key','.dump','.py','.ps1'}<=blocked)
check('web.config reescribe hacia index.php',any(e.get('type')=='Rewrite' and 'index.php' in (e.get('url') or '') for e in tree.iter('action')))
# 3. Apache real, si está disponible en el equipo
httpd=shutil.which('httpd') or ('/usr/sbin/httpd' if Path('/usr/sbin/httpd').exists() else None);libdir=Path('/usr/libexec/apache2')
mods=['mpm_prefork','authz_core','authz_host','mime','dir','alias','headers','rewrite','unixd','log_config']
if httpd and all((libdir/('mod_%s.so'%x)).exists() for x in mods):
 tmp=Path(tempfile.mkdtemp(dir=ROOT/'.local'));port=free_port()
 conf="ServerName localhost\nServerRoot \"/usr\"\nListen 127.0.0.1:%d\nPidFile \"%s/httpd.pid\"\nErrorLog \"%s/error.log\"\n"%(port,tmp,tmp)
 conf+=''.join('LoadModule %s_module libexec/apache2/mod_%s.so\n'%(x,x) for x in mods)
 conf+='TypesConfig /private/etc/apache2/mime.types\nDocumentRoot "%s"\n<Directory />\n AllowOverride None\n Require all denied\n</Directory>\n<Directory "%s">\n AllowOverride All\n Require all granted\n</Directory>\n'%(ROOT,ROOT)
 (tmp/'httpd.conf').write_text(conf)
 try:
  subprocess.run([httpd,'-f',str(tmp/'httpd.conf'),'-k','start'],check=True,capture_output=True)
  for _ in range(50):
   try:
    socket.create_connection(('127.0.0.1',port),timeout=.2).close();break
   except OSError:time.sleep(.1)
  url='http://127.0.0.1:%d/'%port
  for p in ['.env','.local/backup-keys/master.key','.git/config','application/config/database.php','system/core/CodeIgniter.php','scripts/dev.py','migrations/001_integridad.sql','database/esquema.sql','README.md','composer.json','user_guide/index.html','nada/falso.pbackup']:
   code,_,_=get(url+p);check('Apache real bloquea: '+p,code==403)
  for p in ['assets/css/clinico.css','assets/js/tema.js','assets/img/polisalud.ico','bootstrap/css/bootstrap.min.css']:
   code,_,h=get(url+p);check('Apache real sirve: '+p,code==200 and h.get('X-Content-Type-Options')=='nosniff' and h.get('X-Frame-Options')=='DENY' and not h.get('X-Powered-By'))
 finally:
  subprocess.run([httpd,'-f',str(tmp/'httpd.conf'),'-k','stop'],capture_output=True);time.sleep(.5);shutil.rmtree(tmp,ignore_errors=True)
else:print('OMITIDO  Apache no está disponible en este equipo; solo se verificaron las reglas.')
# 4. Servidor en modo producción (sin CI_ENV ni router de desarrollo)
def start(extra=None):
 port=free_port();env={k:v for k,v in os.environ.items() if not k.startswith(('MAINTENANCE_','POLI_TEST_ADMIN_'))};env.pop('CI_ENV',None)
 env.update({k:str(v) for k,v in cfg.items() if k.startswith('DB_') or k in ('APP_KEY',)});env['APP_BASE_URL']='http://127.0.0.1:%d/'%port;env.update(extra or {})
 log=tempfile.TemporaryFile();proc=subprocess.Popen([str(PHP),'-d','display_errors=1','-S','127.0.0.1:%d'%port,'-t',str(ROOT),str(ROOT/'index.php')],cwd=ROOT,env=env,stdout=log,stderr=subprocess.STDOUT)
 for _ in range(100):
  try:socket.create_connection(('127.0.0.1',port),timeout=.2).close();break
  except OSError:time.sleep(.1)
 return proc,'http://127.0.0.1:%d/'%port
logs=ROOT/'application/logs';today=logs/('log-'+datetime.date.today().isoformat()+'.php')
proc,url=start()
try:
 code,body,h=get(url);check('Producción: la pantalla de acceso carga',code==200 and b'login-form' in body)
 csp=h.get('Content-Security-Policy','')
 check('Cabecera CSP restringe orígenes y marcos',"default-src 'self'" in csp and "frame-ancestors 'none'" in csp and "object-src 'none'" in csp and 'http' not in csp)
 check('Cabeceras de seguridad completas',h.get('X-Content-Type-Options')=='nosniff' and h.get('X-Frame-Options')=='DENY' and h.get('Referrer-Policy')=='same-origin' and 'camera=()' in h.get('Permissions-Policy','') and h.get('Cross-Origin-Opener-Policy')=='same-origin' and 'no-store' in h.get('Cache-Control',''))
 check('HSTS solo con HTTPS (aquí no se envía)',h.get('Strict-Transport-Security') is None)
 check('No anuncia la versión de PHP',h.get('X-Powered-By') is None)
 code,body,_=get(url+'Inexistente/ruta-secreta');txt=body.decode('utf-8','replace')
 check('Página 404 en español, sin detalles técnicos',code==404 and 'No encontramos esa página' in txt and str(ROOT) not in txt and 'Severity' not in txt and 'Stack' not in txt)
 time.sleep(.2);content=today.read_text() if today.exists() else ''
 check('El error 404 queda en el registro del servidor',today.exists() and 'Inexistente/ruta-secreta' in content)
 check('El registro no es legible por otros usuarios',today.exists() and (today.stat().st_mode & 0o007)==0)
 code,body,_=get(url+'Login/principal');check('Sin sesión no se muestra el resumen',b'login-form' in body or code in (302,303))
 code,body,_=get(url+'application/config/database.php');check('Producción no entrega código de la aplicación',b'<?php' not in body and b'DB_PASSWORD' not in body)
finally:proc.terminate();proc.wait()
# 5. Fallo de base de datos: respuesta genérica, sin credenciales ni rutas
proc,url=start({'DB_PASSWORD':'clave-incorrecta-de-prueba'})
try:
 c=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
 code,body,_=request(c,url,'Login/consultar',{'user':'a@b.c','pass':'x'});txt=body.decode('utf-8','replace')
 check('Sin base de datos: error genérico en español',code==500 and 'No pudimos completar la operación' in txt)
 check('El error no revela usuario, clave ni rutas',all(s not in txt for s in ('pconsultorio_app','clave-incorrecta','FATAL','pgsql',str(ROOT),'password authentication')))
finally:proc.terminate();proc.wait()
# 6. Arranque seguro por defecto
index=(ROOT/'index.php').read_text();router=(ROOT/'dev-router.php').read_text()
check("index.php arranca en producción si nadie indica otro entorno","'production'))" in index.replace(' ','') or "?:'production'" in index.replace(' ',''))
check('Solo el router local usa desarrollo',"'CI_ENV'] = 'development'" in router)
failed=[c for c in checks if not c['passed']]
print('Despliegue: %d Fallidas: %d'%(len(checks),len(failed)))
if failed:raise SystemExit(1)
