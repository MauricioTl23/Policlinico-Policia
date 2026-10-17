<?php
if(PHP_SAPI!=='cli'){exit(1);}require __DIR__.'/environment.php';
if(getenv('POLI_TEST_MODE')!=='1'){exit("Usa ./scripts/dev.sh test para una base aislada.\n");}
$db=new PDO('pgsql:host='.getenv('DB_HOST').';port='.getenv('DB_PORT').';dbname='.getenv('DB_NAME'),getenv('DB_USER'),getenv('DB_PASSWORD'),array(PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION));
$checks=[];$check=function($name,$ok)use(&$checks){$checks[]=['name'=>$name,'passed'=>(bool)$ok];echo($ok?'OK  ':'FAIL ').$name."\n";};
$reject=function($name,$statement,$state='42501')use($db,$check){$db->exec('SAVEPOINT protegido');try{$db->exec($statement);$check($name,false);}catch(PDOException $e){$check($name,$e->getCode()===$state);}$db->exec('ROLLBACK TO SAVEPOINT protegido');};
$before=(int)$db->query('SELECT count(*) FROM medic.bitacora')->fetchColumn();
$db->beginTransaction();try{
 $ci='AUD-'.bin2hex(random_bytes(8));$q=$db->prepare("INSERT INTO medic.paciente(ci,nombre,apellido_paterno,apellido_materno,genero,estado_civil,fecha_nacimiento,lugar,direccion) VALUES (?,'Nombre Privado','Prueba','Local','SIN DEFINIR','SOLTERO','2000-01-01','EXTERNO','DIRECCION NO AUDITAR') RETURNING id_paciente");$q->execute([$ci]);$id=(int)$q->fetchColumn();
 $event=$db->query("SELECT * FROM medic.bitacora WHERE tabla='medic.paciente' AND registro='".$id."' AND operacion='INSERT' ORDER BY evento DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
 $check('Alta SQL genera evento técnico sin inventar usuario',$event&&$event['origen']==='TECNICO'&&$event['actor']===null);
 $check('Auditoría conserva campos pero no valores privados',strpos($event['campos'],'direccion')!==false&&strpos(json_encode($event),'DIRECCION NO AUDITAR')===false&&strpos(json_encode($event),'Nombre Privado')===false&&strpos(json_encode($event),$ci)===false);
 $count=(int)$db->query('SELECT count(*) FROM medic.bitacora')->fetchColumn();$db->exec('UPDATE medic.paciente SET nombre=nombre WHERE id_paciente='.$id);$check('UPDATE sin cambios no genera ruido',(int)$db->query('SELECT count(*) FROM medic.bitacora')->fetchColumn()===$count);
 $db->exec("UPDATE medic.paciente SET telefono='76543210' WHERE id_paciente=".$id);$fields=$db->query("SELECT array_to_json(campos) FROM medic.bitacora WHERE tabla='medic.paciente' AND registro='".$id."' AND operacion='UPDATE' ORDER BY evento DESC LIMIT 1")->fetchColumn();$check('Modificación identifica solo el campo afectado',json_decode($fields,true)===['telefono']);
 $reject('No se insertan eventos inventados directamente',"INSERT INTO medic.bitacora(origen,conexion,tabla,registro,operacion,campos) VALUES ('TECNICO','falsa','falsa','1','INSERT',ARRAY['x'])");
 $reject('No se modifican eventos','UPDATE medic.bitacora SET registro=registro');
 $reject('No se eliminan eventos','DELETE FROM medic.bitacora');
 $reject('No se vacía la bitácora','TRUNCATE medic.bitacora');
 $reject('No se vacían tablas auditadas','TRUNCATE medic.paciente CASCADE');
 $db->exec('SAVEPOINT cambio_revertido');$count=(int)$db->query('SELECT count(*) FROM medic.bitacora')->fetchColumn();$db->exec("UPDATE medic.paciente SET telefono='1234567' WHERE id_paciente=".$id);$db->exec('ROLLBACK TO SAVEPOINT cambio_revertido');$check('Revertir datos revierte también su auditoría',(int)$db->query('SELECT count(*) FROM medic.bitacora')->fetchColumn()===$count&&$db->query('SELECT telefono FROM medic.paciente WHERE id_paciente='.$id)->fetchColumn()==='76543210');
 // Fail the audit insert itself: the clinical update must not become untraceable.
 $db->exec("CREATE FUNCTION medic.test_auditoria_falla() RETURNS trigger LANGUAGE plpgsql AS $$ BEGIN RAISE EXCEPTION 'Fallo auditoria de prueba'; END; $$;CREATE TRIGGER zz_test_auditoria BEFORE INSERT ON medic.bitacora FOR EACH ROW EXECUTE FUNCTION medic.test_auditoria_falla();");
 $reject('Fallo de auditoría impide guardar datos sin rastro',"UPDATE medic.paciente SET telefono='9999999' WHERE id_paciente=".$id,'P0001');
 $check('Fallo de auditoría conserva dato anterior',$db->query('SELECT telefono FROM medic.paciente WHERE id_paciente='.$id)->fetchColumn()==='76543210');
 $db->exec('DROP TRIGGER zz_test_auditoria ON medic.bitacora;DROP FUNCTION medic.test_auditoria_falla();');
 $user=(int)$db->query("SELECT id FROM public.users WHERE email='admin@pconsultorio.test'")->fetchColumn();$secret='hash-no-debe-auditarse-'.bin2hex(random_bytes(8));$q=$db->prepare('UPDATE public.users SET password=? WHERE id=?');$q->execute([$secret,$user]);$event=$db->query("SELECT row_to_json(b)::text FROM medic.bitacora b WHERE tabla='public.users' AND registro='".$user."' ORDER BY evento DESC LIMIT 1")->fetchColumn();$check('Cambio de contraseña registra campo sin contraseña ni hash',strpos($event,'password')!==false&&strpos($event,$secret)===false);
 $db->exec('DELETE FROM medic.paciente WHERE id_paciente='.$id);$check('Eliminación conserva evidencia sin referencia huérfana',(int)$db->query("SELECT count(*) FROM medic.bitacora WHERE tabla='medic.paciente' AND registro='".$id."' AND operacion='DELETE'")->fetchColumn()===1);
 $db->rollBack();$check('Pruebas SQL no dejan datos ni eventos',(int)$db->query('SELECT count(*) FROM medic.bitacora')->fetchColumn()===$before);
}catch(Throwable $e){if($db->inTransaction())$db->rollBack();fwrite(STDERR,$e->getMessage()."\n");exit(1);}
file_put_contents(dirname(__DIR__).'/.local/pruebas-trazabilidad-db.json',json_encode($checks,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));$failed=count(array_filter($checks,fn($c)=>!$c['passed']));echo 'Trazabilidad DB: '.count($checks).' Fallidas: '.$failed."\n";exit($failed?1:0);
