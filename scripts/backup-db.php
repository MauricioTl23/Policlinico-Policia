<?php
// Snapshot exporter and read-only fingerprint for a recovery rehearsal.
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require __DIR__.'/environment.php';
try{
 $db=new PDO('pgsql:host='.getenv('DB_HOST').';port='.getenv('DB_PORT').';connect_timeout=10;dbname='.getenv('DB_NAME'),getenv('DB_USER'),getenv('DB_PASSWORD'),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
 $db->beginTransaction();$db->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ READ ONLY');$db->exec("SET LOCAL statement_timeout='300s'");$db->exec("SET LOCAL timezone='America/La_Paz'");$db->exec("SET LOCAL datestyle='ISO, YMD'");
 $quote=fn($s)=>'"'.str_replace('"','""',$s).'"';$rows=[];
 foreach($db->query("SELECT schemaname,tablename FROM pg_tables WHERE schemaname IN ('public','medic') ORDER BY 1,2") as $table){
  $name=$table['schemaname'].'.'.$table['tablename'];$id=$quote($table['schemaname']).'.'.$quote($table['tablename']);
  $row=$db->query("SELECT count(*) total,md5(COALESCE(string_agg(h,'' ORDER BY h),'')) digest FROM (SELECT md5(t::text) h FROM ".$id.' t) s')->fetch(PDO::FETCH_ASSOC);$rows[$name]=['count'=>(int)$row['total'],'digest'=>$row['digest']];
 }
 $constraints=$db->query("SELECT n.nspname schema,t.relname tabla,c.conname,c.contype,c.convalidated,pg_get_constraintdef(c.oid) definition FROM pg_constraint c JOIN pg_class t ON t.oid=c.conrelid JOIN pg_namespace n ON n.oid=t.relnamespace WHERE n.nspname IN ('public','medic') ORDER BY 1,2,3")->fetchAll(PDO::FETCH_ASSOC);
 $report=['tables'=>$rows,'constraints'=>$constraints,'database_owner'=>$db->query('SELECT pg_get_userbyid(datdba) FROM pg_database WHERE datname=current_database()')->fetchColumn()];
 if(($argv[1]??'')==='snapshot'){$report['snapshot']=$db->query('SELECT pg_export_snapshot()')->fetchColumn();}
 echo json_encode($report,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)."\n";flush();
 if(isset($report['snapshot'])){fgets(STDIN);}
 $db->rollBack();
}catch(Throwable $e){fwrite(STDERR,"No se pudo verificar la base de respaldo. Revisa la conexión y los permisos.\n");exit(1);}
