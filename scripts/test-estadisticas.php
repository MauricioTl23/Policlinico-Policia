<?php
// Integration tests of the real statistics SQL; all fixtures roll back.
if(PHP_SAPI!=='cli'){exit(1);}
require __DIR__.'/environment.php';
define('BASEPATH',dirname(__DIR__).'/system/');
class CI_Model { public $db; }
class StatsTestResult {
    private $rows;
    public function __construct($statement){$this->rows=$statement->fetchAll(PDO::FETCH_ASSOC);}
    public function row_array(){return $this->rows[0]??array();}
    public function result_array(){return $this->rows;}
}
class StatsTestDatabase {
    private $pdo;
    public function __construct($pdo){$this->pdo=$pdo;}
    public function query($sql,$bindings=array()){$s=$this->pdo->prepare($sql);$s->execute($bindings);return new StatsTestResult($s);}
}
require dirname(__DIR__).'/application/models/estadisticas_model.php';
$pdo=new PDO('pgsql:host='.getenv('DB_HOST').';port='.getenv('DB_PORT').';dbname='.getenv('DB_NAME'),getenv('DB_USER'),getenv('DB_PASSWORD'),array(PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false));
$model=new estadisticas_model();$model->db=new StatsTestDatabase($pdo);
$today=date('Y-m-d');$yesterday=date('Y-m-d',strtotime('-1 day'));
$baseline=$model->resumen($today,$today);
$insert=function($table,$data,$id)use($pdo){$sql='INSERT INTO '.$table.' ('.implode(',',array_keys($data)).') VALUES ('.implode(',',array_fill(0,count($data),'?')).') RETURNING '.$id;$s=$pdo->prepare($sql);$s->execute(array_values($data));return (int)$s->fetchColumn();};
$expect=function($name,$actual,$expected){if($actual!==$expected){throw new RuntimeException($name.': esperado '.var_export($expected,true).', recibido '.var_export($actual,true));}echo 'OK  '.$name."\n";};
$sum=function($items,$label){foreach($items as $item){if($item['etiqueta']===$label){return(int)$item['total'];}}return 0;};
$pdo->beginTransaction();
try{
    $doctor=(int)$pdo->query("SELECT personal_id FROM public.users WHERE email='admin@pconsultorio.test'")->fetchColumn();
    $cie=(int)$pdo->query('SELECT min(id_cie10) FROM medic.cie10')->fetchColumn();
    $histories=array();$vitals=array();
    foreach(array(array('MASCULINO','-26 years'),array('FEMENINO','-8 years'))as $index=>$person){
        $patient=$insert('medic.paciente',array('ci'=>'TEST-STATS-'.bin2hex(random_bytes(6)),'nombre'=>'PRUEBA ESTADISTICAS','apellido_paterno'=>'LOCAL','apellido_materno'=>'LOCAL','genero'=>$person[0],'estado_civil'=>'SOLTERO','fecha_nacimiento'=>date('Y-m-d',strtotime($person[1])),'lugar'=>'EXTERNO'),'id_paciente');
        $history=$insert('medic.historial',array('codigo'=>'TEST-'.bin2hex(random_bytes(4)),'fecha'=>$today.' 12:00:00','tipo'=>'PARTICULAR','fk_id_paciente'=>$patient),'id_historial');
        $histories[]=$history;$vitals[]=$insert('medic.consulta_signo_vital',array('fk_id_historial'=>$history,'fecha'=>$today.' 10:00:00'),'id_signo');
    }
    $medical=function($history,$vital,$type,$when)use($insert,$doctor,$cie){return $insert('medic.consulta_m',array('fecha'=>$when,'tipo'=>$type,'tratamiento'=>'PRUEBA','fk_id_medico'=>$doctor,'fk_id_cie10'=>$cie,'fk_id_consulta_sv'=>$vital,'lugar'=>'PRUEBA ESTADISTICAS','fk_id_historial'=>$history),'id_con_m');};
    $medical($histories[0],$vitals[0],'MEDICINA GENERAL',$today.' 00:00:00');
    $medical($histories[0],$vitals[0],'MEDICINA GENERAL',$today.' 23:59:59');
    $medical($histories[1],$vitals[1],'PEDIATRIA',$today.' 12:00:00');
    $medical($histories[0],$vitals[0],'MEDICINA GENERAL',$yesterday.' 23:59:59');
    $insert('medic.consulta_o',array('fecha'=>$today.' 13:00:00','diagnostico'=>'PRUEBA','tratamiento'=>'PRUEBA','fk_id_cie10'=>$cie,'fk_id_medico'=>$doctor,'fk_id_consulta_sv'=>$vitals[0],'lugar'=>'PRUEBA ESTADISTICAS','fk_id_historial'=>$histories[0]),'id_consulta_o');
    $insert('medic.consulta_psi',array('fecha'=>$today.' 14:00:00','actividad'=>'PRUEBA','nivel_int'=>'PRUEBA','observacion'=>'PRUEBA','fk_id_historial'=>$histories[0],'fk_id_cie10'=>$cie,'fk_id_medico'=>$doctor,'lugar'=>'PRUEBA ESTADISTICAS'),'id_cons_psi');
    $result=$model->resumen($today,$today);
    $expect('Consultas sin duplicar por reutilizar signos vitales',(int)$result['resumen']['consultas']-(int)$baseline['resumen']['consultas'],5);
    $expect('Pacientes contados una sola vez entre especialidades',(int)$result['resumen']['pacientes']-(int)$baseline['resumen']['pacientes'],2);
    $expect('Medicina general incluye inicio y fin del día',$sum($result['especialidades'],'Medicina general')-$sum($baseline['especialidades'],'Medicina general'),2);
    foreach(array('Pediatría','Odontología','Psicología')as $label){$expect('Especialidad '.$label,$sum($result['especialidades'],$label)-$sum($baseline['especialidades'],$label),1);}
    $expect('Signos vitales separados de consultas',(int)$result['registros']['signos']-(int)$baseline['registros']['signos'],2);
    $expect('Nuevos historiales por fecha propia',(int)$result['registros']['nuevos']-(int)$baseline['registros']['nuevos'],2);
    $expect('Demografía masculina sin duplicar',$sum($result['generos'],'Masculino')-$sum($baseline['generos'],'Masculino'),1);
    $expect('Demografía femenina sin duplicar',$sum($result['generos'],'Femenino')-$sum($baseline['generos'],'Femenino'),1);
    $expect('Grupo pediátrico por edad al cierre',$sum($result['edades'],'6–11 años')-$sum($baseline['edades'],'6–11 años'),1);
    $expect('Grupo adulto por edad al cierre',$sum($result['edades'],'18–39 años')-$sum($baseline['edades'],'18–39 años'),1);
    $expect('Tipo de paciente con historiales únicos',$sum($result['tipos'],'Particulares')-$sum($baseline['tipos'],'Particulares'),2);
    $expect('Tendencia concilia con consultas',(int)array_sum(array_column($result['tendencia'],'total')),(int)$result['resumen']['consultas']);
    $expect('Comparación toma solo el día anterior',(int)$result['anterior']['consultas']-(int)$baseline['anterior']['consultas'],1);
    $long=$model->resumen(date('Y-m-d',strtotime('-89 days')),$today);
    $expect('Períodos largos usan meses',$long['mensual'],true);
    $expect('Tendencia mensual concilia con consultas',(int)array_sum(array_column($long['tendencia'],'total')),(int)$long['resumen']['consultas']);
    $empty=$model->resumen('1900-01-01','1900-01-01');
    $expect('Período sin actividad devuelve ceros',(int)$empty['resumen']['consultas'],0);
    $expect('Calendario conserva el día sin registros',count($empty['tendencia']),1);
    $pdo->rollBack();echo "Estadísticas verificadas; fixtures revertidos.\n";
}catch(Throwable $error){if($pdo->inTransaction()){$pdo->rollBack();}fwrite(STDERR,$error->getMessage()."\n");exit(1);}
