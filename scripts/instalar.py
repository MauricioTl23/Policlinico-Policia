#!/usr/bin/env python3
"""Verificación y preparación de una instalación nueva. No inicia servicios ni reemplaza bases existentes."""
from pathlib import Path
import argparse,hashlib,json,os,re,shutil,subprocess,sys
ROOT=Path(__file__).resolve().parent.parent
class InstallError(Exception):pass
def call(args,env=None,input=None):
 p=subprocess.run([str(x) for x in args],cwd=ROOT,env=env,input=input,stdout=subprocess.PIPE,stderr=subprocess.PIPE)
 if p.returncode:raise InstallError('Falló '+Path(str(args[0])).name+'. Comprueba herramientas, conexión y permisos. No se vació ninguna base existente.')
 return p.stdout

def verify():
 p=ROOT/'RELEASE.json'
 if not p.exists():raise InstallError('Falta RELEASE.json: utiliza el paquete de entrega generado desde Git.')
 release=json.loads(p.read_text())
 for name,digest in release['files'].items():
  path=ROOT/name
  if Path(name).is_absolute() or '..' in Path(name).parts or path.is_symlink() or not path.is_file() or hashlib.sha256(path.read_bytes()).hexdigest()!=digest:raise InstallError('Archivo ausente o modificado: '+name)
 return release

def settings():
 file=ROOT/'.env';cfg=dict(re.findall(r'^([A-Z_]+)="([^"\r\n]*)"$',file.read_text(),re.M)) if file.exists() else {}
 for key in ['APP_BASE_URL','APP_KEY','DB_HOST','DB_PORT','DB_NAME','DB_USER','DB_PASSWORD']:
  value=os.environ.get(key,cfg.get(key,''))
  if not value or 'CAMBIAR' in value or 'generada-por' in value:raise InstallError('Configura '+key+' en el .env privado antes de instalar.')
  cfg[key]=value
 if not re.fullmatch(r'pconsultorio_[a-z0-9_]+',cfg['DB_USER']) or not re.fullmatch(r'[a-zA-Z_][a-zA-Z0-9_]{0,62}',cfg['DB_NAME']):raise InstallError('Usa nombres de base y de cuenta de ejecución válidos y exclusivos del sistema.')
 if not re.fullmatch(r'\d{1,5}',cfg['DB_PORT']) or not 1<=int(cfg['DB_PORT'])<=65535:raise InstallError('DB_PORT no válido.')
 if len(cfg['APP_KEY'])<32:raise InstallError('APP_KEY debe ser una clave nueva de al menos 32 caracteres aleatorios.')
 return cfg

def main():
 parser=argparse.ArgumentParser();parser.add_argument('action',choices=['verificar','requisitos','inicializar']);parser.add_argument('--php',default=shutil.which('php'));parser.add_argument('--pg-bin',default=str(Path(shutil.which('psql')).parent) if shutil.which('psql') else None);args=parser.parse_args()
 release=verify();print('Archivos verificados. Versión '+release['version']+'; commit de origen '+release['source_commit'][:12]+'.')
 if args.action=='verificar':return
 if not args.php or not args.pg_bin or not (Path(args.pg_bin)/('psql.exe' if os.name=='nt' else 'psql')).is_file():raise InstallError('Indica --php y --pg-bin con las herramientas del servidor.')
 info=json.loads(call([args.php,'-r',"echo json_encode(['version'=>PHP_VERSION,'extensions'=>get_loaded_extensions()]);"]))
 missing=set(['pgsql','pdo_pgsql','mbstring','gd','iconv','sodium'])-set(info['extensions'])
 if missing:raise InstallError('Faltan extensiones PHP: '+', '.join(sorted(missing)))
 if not info['version'].startswith('8.3.'):raise InstallError('Esta versión se ha preparado para PHP 8.3. Utiliza una revisión de seguridad vigente de esa rama.')
 secure=tuple(map(int,info['version'].split('-')[0].split('.')[:3]))>=(8,3,36)
 print('PHP '+info['version']+'; extensiones requeridas disponibles.')
 if not secure:print('PENDIENTE: actualizar PHP a 8.3.36 o posterior antes de habilitar el servicio web. Este comando solo prepara la base; no publica el sistema.')
 psql=Path(args.pg_bin)/('psql.exe' if os.name=='nt' else 'psql');print(call([psql,'--version']).decode().strip())
 if args.action=='requisitos':return
 cfg=settings();env={k:v for k,v in os.environ.items() if not k.startswith('CI_ENV')};env.update(cfg)
 admin=os.environ.get('MAINTENANCE_DB_USER');host=os.environ.get('MAINTENANCE_DB_HOST',cfg['DB_HOST'])
 if not admin:raise InstallError('Falta MAINTENANCE_DB_USER en este proceso CLI. No uses la cuenta web para importar estructuras.')
 env['PGPASSWORD']=os.environ.get('MAINTENANCE_DB_PASSWORD','')
 conn=[psql,'-w','-X','-v','ON_ERROR_STOP=1','-h',host,'-p',cfg['DB_PORT'],'-U',admin,'-d',cfg['DB_NAME']]
 count=call(conn+['-At','-c',"SELECT count(*) FROM pg_tables WHERE schemaname IN ('public','medic')"],env).decode().strip()
 if count!='0':raise InstallError('La base no está vacía. No se importó ni eliminó ningún registro. Para actualizar una base utiliza migraciones, no inicializar.')
 for name in ['.local','application/cache/sessions','application/logs']:(ROOT/name).mkdir(parents=True,exist_ok=True,mode=0o700)
 if (ROOT/'.local/inicializacion.json').exists():raise InstallError('Esta carpeta ya tiene una instalación inicializada.')
 guard="DO $$ BEGIN IF EXISTS(SELECT 1 FROM pg_tables WHERE schemaname IN ('public','medic')) THEN RAISE EXCEPTION 'Base no vacía'; END IF; END $$;"
 call(conn+['--single-transaction','-c',guard,'-f',ROOT/'database/esquema.sql','-f',ROOT/'database/catalogos.sql'],env)
 # Los scripts PHP reciben los datos web habituales y la conexión CLI de mantenimiento por separado.
 env.pop('PGPASSWORD',None)
 call([args.php,ROOT/'scripts/migrate.php','--apply'],env)
 call([args.php,ROOT/'scripts/asegurar-permisos.php','--apply'],env)
 clean={k:v for k,v in env.items() if not k.startswith('MAINTENANCE_')}
 print(call([args.php,ROOT/'scripts/crear-admin-inicial.php'],clean).decode().strip())
 print('Base nueva preparada; pacientes e historiales vacíos. Configura HTTPS, permisos del servidor y respaldos antes de habilitar el servicio web.')
if __name__=='__main__':
 try:main()
 except (InstallError,ValueError,OSError) as e:print('ERROR: '+str(e),file=sys.stderr);sys.exit(1)
