<?php
if(PHP_SAPI!=='cli'||getenv('POLI_TEST_MODE')!=='1'||!preg_match('/^pconsultorio_pruebas_[a-f0-9]{8}$/D',(string)getenv('DB_NAME'))) { exit(1); }
define('BASEPATH',__DIR__);
class ResultadoPrueba {
 private $q;
 public function __construct($q){$this->q=$q;}
 public function row_array(){return $this->q->fetch(PDO::FETCH_ASSOC)?:null;}
 public function result_array(){return $this->q->fetchAll(PDO::FETCH_ASSOC);}
}
class DbPrueba {
 private $pdo;
 public function __construct(){ $this->pdo=new PDO('pgsql:host='.getenv('DB_HOST').';port='.getenv('DB_PORT').';dbname='.getenv('DB_NAME'),getenv('DB_USER'),getenv('DB_PASSWORD'),array(PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION)); }
 public function query($sql,$params=array()){$s=$this->pdo->prepare($sql);$s->execute($params);return new ResultadoPrueba($s);}
 public function trans_begin(){$this->pdo->beginTransaction();}
 public function trans_commit(){$this->pdo->commit();}
 public function trans_rollback(){if($this->pdo->inTransaction())$this->pdo->rollBack();}
 public function trans_status(){return true;}
}
class SesionPrueba {
 public function userdata($key){if($key==='historial')return array((int)getenv('POLI_RACE_HISTORIAL'),'PARTICULAR',(int)getenv('POLI_RACE_PACIENTE'));if($key==='contexto_historial_clave')return getenv('POLI_RACE_CLAVE');return null;}
}
class EntradaPrueba {
 public function post($key){return $key==='poli_edicion'?getenv('POLI_RACE_VERSION'):null;}
 public function is_ajax_request(){return true;}
}
class SalidaPrueba { public function set_header($header){return $this;} public function set_status_header($code){return $this;} public function set_content_type($type){return $this;} public function set_output($text){return $this;} public function _display(){echo 'CONFLICTO';exit(42);} }
$app=(object)array('db'=>new DbPrueba(),'session'=>new SesionPrueba(),'input'=>new EntradaPrueba(),'output'=>new SalidaPrueba());
function &get_instance(){global $app;return $app;}
function poli_contexto_historial(){return '';}
function show_error($message,$code=500,$heading=''){echo 'CONFLICTO';exit($code===409?42:1);}
require dirname(__DIR__).'/application/libraries/Edicion_segura.php';
$edicion=new Edicion_segura();
if(($argv[1]??'')==='version'){echo $edicion->versiones();exit;}
$edicion->guardar('consulta_psi',function()use($app,$argv){
 $app->db->query('UPDATE medic.consulta_psi SET observacion=? WHERE id_cons_psi=?',array('CARRERA '.$argv[2],(int)getenv('POLI_RACE_CONSULTA')));
 $app->db->query('SELECT pg_sleep(0.5)');return true;
});
echo 'GUARDADO';
