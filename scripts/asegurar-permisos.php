<?php
// Aplicar con una conexión de mantenimiento suministrada solo al proceso CLI.
if (PHP_SAPI!=='cli') { http_response_code(404);exit(1); }
require __DIR__.'/environment.php';
$mode=$argv[1]??'--plan';if(!in_array($mode,array('--plan','--apply'),true)){exit("Usa --plan o --apply.\n");}
$app=getenv('DB_USER');$owner='pconsultorio_owner';$database=getenv('DB_NAME');
if(!is_string($app)||!preg_match('/^pconsultorio_[a-z0-9_]+$/D',$app)||$app===$owner||!$database){throw new RuntimeException('La cuenta de ejecución debe ser una cuenta exclusiva de POLI Salud.');}
$maintenance=$mode==='--apply';
if($maintenance&&!getenv('MAINTENANCE_DB_USER')){fwrite(STDERR,"Falta la conexión de mantenimiento del proceso CLI. No uses la cuenta web para aplicar permisos.\n");exit(1);}
$db=new PDO('pgsql:host='.($maintenance?(getenv('MAINTENANCE_DB_HOST')?:getenv('DB_HOST')):getenv('DB_HOST')).';port='.getenv('DB_PORT').';dbname='.$database,
 $maintenance?getenv('MAINTENANCE_DB_USER'):$app,$maintenance?(getenv('MAINTENANCE_DB_PASSWORD')?:''):getenv('DB_PASSWORD'),array(PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION));
$qid=function($v){return '"'.str_replace('"','""',$v).'"';};$a=$qid($app);$o=$qid($owner);$d=$qid($database);
$operational=array('medic.paciente','medic.historial','medic.antecedente','medic.fisico','medic.bucal','medic.responsable','medic.familiar','medic.odontograma',
 'medic.consulta_signo_vital','medic.consulta_m','medic.consulta_o','medic.consulta_psi','medic.historial_psi',
 'public.personal','public.users','public.destino','public.domicilio','public.emergencia','public.grupo_familiar','public.accesos');
if($maintenance){
 if(!$db->query("SELECT rolsuper FROM pg_roles WHERE rolname=current_user")->fetchColumn()){throw new RuntimeException('Aplica la política desde la cuenta administrativa de PostgreSQL.');}
 $db->beginTransaction();
 try{
  $db->exec("SELECT pg_advisory_xact_lock(hashtextextended('pconsultorio-permisos',0))");
  if(!$db->query('SELECT 1 FROM pg_roles WHERE rolname='.$db->quote($owner))->fetchColumn()){$db->exec('CREATE ROLE '.$o.' NOLOGIN NOSUPERUSER NOCREATEDB NOCREATEROLE NOREPLICATION NOBYPASSRLS');}
  $db->exec('ALTER ROLE '.$o.' NOLOGIN NOSUPERUSER NOCREATEDB NOCREATEROLE NOREPLICATION NOBYPASSRLS');
  $db->exec('ALTER ROLE '.$a.' NOSUPERUSER NOCREATEDB NOCREATEROLE NOREPLICATION NOBYPASSRLS NOINHERIT');
  foreach($db->query('SELECT r.rolname FROM pg_auth_members m JOIN pg_roles r ON r.oid=m.roleid JOIN pg_roles u ON u.oid=m.member WHERE u.rolname='.$db->quote($app))->fetchAll(PDO::FETCH_COLUMN) as $role){$db->exec('REVOKE '.$qid($role).' FROM '.$a);}
  $db->exec('ALTER DATABASE '.$d.' OWNER TO '.$o);
  foreach(array('public','medic') as $schema){
   $s=$qid($schema);$db->exec('ALTER SCHEMA '.$s.' OWNER TO '.$o);
   $db->exec('REVOKE ALL ON SCHEMA '.$s.' FROM PUBLIC,'.$a);$db->exec('GRANT USAGE ON SCHEMA '.$s.' TO '.$a);
  }
  $objects=$db->query("SELECT n.nspname,c.relname,c.relkind FROM pg_class c JOIN pg_namespace n ON n.oid=c.relnamespace WHERE n.nspname IN ('public','medic') AND c.relkind IN ('r','p','v','m','S','f') ORDER BY CASE WHEN c.relkind='S' THEN 1 ELSE 0 END,n.nspname,c.relname")->fetchAll(PDO::FETCH_ASSOC);
  foreach($objects as $row){$kind=array('S'=>'SEQUENCE','v'=>'VIEW','m'=>'MATERIALIZED VIEW','f'=>'FOREIGN TABLE')[$row['relkind']]??'TABLE';$db->exec('ALTER '.$kind.' '.$qid($row['nspname']).'.'.$qid($row['relname']).' OWNER TO '.$o);}
  foreach($db->query("SELECT n.nspname,p.proname,p.prokind,pg_get_function_identity_arguments(p.oid) args FROM pg_proc p JOIN pg_namespace n ON n.oid=p.pronamespace WHERE n.nspname IN ('public','medic') AND p.prokind IN ('f','p')")->fetchAll(PDO::FETCH_ASSOC) as $row){
   $kind=$row['prokind']==='p'?'PROCEDURE':'FUNCTION';$identity=$qid($row['nspname']).'.'.$qid($row['proname']).'('.$row['args'].')';
   $db->exec('ALTER '.$kind.' '.$identity.' OWNER TO '.$o);$db->exec('REVOKE ALL ON '.$kind.' '.$identity.' FROM PUBLIC,'.$a);
  }
  foreach($db->query("SELECT n.nspname,t.typname FROM pg_type t JOIN pg_namespace n ON n.oid=t.typnamespace WHERE n.nspname IN ('public','medic') AND t.typrelid=0 AND t.typtype IN ('d','e')")->fetchAll(PDO::FETCH_ASSOC) as $row){$db->exec('ALTER TYPE '.$qid($row['nspname']).'.'.$qid($row['typname']).' OWNER TO '.$o);}
  $db->exec('REVOKE ALL ON DATABASE '.$d.' FROM PUBLIC,'.$a);$db->exec('GRANT CONNECT ON DATABASE '.$d.' TO '.$a);
  foreach(array('public','medic') as $schema){
   $s=$qid($schema);
   $db->exec('REVOKE ALL ON ALL TABLES IN SCHEMA '.$s.' FROM PUBLIC,'.$a);
   $db->exec('GRANT SELECT ON ALL TABLES IN SCHEMA '.$s.' TO '.$a);
   $db->exec('REVOKE ALL ON ALL SEQUENCES IN SCHEMA '.$s.' FROM PUBLIC,'.$a);
   $db->exec('GRANT SELECT ON ALL SEQUENCES IN SCHEMA '.$s.' TO '.$a);
   $db->exec('ALTER DEFAULT PRIVILEGES FOR ROLE '.$o.' IN SCHEMA '.$s.' REVOKE EXECUTE ON FUNCTIONS FROM PUBLIC');
  }
  foreach($operational as $table){
   $db->exec('GRANT INSERT,UPDATE,DELETE ON TABLE '.$table.' TO '.$a);
   $stmt=$db->prepare("SELECT pg_get_serial_sequence(?,column_name) FROM information_schema.columns WHERE table_schema=? AND table_name=?");list($schema,$name)=explode('.',$table);$stmt->execute(array($table,$schema,$name));
   foreach($stmt->fetchAll(PDO::FETCH_COLUMN) as $sequence){if($sequence){$db->exec('GRANT USAGE ON SEQUENCE '.$sequence.' TO '.$a);}}
  }
  $db->commit();
 }catch(Throwable $error){if($db->inTransaction())$db->rollBack();throw $error;}
}
$report=array('database'=>$database,'runtime_role'=>$app,'database_owner'=>$db->query('SELECT pg_get_userbyid(datdba) FROM pg_database WHERE datname=current_database()')->fetchColumn());
$report['runtime_owned_objects']=(int)$db->query("SELECT count(*) FROM pg_class c JOIN pg_namespace n ON n.oid=c.relnamespace JOIN pg_roles r ON r.oid=c.relowner WHERE n.nspname IN ('public','medic') AND r.rolname=".$db->quote($app))->fetchColumn();
$report['runtime_memberships']=(int)$db->query('SELECT count(*) FROM pg_auth_members m JOIN pg_roles r ON r.oid=m.member WHERE r.rolname='.$db->quote($app))->fetchColumn();
$report['audit_write_allowed']=$db->query("SELECT has_table_privilege(".$db->quote($app).",'medic.bitacora','INSERT,UPDATE,DELETE,TRUNCATE')")->fetchColumn();
$report['schema_create_allowed']=$db->query('SELECT has_schema_privilege('.$db->quote($app).",'medic','CREATE') OR has_schema_privilege(".$db->quote($app).",'public','CREATE')")->fetchColumn();
$report['status']=$report['database_owner']===$owner&&$report['runtime_owned_objects']===0&&$report['runtime_memberships']===0&&!$report['audit_write_allowed']&&!$report['schema_create_allowed']?'correcta':'requiere_correccion';
echo json_encode($report,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE)."\n";exit($report['status']==='correcta'?0:1);
