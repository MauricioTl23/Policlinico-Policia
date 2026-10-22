<?php
if(PHP_SAPI!=='cli'||getenv('POLI_TEST_MODE')!=='1'||!preg_match('/^pconsultorio_pruebas_[a-f0-9]{8}$/D',(string)getenv('DB_NAME'))){exit(1);}
require __DIR__.'/environment.php';
$db=new PDO('pgsql:host='.getenv('DB_HOST').';port='.getenv('DB_PORT').';dbname='.getenv('DB_NAME'),getenv('DB_USER'),getenv('DB_PASSWORD'),array(PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION));
$checks=array();$check=function($name,$ok)use(&$checks){$checks[]=array('name'=>$name,'passed'=>(bool)$ok);echo ($ok?'OK  ':'FAIL ').$name."\n";};
$role=$db->query('SELECT current_user')->fetchColumn();
$check('La conexión de ejecución usa la cuenta web',$role===getenv('DB_USER'));
$check('La base pertenece al rol independiente',$db->query('SELECT pg_get_userbyid(datdba) FROM pg_database WHERE datname=current_database()')->fetchColumn()==='pconsultorio_owner');
$check('El propietario no admite inicio de sesión',!$db->query("SELECT rolcanlogin FROM pg_roles WHERE rolname='pconsultorio_owner'")->fetchColumn());
$check('La cuenta web no tiene privilegios administrativos',!$db->query('SELECT rolsuper OR rolcreatedb OR rolcreaterole OR rolreplication OR rolbypassrls FROM pg_roles WHERE rolname=current_user')->fetchColumn());
$check('La cuenta web no hereda roles de mantenimiento',(int)$db->query('SELECT count(*) FROM pg_auth_members WHERE member=(SELECT oid FROM pg_roles WHERE rolname=current_user)')->fetchColumn()===0);
$check('La cuenta web no es propietaria de relaciones',(int)$db->query("SELECT count(*) FROM pg_class c JOIN pg_namespace n ON n.oid=c.relnamespace WHERE n.nspname IN ('public','medic') AND c.relowner=(SELECT oid FROM pg_roles WHERE rolname=current_user)")->fetchColumn()===0);
$check('La cuenta web no es propietaria de funciones',(int)$db->query("SELECT count(*) FROM pg_proc p JOIN pg_namespace n ON n.oid=p.pronamespace WHERE n.nspname IN ('public','medic') AND p.proowner=(SELECT oid FROM pg_roles WHERE rolname=current_user)")->fetchColumn()===0);
$db->beginTransaction();
$reject=function($name,$sql)use($db,$check){$db->exec('SAVEPOINT permiso');try{$db->exec($sql);$check($name,false);}catch(PDOException $error){$check($name,$error->getCode()==='42501');}$db->exec('ROLLBACK TO SAVEPOINT permiso');$db->exec('RELEASE SAVEPOINT permiso');};
try {
 foreach(array(
  'No puede crear tablas clínicas'=>'CREATE TABLE medic.permisos_prohibido(id integer)',
  'No puede crear objetos en public'=>'CREATE TABLE public.permisos_prohibido(id integer)',
  'No puede crear tablas temporales'=>'CREATE TEMP TABLE permisos_prohibido(id integer)',
  'No puede crear esquemas'=>'CREATE SCHEMA permisos_prohibido',
  'No puede crear roles'=>'CREATE ROLE pconsultorio_prueba_prohibida NOLOGIN',
  'No puede asumir el rol propietario'=>'SET ROLE pconsultorio_owner',
  'No puede omitir los disparadores por replicación'=>"SET session_replication_role='replica'",
  'No puede desactivar disparadores clínicos'=>'ALTER TABLE medic.paciente DISABLE TRIGGER USER',
  'No puede desactivar la protección de la bitácora'=>'ALTER TABLE medic.bitacora DISABLE TRIGGER ALL',
  'No puede eliminar el disparador de auditoría'=>'DROP TRIGGER trazabilidad ON medic.paciente',
  'No puede sustituir la función de auditoría'=>'ALTER FUNCTION medic.registrar_evento() SECURITY INVOKER',
  'No puede invocar directamente la función de auditoría'=>'SELECT medic.registrar_evento()',
  'No puede eliminar tablas clínicas'=>'DROP TABLE medic.paciente CASCADE',
  'No puede vaciar tablas operativas'=>'TRUNCATE public.accesos',
  'No puede modificar el catálogo CIE10'=>'UPDATE medic.cie10 SET descripcion=descripcion',
  'No puede alterar las versiones de migración'=>'UPDATE medic.schema_versions SET version=version',
  'No puede modificar eventos de bitácora'=>'UPDATE medic.bitacora SET registro=registro',
  'No puede eliminar eventos de bitácora'=>'DELETE FROM medic.bitacora',
  'No puede insertar eventos de bitácora'=>"INSERT INTO medic.bitacora(origen,conexion,tabla,registro,operacion,campos) VALUES ('TECNICO','falsa','falsa','1','INSERT',ARRAY['x'])"
 ) as $name=>$sql){$reject($name,$sql);}
 $before=(int)$db->query('SELECT count(*) FROM medic.bitacora')->fetchColumn();
 $ci='PERM-'.bin2hex(random_bytes(8));$s=$db->prepare("INSERT INTO medic.paciente(ci,nombre,apellido_paterno,apellido_materno,genero,estado_civil,fecha_nacimiento,lugar) VALUES (?,'Prueba permisos','Local','','SIN DEFINIR','SOLTERO','2000-01-01','EXTERNO') RETURNING id_paciente");$s->execute(array($ci));$id=(int)$s->fetchColumn();
 $check('La cuenta restringida registra datos con auditoría',(int)$db->query('SELECT count(*) FROM medic.bitacora')->fetchColumn()===$before+1);
 $db->exec("UPDATE medic.paciente SET nombre='Prueba corregida' WHERE id_paciente=".$id);
 $check('La cuenta restringida puede editar datos operativos',$db->query('SELECT nombre FROM medic.paciente WHERE id_paciente='.$id)->fetchColumn()==='Prueba corregida');
 $db->exec('LOCK TABLE medic.historial,medic.paciente IN SHARE ROW EXCLUSIVE MODE');$check('Los bloqueos de integridad siguen disponibles',true);
 $db->exec('DELETE FROM medic.paciente WHERE id_paciente='.$id);$check('El borrado permitido conserva auditoría',(int)$db->query('SELECT count(*) FROM medic.bitacora')->fetchColumn()===$before+3);
 $db->rollBack();
}catch(Throwable $e){if($db->inTransaction())$db->rollBack();throw $e;}
require __DIR__.'/test-database-maintenance.php';$maintenance=poli_pruebas_mantenimiento();$maintenance->beginTransaction();
try{
 $maintenance->exec('SET LOCAL ROLE pconsultorio_owner');$maintenance->exec('CREATE TABLE medic.permisos_mantenimiento(id integer)');
 $check('El mantenimiento sí puede crear estructuras con el rol propietario',true);$maintenance->rollBack();
}catch(Throwable $e){if($maintenance->inTransaction())$maintenance->rollBack();throw $e;}
file_put_contents(dirname(__DIR__).'/.local/pruebas-permisos.json',json_encode($checks,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
$failed=count(array_filter($checks,function($c){return !$c['passed'];}));echo 'Permisos PostgreSQL: '.count($checks).' Fallidas: '.$failed."\n";exit($failed?1:0);
