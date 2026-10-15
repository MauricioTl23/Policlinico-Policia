<?php
if (PHP_SAPI!=='cli') { exit(1); }
require __DIR__.'/environment.php';
define('BASEPATH',dirname(__DIR__).'/system/');define('APPPATH',dirname(__DIR__).'/application/');
require APPPATH.'libraries/Validacion_entrada.php';$v=new Validacion_entrada();$checks=array();
function check($label,$ok) { global $checks;$checks[]=array('name'=>$label,'passed'=>(bool)$ok);echo ($ok?'OK  ':'FAIL ').$label."\n"; }
$cases=array(
 array('name','juan 123',false),array('name','123',false),array('name','Juan_Manuel',false),array('name','Juan<script>',false),array('name','María José',true),array('name','Muñoz',true),array('name',"O'Connor",true),array('name','Ana-María',true),array('name','李',true),array('name','Juan--Luis',false),array('name',"Mari\u{0301}a",true),
 array('ci','1234567-1A',true),array('ci','AB/1234',false),array('ci','1234567',true),array('ci','1234567-1a',true),array('ci','SXSWI11232',false),array('ci','ABC1234',false),array('ci','1234567 ABC',false),array('ci','1234567-ABC',false),array('ci','123; DROP',false),array('ci','../123',false),
 array('phone','+591 71234567',true),array('phone','07123456',true),array('phone','0',true),array('phone','123',false),array('phone','telefono1234567',false),array('phone','7e123456',false),array('phone','1234567890123456',false),
 array('number','12,50',true),array('number','500',true),array('number','500.01',false),array('number','-1',false),array('number','1e2',false),array('number','NaN',false),array('number','2.345',false),
 array('id','1',true),array('id','0',false),array('id','-1',false),array('id','1 OR 1=1',false),array('id','2147483648',false),
 array('date','2024-02-29',true),array('date','2023-02-29',false),array('date','2020-13-01',false),array('date','2999-01-01',false),array('date','0000-01-01',false),
 array('time','23:59',true),array('time','24:00',false),array('time','09:60',false),
 array('pressure','120/80',true),array('pressure','120 / 80',true),array('pressure','120-80',false),array('pressure','120/80 mmHg',false),
 array('choice','Medico General',true),array('choice','ADMINISTRADOR TOTAL',false),array('email','persona@ejemplo.test',true),array('email','juan123',false),
 array('text','Paracetamol 500 mg cada 8 h; Hb < 10 g/dL.',true),array('text',"Hallazgos\nObservación: revisión en 7 días.",true)
);
foreach($cases as $case) {
 list($type,$input,$valid)=$case;$rule=array('type'=>$type,'max'=>2000,'min'=>0,'precision'=>2,'integer'=>false,'past'=>true,'options'=>array('Medico General','Pediatra'));
 if($type==='number')$rule['max']=500;
 list($normalized,$error)=$v->campo($input,$rule,true);check($type.' '.json_encode($input,JSON_UNESCAPED_UNICODE),($error===null)===$valid);
}
foreach(array('  jUAN   mANUEL  '=>'Juan Manuel','MARÍA JOSÉ'=>'María José',"o'connor"=>"O'Connor",'ana-maría'=>'Ana-María','JUAN DE LA CRUZ'=>'Juan de la Cruz','McDonald'=>'McDonald') as $input=>$expected) { check('Formato '.$expected,$v->nombre($input)===$expected); }
foreach(array(array('array'),"Juan\0Manuel","Juan\u{202e}Manuel") as $input) { list($n,$e)=$v->campo($input,array('type'=>'name','max'=>100),true);check('Rechaza entrada estructural inválida',$e!==null); }
list($n,$e)=$v->campo(str_repeat('Á',101),array('type'=>'name','max'=>100),true);check('Longitud por caracteres Unicode',$e!==null);
list($n,$e)=$v->campo('',array('type'=>'name','max'=>100),false);check('Dato opcional vacío',$e===null);
list($n,$e)=$v->campo('   ',array('type'=>'name','max'=>100),true);check('Obligatorio sin espacios vacíos',$e!==null);
list($n,$e)=$v->campo('12,5',array('type'=>'number','max'=>500,'min'=>0,'precision'=>2),true);check('Decimal de coma se almacena como punto',$n==='12.5'&&$e===null);
list($n,$e)=$v->campo('80.5',array('type'=>'number','max'=>300,'min'=>0,'precision'=>0,'integer'=>true),true);check('Pulso solo entero',$e!==null);
foreach($v->perfiles() as $route=>$profile) { foreach($profile['required'] as $key) { if(!isset($profile['fields'][$key])) { check('Regla obligatoria declarada: '.$route.'/'.$key,false); } } }
file_put_contents(dirname(__DIR__).'/.local/pruebas-validacion-reglas.json',json_encode($checks,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
$failed=count(array_filter($checks,function($x){return !$x['passed'];}));echo 'Reglas: '.count($checks).' Fallidas: '.$failed."\n";exit($failed?1:0);
