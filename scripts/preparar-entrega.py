#!/usr/bin/env python3
"""Paquete reproducible a partir de un commit limpio. No lee .env, .local ni datos de trabajo."""
from pathlib import Path
import argparse,hashlib,json,os,re,shutil,subprocess,tempfile,zipfile,datetime
ROOT=Path(__file__).resolve().parent.parent
DIRS=('application/','assets/','bootstrap/','system/','migrations/','database/')
FILES={'.htaccess':' .htaccess'.strip(),'web.config':'web.config','index.php':'index.php','license.txt':'license.txt','.env.servidor.example':'.env.example','GUIA-SERVIDOR.md':'GUIA-SERVIDOR.md','PERMISOS-BD.md':'PERMISOS-BD.md'}
SCRIPTS=['environment.php','instalar.py','crear-admin-inicial.php','asegurar-permisos.php','migrate.php','backup.py','backup-db.php','backup-crypto.php','audit-integridad.php','programar-respaldos-windows.ps1']
FILES.update({'scripts/'+n:'scripts/'+n for n in SCRIPTS})
def git(*args):return subprocess.run(['git','-C',str(ROOT),*args],capture_output=True,check=True).stdout

def main():
 p=argparse.ArgumentParser();p.add_argument('--version',required=True);p.add_argument('--output',required=True);args=p.parse_args()
 if not re.fullmatch(r'\d{4}\.\d{2}\.\d{2}-r\d+',args.version):raise SystemExit('Versión inválida.')
 if git('status','--porcelain').strip():raise SystemExit('Confirma los cambios en Git antes de generar una entrega.')
 sha=git('rev-parse','HEAD').decode().strip();stamp=int(git('show','-s','--format=%ct','HEAD').decode());out=Path(args.output).resolve();out.mkdir(parents=True,exist_ok=True)
 name='POLI-Salud-'+args.version;archive=out/(name+'.zip')
 if archive.exists():raise SystemExit('La entrega ya existe; no se sobrescribe.')
 with tempfile.TemporaryDirectory(prefix='poli-entrega-') as td:
  folder=Path(td)/name;folder.mkdir();selected={}
  for item in git('ls-tree','-r','-z','HEAD').split(b'\0'):
   if not item:continue
   meta,path=item.split(b'\t',1);path=path.decode();mode=meta.split()[0]
   if mode==b'120000':raise SystemExit('No se empaquetan enlaces simbólicos: '+path)
   if path in FILES:target=FILES[path]
   elif path.startswith(DIRS):target=path
   else:continue
   if any(x in Path(path).parts for x in ['.local','.git','__pycache__','sessions']) or Path(path).name in ['.DS_Store','Thumbs.db','install.txt']:continue
   if path.startswith(('application/logs/','application/cache/')) and Path(path).name!='index.html':continue
   data=git('show','HEAD:'+path);dest=folder/target;dest.parent.mkdir(parents=True,exist_ok=True);dest.write_bytes(data);selected[target]=hashlib.sha256(data).hexdigest()
  for required in [*FILES.values(),'database/esquema.sql','database/catalogos.sql']:
   if required not in selected:raise SystemExit('Falta archivo de funcionamiento: '+required)
  ignore='.env\n.local/\napplication/cache/*\n!application/cache/index.html\napplication/logs/*\n!application/logs/index.html\n__pycache__/\n*.pyc\n.DS_Store\nThumbs.db\n'
  (folder/'.gitignore').write_text(ignore);selected['.gitignore']=hashlib.sha256(ignore.encode()).hexdigest()
  manifest={'version':args.version,'source_commit':sha,'source_tag':'poli-salud-'+args.version,'php_minimum':'8.3.36','postgresql_major':18,'files':dict(sorted(selected.items()))}
  (folder/'RELEASE.json').write_text(json.dumps(manifest,ensure_ascii=False,indent=2)+'\n')
  env=os.environ.copy();env.update(GIT_AUTHOR_DATE=str(stamp)+' +0000',GIT_COMMITTER_DATE=str(stamp)+' +0000',GIT_CONFIG_NOSYSTEM='1',GIT_CONFIG_GLOBAL=os.devnull)
  def runtime(*a):return subprocess.run(['git','-C',str(folder),*a],env=env,check=True,capture_output=True).stdout
  runtime('init','--initial-branch=codex/entrega');runtime('add','--all');runtime('-c','user.name=POLI Salud','-c','user.email=entregas@poli-salud.local','commit','-m','POLI Salud '+args.version)
  (folder/'.git/index').unlink();runtime('read-tree','HEAD')
  # La copia operativa usa un solo commit para que los respaldos Git funcionen sin incluir el historial de desarrollo.
  for n in ['hooks','logs','description','COMMIT_EDITMSG','index.lock']:
   path=folder/'.git'/n
   if path.is_dir():shutil.rmtree(path)
   elif path.exists():path.unlink()
  date=datetime.datetime.fromtimestamp(stamp,datetime.timezone.utc);zipdate=(max(date.year,1980),date.month,date.day,date.hour,date.minute,date.second)
  with zipfile.ZipFile(archive,'x',zipfile.ZIP_DEFLATED,compresslevel=9) as z:
   for path in sorted(folder.rglob('*')):
    if path.is_file():
     info=zipfile.ZipInfo(name+'/'+path.relative_to(folder).as_posix(),date_time=zipdate);info.compress_type=zipfile.ZIP_DEFLATED;info.external_attr=(0o100644<<16);z.writestr(info,path.read_bytes())
 digest=hashlib.sha256(archive.read_bytes()).hexdigest();(out/(archive.name+'.sha256')).write_text(digest+'  '+archive.name+'\n')
 print(json.dumps({'archive':str(archive),'sha256':digest,'source_commit':sha,'files':len(selected)},indent=2))
if __name__=='__main__':main()
