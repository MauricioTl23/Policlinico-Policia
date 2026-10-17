<?php
/** One-time initialization of the explicitly confirmed demonstration database. */
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require __DIR__.'/environment.php';
if(getenv('DB_NAME')!=='pconsultorio_dev'||getenv('DB_HOST')!=='127.0.0.1'){throw new RuntimeException('Solo se admite la base local de preparación.');}
$root=dirname(__DIR__);$marker=$root.'/.local/inicializacion.json';$mode=$argv[1]??'--plan';
if(!in_array($mode,['--plan','--simulate','--apply'],true)){exit('Usa --plan, --simulate o --apply --confirm-datos-demo.');}
$keep=['medic.cie10','medic.schema_versions','public.grado','public.unidad','public.configuracion_memo','public.migrations'];
$clear=['medic.antecedente','medic.bucal','medic.consulta_m','medic.consulta_o','medic.consulta_psi','medic.consulta_signo_vital','medic.familiar','medic.fisico','medic.historial','medic.historial_psi','medic.odontograma','medic.paciente','medic.responsable','public.destino','public.documentacion','public.domicilio','public.emergencia','public.equipo_vehiculo','public.formacion','public.grupo_familiar','public.idioma','public.instruccion','public.jubilacion','public.memorandum','public.password_resets','public.personal','public.personal_civil','public.requisito','public.users'];
$db=new PDO('pgsql:host='.getenv('DB_HOST').';port='.getenv('DB_PORT').';dbname='.getenv('DB_NAME'),getenv('DB_USER'),getenv('DB_PASSWORD'),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$counts=function($tables)use($db){$out=[];foreach($tables as $t){$out[$t]=(int)$db->query('SELECT count(*) FROM '.$t)->fetchColumn();}return $out;};
$actual=$db->query("SELECT schemaname||'.'||tablename FROM pg_tables WHERE schemaname IN ('public','medic')")->fetchAll(PDO::FETCH_COLUMN);$expected=array_merge($clear,$keep);sort($actual);sort($expected);
if($actual!==$expected){throw new RuntimeException('El esquema cambió: revisar las tablas antes de inicializar.');}
$before=$counts($clear);$catalogs=$counts($keep);echo 'Tablas de datos a vaciar: '.count($clear).'; registros actuales: '.array_sum($before)."\n";
echo 'Se conservan CIE-10 ('.$catalogs['medic.cie10'].'), grados ('.$catalogs['public.grado'].'), unidades ('.$catalogs['public.unidad'].') y versiones/configuración.' ."\n";
if($mode==='--plan'){echo is_file($marker)?"Base ya inicializada; nueva limpieza bloqueada.\n":"Plan: base vacía y una cuenta Administrador Inicial, sin identidad oficial inventada.\n";exit;}
if(is_file($marker)){throw new RuntimeException('Inicialización ya registrada. No se permite borrar nuevos datos mediante este script.');}
if($mode==='--apply'&&!in_array('--confirm-datos-demo',$argv,true)){throw new RuntimeException('Falta la confirmación explícita de que todos los registros son de demostración.');}
$lock=fopen($root.'/.local/inicializacion.lock','c');if(!$lock||!flock($lock,LOCK_EX|LOCK_NB)){throw new RuntimeException('Ya hay una inicialización en curso.');}
if(is_file($marker)){throw new RuntimeException('Inicialización ya registrada.');}
$backups=array_merge(glob($root.'/.local/backups/*.dump'),glob($root.'/.local/backups/managed/*.pbackup'));usort($backups,fn($a,$b)=>filemtime($b)<=>filemtime($a));$backup=$backups[0]??null;
if($mode==='--apply'&&(!$backup||time()-filemtime($backup)>3600||filesize($backup)<1024)){throw new RuntimeException('Crea un respaldo nuevo antes de aplicar la limpieza.');}
$password=bin2hex(random_bytes(14));$email='admin.inicial@pconsultorio.local';$credentials=$root.'/.local/ACCESO-ADMIN-INICIAL.txt';$committed=false;
$writePrivate=function($path,$data){$old=umask(0077);try{if(file_put_contents($path,$data,LOCK_EX)===false){throw new RuntimeException('No se pudo guardar el archivo privado.');}chmod($path,0600);}finally{umask($old);}};
$state=['created_at'=>date(DATE_ATOM),'state'=>'preparando','source_confirmed'=>'demostracion','database'=>getenv('DB_NAME'),'backup'=>$backup,'before'=>$before,'catalogs_preserved'=>$catalogs];
try{
 if($mode==='--apply'){
  $writePrivate($credentials,"ADMINISTRADOR INICIAL — SOLO PREPARACIÓN\nURL: ".getenv('APP_BASE_URL')."\nCuenta: ".$email."\nContraseña inicial: ".$password."\n\nUsa Mi contraseña para cambiarla. Crea las cuentas personales desde Usuarios.\nLa identidad TEMP-ADMIN es una marca técnica, no un CI real. Crea el administrador oficial y, desde su cuenta, desactiva esta cuenta inicial.\n");
  $writePrivate($marker,json_encode($state,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
 }
 $db->beginTransaction();$db->exec("SET LOCAL lock_timeout='10s'");$db->exec("SELECT pg_advisory_xact_lock(hashtextextended('pconsultorio-inicializar',0))");
 $db->exec('TRUNCATE '.implode(',',$clear).' RESTART IDENTITY');
 $q=$db->prepare("INSERT INTO public.personal(formulario,numero_escalafon,nombre,apellido_paterno,apellido_materno,genero,grado,lugar_nacimiento,ci,serie,seccion,estado_civil,estado) VALUES ('INICIAL','SIN REGISTRO','Administrador Inicial','','','SIN DEFINIR','CUENTA TEMPORAL','SIN REGISTRO','TEMP-ADMIN','SIN REGISTRO','SIN REGISTRO','SIN REGISTRO','ACTIVO') RETURNING id");$q->execute();$person=(int)$q->fetchColumn();
 $q=$db->prepare("INSERT INTO public.users(email,password,rol,alta,personal_id) VALUES (?,?,'Administrador Consultorio',TRUE,?) RETURNING id");$q->execute([$email,password_hash($password,PASSWORD_BCRYPT),$person]);$account=(int)$q->fetchColumn();
 $q=$db->prepare("INSERT INTO public.destino(fecha,destino_comando,unidad,funcion,personal_id) VALUES (CURRENT_TIMESTAMP,'PREPARACION','POLICONSULTORIO','Administrador inicial',?)");$q->execute([$person]);
 $after=$counts($clear);foreach($after as $table=>$count){$want=in_array($table,['public.personal','public.users','public.destino'],true)?1:0;if($count!==$want){throw new RuntimeException('Conteo inesperado: '.$table);}}
 if($counts($keep)!==$catalogs){throw new RuntimeException('Se modificó un catálogo protegido.');}
 if($mode==='--simulate'){$db->rollBack();echo "Simulación correcta: todos los cambios y reinicios de secuencias revertidos.\n";}
 else{
  $db->commit();$committed=true;$state['state']='completa';$state['after']=$after;$state['admin_id']=$account;$state['admin_personal_id']=$person;$state['admin_email']=$email;$writePrivate($marker,json_encode($state,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
  $writePrivate($root.'/.local/ACCESOS-LOCALES.txt',file_get_contents($credentials));
  // Old sessions contain demonstration patient context. Remove only regular session files.
  $dir=$root.'/application/cache/sessions';foreach(new DirectoryIterator($dir) as $f){if($f->isFile()&&!$f->isLink()&&!in_array($f->getFilename(),['index.html','.htaccess'],true)){unlink($f->getPathname());}}
  echo "Inicialización completa: 0 pacientes/historiales/atenciones; 1 administrador inicial.\nAcceso privado: .local/ACCESO-ADMIN-INICIAL.txt\n";
 }
}catch(Throwable $e){if($db->inTransaction()){$db->rollBack();}if($mode==='--apply'&&!$committed){if(is_file($marker)){unlink($marker);}if(is_file($credentials)){unlink($credentials);}}throw $e;}
