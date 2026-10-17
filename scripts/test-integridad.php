<?php
if(PHP_SAPI!=='cli'){exit(1);}require __DIR__.'/environment.php';
$db=new PDO('pgsql:host='.getenv('DB_HOST').';port='.getenv('DB_PORT').';dbname='.getenv('DB_NAME'),getenv('DB_USER'),getenv('DB_PASSWORD'),array(PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION));$checks=array();
$check=function($name,$ok)use(&$checks){$checks[]=array('name'=>$name,'passed'=>(bool)$ok);echo($ok?'OK  ':'FAIL ').$name."\n";};
$insert=function($table,$values,$pk)use($db){$q=$db->prepare('INSERT INTO '.$table.' ('.implode(',',array_keys($values)).') VALUES ('.implode(',',array_fill(0,count($values),'?')).') RETURNING '.$pk);$q->execute(array_values($values));return(int)$q->fetchColumn();};
$reject=function($name,$statement,$values,$state='23503')use($db,$check){$db->exec('SAVEPOINT rechazado');try{$db->prepare($statement)->execute($values);$check($name,false);}catch(PDOException $e){$check($name,($e->getCode()===$state||($state==='23503'&&$e->getCode()==='23001')));}$db->exec('ROLLBACK TO SAVEPOINT rechazado');$db->exec('RELEASE SAVEPOINT rechazado');};
$db->beginTransaction();try{
 $person=$insert('public.personal',array('formulario'=>'TEST','numero_escalafon'=>'TEST','nombre'=>'Prueba integridad','apellido_paterno'=>'Prueba','ci'=>'REF-'.bin2hex(random_bytes(8)),'genero'=>'SIN DEFINIR','lugar_nacimiento'=>'TEST','serie'=>'TEST','seccion'=>'TEST','estado_civil'=>'TEST'),'id');
 $patients=array();$histories=array();$signs=array();
 for($i=0;$i<2;$i++){
  $patients[]=$insert('medic.paciente',array('ci'=>'REF-'.bin2hex(random_bytes(8)),'nombre'=>'PRUEBA','apellido_paterno'=>'PRUEBA','apellido_materno'=>'PRUEBA','genero'=>'SIN DEFINIR','estado_civil'=>'SOLTERO','fecha_nacimiento'=>'2000-01-01','lugar'=>'TEST'),'id_paciente');
  $histories[]=$insert('medic.historial',array('codigo'=>'REF-'.bin2hex(random_bytes(5)),'tipo'=>'PARTICULAR','fk_id_paciente'=>$patients[$i]),'id_historial');
  $signs[]=$insert('medic.consulta_signo_vital',array('fk_id_historial'=>$histories[$i]),'id_signo');
 }
 $cie=$insert('medic.cie10',array('codigo'=>'T'.bin2hex(random_bytes(4)),'descripcion'=>'PRUEBA INTEGRIDAD'),'id_cie10');
 $tooth=$insert('medic.odontograma',array('diente'=>'11','fk_id_historial'=>$histories[0]),'id_odonto');
 $typed=$db->query('SELECT paciente_id,personal_id,beneficiario_id FROM medic.historial WHERE id_historial='.$histories[0])->fetch(PDO::FETCH_ASSOC);
 $check('Referencia del historial deriva del paciente correcto',(int)$typed['paciente_id']===$patients[0]&&$typed['personal_id']===null&&$typed['beneficiario_id']===null);
 $reject('Historial rechaza persona inexistente','INSERT INTO medic.historial(codigo,tipo,fk_id_paciente) VALUES (?,?,?)',array('REF-MISSING','PARTICULAR',2147483647));
 $reject('Historial no se reasigna a otra persona','UPDATE medic.historial SET fk_id_paciente=? WHERE id_historial=?',array($patients[1],$histories[0]),'23514');
 $reject('Tipo desconocido rechazado','INSERT INTO medic.historial(codigo,tipo,fk_id_paciente) VALUES (?,?,?)',array('REF-TYPE','OTRO',$patients[0]),'23514');
 $reject('No duplica historial al cambiar entre estudiante y particular','INSERT INTO medic.historial(codigo,tipo,fk_id_paciente) VALUES (?,?,?)',array('REF-DUP','ESTUDIANTE',$patients[0]),'23505');
 $db->prepare("UPDATE medic.historial SET tipo='ESTUDIANTE' WHERE id_historial=?")->execute(array($histories[0]));$check('Cambio particular-estudiante conserva identidad',(int)$db->query('SELECT paciente_id FROM medic.historial WHERE id_historial='.$histories[0])->fetchColumn()===$patients[0]);
 $db->prepare("UPDATE medic.historial SET tipo='PARTICULAR' WHERE id_historial=?")->execute(array($histories[0]));
 $reject('Paciente con historial no puede eliminarse','DELETE FROM medic.paciente WHERE id_paciente=?',array($patients[0]));
 $medical=array('tipo'=>'MEDICINA GENERAL','tratamiento'=>'TEST','fk_id_medico'=>$person,'fk_id_cie10'=>$cie,'fk_id_consulta_sv'=>$signs[0],'lugar'=>'TEST','fk_id_historial'=>$histories[0]);
 $mid=$insert('medic.consulta_m',$medical,'id_con_m');
 $check('Consulta válida guardada con todas sus relaciones',$mid>0);
 $sql='UPDATE medic.consulta_m SET %s=? WHERE id_con_m=?';
 foreach(array('fk_id_historial','fk_id_medico','fk_id_cie10','fk_id_consulta_sv')as $field){$reject('Consulta rechaza referencia inexistente '.$field,sprintf($sql,$field),array(2147483647,$mid));}
 $reject('Consulta rechaza signos de otro paciente',sprintf($sql,'fk_id_consulta_sv'),array($signs[1],$mid));
 $reject('No se pueden mover signos usados a otro historial','UPDATE medic.consulta_signo_vital SET fk_id_historial=? WHERE id_signo=?',array($histories[1],$signs[0]));
 $reject('Profesional con consultas no puede eliminarse','DELETE FROM public.personal WHERE id=?',array($person));
 $oid=$insert('medic.consulta_o',array('diagnostico'=>'TEST','tratamiento'=>'TEST','fk_id_cie10'=>$cie,'fk_id_medico'=>$person,'fk_id_consulta_sv'=>$signs[0],'fk_id_historial'=>$histories[0],'fk_id_odontograma'=>$tooth,'lugar'=>'TEST'),'id_consulta_o');
 $reject('Odontología rechaza signos de otro paciente','UPDATE medic.consulta_o SET fk_id_consulta_sv=? WHERE id_consulta_o=?',array($signs[1],$oid));
 $reject('Odontología rechaza diente de otro paciente','UPDATE medic.odontograma SET fk_id_historial=? WHERE id_odonto=?',array($histories[1],$tooth));
 $reject('Pieza dental no se duplica en el mismo historial','INSERT INTO medic.odontograma(diente,fk_id_historial) VALUES (?,?)',array('11',$histories[0]),'23505');
 foreach(array('antecedente','bucal','responsable','fisico')as $table){$insert('medic.'.$table,array('fk_id_historial'=>$histories[0]),array('antecedente'=>'id_antecedente','bucal'=>'id_bucal','responsable'=>'id_responsable','fisico'=>'id_fisico')[$table]);$reject('Ficha única por historial: '.$table,'INSERT INTO medic.'.$table.'(fk_id_historial) VALUES (?)',array($histories[0]),'23505');}
 $pcie=$insert('medic.cie10',array('codigo'=>'T'.bin2hex(random_bytes(4)),'descripcion'=>'PRUEBA PSICOLOGIA'),'id_cie10');
 $insert('medic.consulta_psi',array('actividad'=>'TEST','nivel_int'=>'TEST','observacion'=>'TEST','fk_id_historial'=>$histories[1],'fk_id_cie10'=>$pcie,'fk_id_medico'=>$person,'lugar'=>'TEST'),'id_cons_psi');
 $reject('Eliminar diagnóstico no borra consultas psicológicas','DELETE FROM medic.cie10 WHERE id_cie10=?',array($pcie));
 $reject('Eliminar historial no borra consultas psicológicas','DELETE FROM medic.historial WHERE id_historial=?',array($histories[1]));
 $insured=$insert('medic.historial',array('codigo'=>'REF-'.bin2hex(random_bytes(5)),'tipo'=>'ASEGURADO','fk_id_paciente'=>$person),'id_historial');
 $check('Historial de asegurado usa la referencia de personal',(int)$db->query('SELECT personal_id FROM medic.historial WHERE id_historial='.$insured)->fetchColumn()===$person);
 $family=$insert('public.grupo_familiar',array('nombre'=>'TEST','genero'=>'SIN DEFINIR','personal_id'=>$person),'id');
 $benef=$insert('medic.historial',array('codigo'=>'REF-'.bin2hex(random_bytes(5)),'tipo'=>'BENEFICIARIO','fk_id_paciente'=>$family),'id_historial');
 $check('Historial de beneficiario usa la referencia familiar',(int)$db->query('SELECT beneficiario_id FROM medic.historial WHERE id_historial='.$benef)->fetchColumn()===$family);
 $reject('Beneficiario con historial no puede eliminarse','DELETE FROM public.grupo_familiar WHERE id=?',array($family));
 $reject('Usuario no puede referir personal inexistente','INSERT INTO public.users(email,password,rol,alta,personal_id) VALUES (?,?,?,true,?)',array('ref@pconsultorio.test','TEST','Recepcion',2147483647));
 $email='ref-'.bin2hex(random_bytes(5)).'@pconsultorio.test';$user=$insert('public.users',array('email'=>$email,'password'=>'TEST','rol'=>'Recepcion','alta'=>true,'personal_id'=>$person),'id');
 $check('Base acepta Recepción con personal válido',$db->query('SELECT rol FROM public.users WHERE id='.$user)->fetchColumn()==='Recepcion');
 $reject('Base rechaza rol desconocido','UPDATE public.users SET rol=? WHERE id=?',array('Superusuario',$user),'23514');
 $reject('Correo duplicado sin distinción de mayúsculas','INSERT INTO public.users(email,password,rol,alta) VALUES (?,?,?,true)',array(strtoupper($email),'TEST','Medico General'),'23505');
 $reject('Un funcionario no recibe dos cuentas','INSERT INTO public.users(email,password,rol,alta,personal_id) VALUES (?,?,?,true,?)',array('other-'.$email,'TEST','Medico General',$person),'23505');
 $reject('CI del personal no puede duplicarse','INSERT INTO public.personal(formulario,numero_escalafon,nombre,genero,lugar_nacimiento,ci,serie,seccion,estado_civil) SELECT formulario,numero_escalafon,nombre,genero,lugar_nacimiento,ci,serie,seccion,estado_civil FROM public.personal WHERE id=?',array($person),'23505');
 $reject('Destino rechaza memorando inexistente','INSERT INTO public.destino(destino_comando,unidad,funcion,personal_id,memorandum_id) VALUES (?,?,?, ?,?)',array('TEST','TEST','TEST',$person,2147483647));
 $reject('Formación rechaza memorando inexistente','INSERT INTO public.formacion(clase,ano,personal_id,memorandum_id) VALUES (?,?,?,?)',array('TEST',2026,$person,2147483647));
 $reject('Jubilación rechaza memorando inexistente','INSERT INTO public.jubilacion(fecha,motivo,personal_id,memorandum_id) VALUES (?,?,?,?)',array('2000-01-01','TEST',$person,2147483647));
 $db->rollBack();
}catch(Throwable $e){if($db->inTransaction())$db->rollBack();fwrite(STDERR,$e->getMessage()."\n");exit(1);}
file_put_contents(dirname(__DIR__).'/.local/pruebas-integridad-db.json',json_encode($checks,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));$failed=count(array_filter($checks,function($c){return !$c['passed'];}));echo 'Integridad DB: '.count($checks).' Fallidas: '.$failed." (transacción revertida)\n";exit($failed?1:0);
