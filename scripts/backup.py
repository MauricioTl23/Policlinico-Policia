#!/usr/bin/env python3
"""Encrypted backups, verified recovery and removable-media copy. No live restore command."""
from pathlib import Path
import argparse,contextlib,datetime as dt,hashlib,json,os,re,secrets,shutil,socket,subprocess,sys,tarfile,tempfile,time,uuid
ROOT=Path(__file__).resolve().parent.parent
LOCAL=ROOT/'.local';CONFIG=LOCAL/'backup-config.json';STATE=LOCAL/'backup-state.json'
UTC=dt.timezone.utc
class BackupError(Exception):pass
class BackupBusy(BackupError):pass
@contextlib.contextmanager
def backup_lock(path):
    # OS locks are released even after a crash or power loss; never delete the lock file.
    handle=Path(path).open('a+b')
    try:
        handle.seek(0,os.SEEK_END)
        if handle.tell()==0:handle.write(b'0');handle.flush()
        handle.seek(0)
        try:
            if os.name=='nt':
                import msvcrt
                msvcrt.locking(handle.fileno(),msvcrt.LK_NBLCK,1)
            else:
                import fcntl
                fcntl.flock(handle.fileno(),fcntl.LOCK_EX|fcntl.LOCK_NB)
        except OSError:raise BackupBusy('Ya hay un respaldo en curso.')
        try:yield
        finally:
            handle.seek(0)
            if os.name=='nt':msvcrt.locking(handle.fileno(),msvcrt.LK_UNLCK,1)
            else:fcntl.flock(handle.fileno(),fcntl.LOCK_UN)
    finally:handle.close()
def process_alive(pid):
    if pid<1:return False
    if os.name=='nt':
        import ctypes
        from ctypes import wintypes
        kernel=ctypes.WinDLL('kernel32',use_last_error=True)
        kernel.OpenProcess.argtypes=[wintypes.DWORD,wintypes.BOOL,wintypes.DWORD];kernel.OpenProcess.restype=wintypes.HANDLE
        kernel.GetExitCodeProcess.argtypes=[wintypes.HANDLE,ctypes.POINTER(wintypes.DWORD)]
        kernel.CloseHandle.argtypes=[wintypes.HANDLE]
        handle=kernel.OpenProcess(0x1000,False,pid)
        if not handle:return ctypes.get_last_error()==5
        try:
            code=wintypes.DWORD();return bool(kernel.GetExitCodeProcess(handle,ctypes.byref(code))) and code.value==259
        finally:kernel.CloseHandle(handle)
    try:os.kill(pid,0);return True
    except PermissionError:return True
    except ProcessLookupError:return False

def now():return dt.datetime.now(UTC).isoformat()
def private_json(path,value):
 path=Path(path);path.parent.mkdir(parents=True,exist_ok=True,mode=0o700);tmp=path.with_name(path.name+'.tmp-'+secrets.token_hex(4))
 with tmp.open('x',encoding='utf8') as f:os.chmod(tmp,0o600);json.dump(value,f,ensure_ascii=False,indent=2);f.flush();os.fsync(f.fileno())
 os.replace(tmp,path)
def read_json(path,default=None):
 try:return json.loads(Path(path).read_text(encoding='utf8'))
 except FileNotFoundError:return {} if default is None else default
def sha(path):
 h=hashlib.sha256()
 with Path(path).open('rb') as f:
  for b in iter(lambda:f.read(1048576),b''):h.update(b)
 return h.hexdigest()
def settings():return dict(re.findall(r'^([A-Z_]+)="([^"]*)"$',(ROOT/'.env').read_text(),re.M))
def config():
 if not CONFIG.exists():
  php=shutil.which('php') or '/opt/homebrew/opt/php@8.3/bin/php';pg=shutil.which('pg_dump')
  c={'version':1,'interval_hours':4,'local_days':30,'usb_days':90,'minimum_copies':7,'php':php,'pg_bin':str(Path(pg).parent) if pg else '/opt/homebrew/opt/postgresql@18/bin','key_file':str(LOCAL/'backup-keys/master.key'),'local_dir':str(LOCAL/'backups/managed'),'usb':None,'verify_admin_user':'postgres','verify_admin_host':str(LOCAL/'socket') if sys.platform=='darwin' else '127.0.0.1'}
  private_json(CONFIG,c)
 c=read_json(CONFIG)
 for field in ['interval_hours','local_days','usb_days','minimum_copies']:
  if not isinstance(c.get(field),int) or c[field]<1:raise BackupError('Configuración de retención o intervalo no válida.')
 key=Path(c['key_file']);key.parent.mkdir(parents=True,exist_ok=True,mode=0o700)
 if not key.exists():
  # Never regenerate a missing key when archives already exist.
  if c.get('key_id') or any(Path(c['local_dir']).glob('*.pbackup')):raise BackupError('Falta la clave de respaldos; recupera la clave original.')
  with key.open('xb') as f:os.chmod(key,0o600);f.write(secrets.token_bytes(32));f.flush();os.fsync(f.fileno())
 if key.stat().st_size!=32:raise BackupError('La clave de respaldo no es válida.')
 if c.get('key_id') and c['key_id']!=sha(key):raise BackupError('Se cambió la clave de respaldo; recupera la original.')
 if not c.get('key_id'):c['key_id']=sha(key);private_json(CONFIG,c)
 return c
def env_for(cfg):
 e=os.environ.copy();e.update(cfg);e['PGPASSWORD']=cfg.get('DB_PASSWORD','');return e
def call(args,env=None,**kw):
 p=subprocess.run([str(x) for x in args],env=env,stdout=subprocess.PIPE,stderr=subprocess.PIPE,timeout=1800,**kw)
 if p.returncode:raise BackupError('Falló '+Path(str(args[0])).name+'. Revisa conexión, espacio, permisos y configuración de herramientas.')
 return p.stdout
def conn(cfg):return ['-w','-h',cfg['DB_HOST'],'-p',cfg['DB_PORT'],'-U',cfg['DB_USER']]
def crypto(c,mode,src,dst):
 e=os.environ.copy();e['POLI_BACKUP_KEY']=c['key_file'];call([c['php'],ROOT/'scripts/backup-crypto.php',mode,src,dst],env=e)
def safe_unpack(package,folder):
 allowed={'database.dump','manifest.json','environment.ini','inicializacion.json','source.bundle','backup-config.json'}
 with tarfile.open(package,'r') as tar:
  members=tar.getmembers();names=[m.name for m in members]
  if len(names)!=len(set(names)) or not {'database.dump','manifest.json'}<=set(names) or not set(names)<=allowed:raise BackupError('Contenido del respaldo no válido.')
  for m in members:
   if not m.isfile():raise BackupError('Tipo de archivo de respaldo no válido.')
   with tar.extractfile(m) as src,(Path(folder)/m.name).open('xb') as out:os.chmod(out.name,0o600);shutil.copyfileobj(src,out)
def canonical_constraints(items):
 # pg_dump/restore moves implicit varchar[] -> text[] casts onto each literal.
 # Restrict normalization to exact known arrays; changed roles or constraints still fail.
 known={
  ('medic','historial','historial_persona_coherente'):['PARTICULAR','ESTUDIANTE'],
  ('public','users','users_rol_check'):['Administrador','Comandante','Registro','Revista','Medico General','Pediatra','Odontologo','Psicologo','Enfermera','Administrador Consultorio','Recepcion'],
  ('public','accesos','accesos_resultado_check'):['correcto','fallido','bloqueado','salida','desbloqueado']
 }
 result=[]
 for constraint in items:
  values=known.get((constraint['schema'],constraint['tabla'],constraint['conname']))
  if values:
   before="(ARRAY["+", ".join("'"+v+"'::character varying" for v in values)+"])::text[]"
   after="ARRAY["+", ".join("('"+v+"'::character varying)::text" for v in values)+"]"
   constraint=dict(constraint,definition=constraint['definition'].replace(before,after))
  result.append(constraint)
 return result
def verify(c,cfg,archive):
 """Authenticate, restore only into our newly-created DB, compare every table and constraint."""
 folder=Path(tempfile.mkdtemp(prefix='restore-',dir=LOCAL/'backup-work'));db='pconsultorio_restaura_'+secrets.token_hex(8);created=False
 admin=dict(cfg,DB_USER=c['verify_admin_user'],DB_HOST=c['verify_admin_host'],DB_NAME='postgres',DB_PASSWORD=os.environ.get('BACKUP_ADMIN_PASSWORD',cfg.get('BACKUP_ADMIN_PASSWORD','')))
 pg=Path(c['pg_bin'])
 def command(sql,database='postgres'):return call([pg/'psql',*conn(admin),'-X','-v','ON_ERROR_STOP=1','-At','-d',database,'-c',sql],env_for(admin))
 try:
  crypto(c,'decrypt',archive,folder/'package.tar');safe_unpack(folder/'package.tar',folder)
  manifest=read_json(folder/'manifest.json')
  if manifest.get('format')!=1 or sha(folder/'database.dump')!=manifest.get('dump_sha256'):raise BackupError('El contenido del respaldo no coincide con su manifiesto.')
  call([pg/'pg_restore','--list',folder/'database.dump'])
  owner_name=manifest.get('database_owner',cfg['DB_USER'])
  if not isinstance(owner_name,str) or not re.fullmatch(r'[a-zA-Z_][a-zA-Z0-9_]{0,62}',owner_name):raise BackupError('Propietario de la base de respaldo no válido.')
  owner='"'+owner_name+'"';command('CREATE DATABASE "'+db+'" OWNER '+owner+' TEMPLATE template0');created=True
  target=dict(cfg,DB_NAME=db)
  call([pg/'pg_restore',*conn(admin),'--role='+owner_name,'-d',db,'--no-owner','--no-privileges','--single-transaction','--exit-on-error',folder/'database.dump'],env_for(admin))
  reader='"'+cfg['DB_USER'].replace('"','""')+'"'
  command('REVOKE ALL ON DATABASE "'+db+'" FROM PUBLIC; GRANT CONNECT ON DATABASE "'+db+'" TO '+reader+'; GRANT USAGE ON SCHEMA public,medic TO '+reader+'; GRANT SELECT ON ALL TABLES IN SCHEMA public,medic TO '+reader+'; GRANT SELECT ON ALL SEQUENCES IN SCHEMA public,medic TO '+reader,db)
  if manifest.get('source_commit'):
   commit=manifest['source_commit']
   if not isinstance(commit,str) or not re.fullmatch(r'[a-f0-9]{40,64}',commit) or not (folder/'source.bundle').is_file() or sha(folder/'source.bundle')!=manifest.get('source_sha256'):raise BackupError('La copia del código no coincide con su manifiesto.')
   call(['git','clone','--bare',str(folder/'source.bundle'),str(folder/'source-check.git')])
   call(['git','-C',folder/'source-check.git','cat-file','-e',commit+'^{commit}'])
  restored=json.loads(call([c['php'],ROOT/'scripts/backup-db.php','fingerprint'],env_for(target)))
  if restored['tables']!=manifest['tables'] or canonical_constraints(restored['constraints'])!=canonical_constraints(manifest['constraints']):
   private_json(LOCAL/'backup-verify-difference.json',{'tables_differ':[k for k in set(restored['tables'])|set(manifest['tables']) if restored['tables'].get(k)!=manifest['tables'].get(k)],'source_constraints':manifest['constraints'],'restored_constraints':restored['constraints']})
   raise BackupError('La restauración no coincide con las tablas o restricciones originales.')
  return {'verified_at':now(),'tables':len(restored['tables']),'rows':sum(t['count'] for t in restored['tables'].values()),'temporary_database':db,'contents_matched':True,'source_commit':manifest.get('source_commit')}
 finally:
  try:
   if created:
    if not re.fullmatch(r'pconsultorio_restaura_[a-f0-9]{16}',db):raise BackupError('Base de restauración no válida.')
    command('DROP DATABASE "'+db+'" WITH (FORCE)')
  finally:shutil.rmtree(folder)
def usb_folder(c):
 u=c.get('usb')
 if not u:raise BackupError('USB pendiente de configurar.')
 volume=Path(u['volume'])
 if not volume.is_dir() or not volume.is_mount() or volume.stat().st_dev==ROOT.stat().st_dev:raise BackupError('El USB configurado no está conectado.')
 folder=volume/'POLI-Salud-Respaldos'
 if read_json(folder/'.poli-usb.json').get('id')!=u['id']:raise BackupError('No se reconoce el USB configurado.')
 return folder
def copy_usb(c):
 dest=usb_folder(c);copied=[]
 for meta_path in sorted(Path(c['local_dir']).glob('*.json')):
  meta=read_json(meta_path);name=meta.get('filename','')
  if not re.fullmatch(r'poli-\d{8}T\d{6}Z-[a-f0-9]{8}\.pbackup',name) or not meta.get('restore_verified_at'):continue
  src=Path(c['local_dir'])/name
  if not src.is_file() or sha(src)!=meta.get('sha256'):raise BackupError('Una copia local fue modificada; no se copiará al USB.')
  out=dest/name
  if out.exists() and sha(out)==meta['sha256']:copied.append(meta);continue
  tmp=dest/(name+'.partial')
  try:
   with src.open('rb') as inp,tmp.open('wb') as target:os.chmod(tmp,0o600);shutil.copyfileobj(inp,target);target.flush();os.fsync(target.fileno())
   if sha(tmp)!=meta['sha256']:raise BackupError('La copia USB no pasó la comprobación.')
   os.replace(tmp,out);private_json(dest/(name+'.json'),meta);copied.append(meta)
  finally:
   if tmp.exists():tmp.unlink()
 if not copied:raise BackupError('No hay copias locales verificadas para transferir al USB.')
 return {'checked_at':now(),'last_created_at':max(x['created_at'] for x in copied),'copies':len(copied)}
def prune(c):
 # Only managed archives; keep a minimum and delete local copies only if identical on the USB.
 try:usb=usb_folder(c)
 except BackupError:return
 for folder,days in [(Path(c['local_dir']),c['local_days']),(usb,c['usb_days'])]:
  items=sorted(folder.glob('poli-*.pbackup'),key=lambda p:p.stat().st_mtime,reverse=True)
  for p in items[c['minimum_copies']:]:
   meta=read_json(p.with_name(p.name+'.json'))
   if not meta.get('restore_verified_at') or time.time()-p.stat().st_mtime<days*86400:continue
   if folder!=usb and (not (usb/p.name).is_file() or sha(usb/p.name)!=meta.get('sha256')):continue
   if sha(p)!=meta.get('sha256'):continue
   p.unlink();p.with_name(p.name+'.json').unlink()
def run(c,cfg,if_due=False):
 state=read_json(STATE);last=state.get('local',{}).get('created_at');due=not last or (dt.datetime.now(UTC)-dt.datetime.fromisoformat(last)).total_seconds()>=c['interval_hours']*3600
 if if_due and not due:
  state['external_mode']='manual';state.pop('usb_error',None);private_json(STATE,state);return state
 work=Path(tempfile.mkdtemp(prefix='backup-',dir=LOCAL/'backup-work'));snapshot=None
 try:
  state['last_attempt']=now();private_json(STATE,state)
  if shutil.disk_usage(LOCAL).free<512*1024*1024:raise BackupError('Hay menos de 512 MB libres para preparar el respaldo.')
  snapshot=subprocess.Popen([c['php'],str(ROOT/'scripts/backup-db.php'),'snapshot'],env=env_for(cfg),stdin=subprocess.PIPE,stdout=subprocess.PIPE,stderr=subprocess.PIPE)
  # The exporter holds a read-only transaction open until pg_dump completes.
  raw=snapshot.stdout.readline()
  if not raw:raise BackupError('No se pudo abrir la instantánea de respaldo.')
  data=json.loads(raw);snap=data.pop('snapshot')
  if not re.fullmatch(r'[A-Fa-f0-9-]+',snap):raise BackupError('Instantánea no válida.')
  call([Path(c['pg_bin'])/'pg_dump',*conn(cfg),'-d',cfg['DB_NAME'],'-Fc','--snapshot='+snap,'-f',work/'database.dump'],env_for(cfg))
  snapshot.communicate(b'close\n',timeout=30)
  if snapshot.returncode:raise BackupError('No se pudo cerrar la instantánea.')
  manifest=dict(data,format=1,created_at=now(),database=cfg['DB_NAME'],dump_sha256=sha(work/'database.dump'))
  commit=call(['git','rev-parse','HEAD'],cwd=ROOT).decode().strip()
  dirty=bool(call(['git','status','--porcelain'],cwd=ROOT).strip())
  call(['git','bundle','create',work/'source.bundle','--all','HEAD'],cwd=ROOT)
  manifest.update(source_commit=commit,source_dirty=dirty,source_sha256=sha(work/'source.bundle'))
  private_json(work/'manifest.json',manifest)
  with tarfile.open(work/'package.tar','w') as tar:
   for name in ['database.dump','manifest.json','source.bundle']:tar.add(work/name,arcname=name)
   tar.add(CONFIG,arcname='backup-config.json')
   tar.add(ROOT/'.env',arcname='environment.ini')
   if (LOCAL/'inicializacion.json').exists():tar.add(LOCAL/'inicializacion.json',arcname='inicializacion.json')
  name='poli-'+dt.datetime.now(UTC).strftime('%Y%m%dT%H%M%SZ')+'-'+secrets.token_hex(4)+'.pbackup'
  crypto(c,'encrypt',work/'package.tar',work/'encrypted.pbackup')
  check=verify(c,cfg,work/'encrypted.pbackup')
  folder=Path(c['local_dir']);folder.mkdir(parents=True,exist_ok=True,mode=0o700);os.replace(work/'encrypted.pbackup',folder/name)
  meta={'format':1,'filename':name,'created_at':manifest['created_at'],'sha256':sha(folder/name),'restore_verified_at':check['verified_at'],'bytes':(folder/name).stat().st_size}
  private_json(folder/(name+'.json'),meta);state.update(local=meta,restore=check,last_error=None)
  state['external_mode']='manual';state.pop('usb_error',None)
  private_json(STATE,state);return state
 except Exception as e:
  state.update(last_error=str(e) if isinstance(e,BackupError) else 'El respaldo no pudo completarse. Revisa conexión, espacio y permisos.',failed_at=now());private_json(STATE,state);raise
 finally:
  if snapshot and snapshot.poll() is None:snapshot.kill();snapshot.communicate()
  shutil.rmtree(work)
def bind_usb(c,volume):
 volume=Path(volume).resolve()
 if not volume.is_dir() or not volume.is_mount() or volume.stat().st_dev==ROOT.stat().st_dev:raise BackupError('Selecciona la raíz de un USB montado, en otro dispositivo.')
 folder=volume/'POLI-Salud-Respaldos';folder.mkdir(exist_ok=True,mode=0o700);marker=folder/'.poli-usb.json'
 identity=read_json(marker).get('id') or str(uuid.uuid4());private_json(marker,{'id':identity,'application':'POLI Salud'})
 c['usb']={'volume':str(volume),'id':identity,'device':volume.stat().st_dev};private_json(CONFIG,c)
def main():
 parser=argparse.ArgumentParser();parser.add_argument('action',choices=['run','verify','recover-files','status','bind-usb','copy-usb','watch']);parser.add_argument('--if-due',action='store_true');parser.add_argument('--file');parser.add_argument('--volume');parser.add_argument('--web-pid',type=int);args=parser.parse_args()
 os.umask(0o077);LOCAL.mkdir(exist_ok=True,mode=0o700);(LOCAL/'backup-work').mkdir(exist_ok=True,mode=0o700)
 if args.action=='status':print(json.dumps(read_json(STATE),ensure_ascii=False,indent=2));return
 if args.action=='watch':
  if not args.web_pid:parser.error('Falta --web-pid')
  while process_alive(args.web_pid):
   subprocess.run([sys.executable,str(Path(__file__)), 'run','--if-due'],stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL)
   for _ in range(300):
    if not process_alive(args.web_pid):return
    time.sleep(1)
  return
 with backup_lock(LOCAL/'backup.lock'):
  c=config();cfg=settings()
  if args.action=='bind-usb':
   if not args.volume:parser.error('Falta --volume')
   bind_usb(c,args.volume);print('USB vinculado.');return
  if args.action=='copy-usb':
   state=read_json(STATE)
   try:state['usb']=copy_usb(c);state.pop('manual_usb_error',None);prune(c)
   except Exception:
    state['manual_usb_error']='No se pudo completar la copia manual al USB.';private_json(STATE,state);raise
   private_json(STATE,state);print('Copia manual al USB verificada.');return
  if args.action in ['verify','recover-files']:
   if not args.file:parser.error('Falta --file')
   archive=Path(args.file).resolve();result=verify(c,cfg,archive)
   if args.action=='recover-files':
    parent=LOCAL/'recuperaciones';parent.mkdir(exist_ok=True,mode=0o700)
    destination=Path(tempfile.mkdtemp(prefix=dt.datetime.now(UTC).strftime('%Y%m%dT%H%M%S-'),dir=parent))
    try:
     crypto(c,'decrypt',archive,destination/'package.tar');safe_unpack(destination/'package.tar',destination);(destination/'package.tar').unlink()
    except Exception:shutil.rmtree(destination);raise
    print('Archivos recuperados en una carpeta privada nueva: '+str(destination)+'; la base activa no se modificó.')
   print(json.dumps(result,ensure_ascii=False));return
  result=run(c,cfg,args.if_due);print('Copia local verificada.' if result.get('local') else 'Sin copia local.');print('La copia externa al USB se realiza manualmente.')
if __name__=='__main__':
 try:main()
 except BackupBusy as error:print(str(error));sys.exit(3)
 except Exception as error:
  message=str(error) if isinstance(error,BackupError) else 'Respaldo no completado; revisa conexión, espacio y permisos.'
  try:
   state=read_json(STATE);state.update(**({'manual_usb_error':message} if len(sys.argv)>1 and sys.argv[1]=='copy-usb' else {'last_error':message,'failed_at':now()}));private_json(STATE,state)
  except OSError:pass
  print('ERROR: '+message,file=sys.stderr);sys.exit(1)
