<?php
if(PHP_SAPI!=='cli'){exit(1);}require __DIR__.'/environment.php';
if(getenv('DB_NAME')!=='pconsultorio_dev'||!in_array(getenv('DB_HOST'),array('127.0.0.1','localhost'),true)){throw new RuntimeException('Este migrador está limitado a la base local de desarrollo.');}
$mode=$argv[1]??'--plan';if(!in_array($mode,array('--plan','--apply'),true)){exit('Usa --plan o --apply.');}
$db=new PDO('pgsql:host='.getenv('DB_HOST').';port='.getenv('DB_PORT').';dbname='.getenv('DB_NAME'),getenv('DB_USER'),getenv('DB_PASSWORD'),array(PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION));
$files=glob(dirname(__DIR__).'/migrations/*.sql');sort($files);
if($mode==='--plan'){
 $exists=$db->query("SELECT to_regclass('medic.schema_versions') IS NOT NULL")->fetchColumn();
 $applied=$exists?$db->query('SELECT version FROM medic.schema_versions')->fetchAll(PDO::FETCH_COLUMN):array();
 foreach($files as $file){echo (in_array(basename($file),$applied,true)?'Aplicada: ':'Pendiente: ').basename($file)."\n";}exit;
}
$db->beginTransaction();
try{
 $db->exec("SELECT pg_advisory_xact_lock(hashtextextended('pconsultorio-migrations',0))");
 $db->exec('CREATE TABLE IF NOT EXISTS medic.schema_versions(version text PRIMARY KEY,checksum text NOT NULL,applied_at timestamptz NOT NULL DEFAULT now())');
 foreach($files as $file){
  $version=basename($file);$checksum=hash_file('sha256',$file);$q=$db->prepare('SELECT checksum FROM medic.schema_versions WHERE version=?');$q->execute(array($version));$old=$q->fetchColumn();
  if($old!==false){if(!hash_equals($old,$checksum)){throw new RuntimeException('La migración aplicada fue modificada: '.$version);}continue;}
  $db->exec(file_get_contents($file));$q=$db->prepare('INSERT INTO medic.schema_versions(version,checksum) VALUES (?,?)');$q->execute(array($version,$checksum));echo 'Aplicada: '.$version."\n";
 }
 $db->commit();echo "Migraciones locales verificadas.\n";
}catch(Throwable $error){if($db->inTransaction()){$db->rollBack();}fwrite(STDERR,'Migración revertida: '.$error->getMessage()."\n");exit(1);}
