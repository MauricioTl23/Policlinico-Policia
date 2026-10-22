<?php
// Solo para una instalación nueva. Nunca limpia tablas ni modifica cuentas existentes.
if(PHP_SAPI!=='cli'){http_response_code(404);exit(1);}require __DIR__.'/environment.php';
$root=dirname(__DIR__);$local=$root.'/.local';if(!is_dir($local))mkdir($local,0700,true);
$marker=$local.'/inicializacion.json';$access=$local.'/ACCESO-ADMIN-INICIAL.txt';
if(is_file($marker)||is_file($access)){fwrite(STDERR,"La instalación ya tiene un administrador inicial. No se sobrescribió ningún archivo.\n");exit(1);}
$email=getenv('ADMIN_EMAIL')?:'admin.inicial@pconsultorio.local';if(!filter_var($email,FILTER_VALIDATE_EMAIL)){exit("Correo inicial no válido.\n");}
$db=new PDO('pgsql:host='.getenv('DB_HOST').';port='.getenv('DB_PORT').';dbname='.getenv('DB_NAME'),getenv('DB_USER'),getenv('DB_PASSWORD'),array(PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION));
$password=bin2hex(random_bytes(16));$created=false;$committed=false;$old=umask(0077);
try{
 $db->beginTransaction();$db->exec('LOCK TABLE public.personal,public.users,public.destino,medic.paciente,medic.historial IN SHARE ROW EXCLUSIVE MODE');
 foreach(array('public.personal','public.users','public.destino','medic.paciente','medic.historial') as $table){if((int)$db->query('SELECT count(*) FROM '.$table)->fetchColumn()!==0){throw new RuntimeException('Solo se crea el administrador en una instalación nueva sin personas, cuentas ni pacientes.');}}
 $f=fopen($access,'x');if(!$f){throw new RuntimeException('No se pudo crear el archivo privado de acceso.');}$created=true;
 $written=fwrite($f,"ADMINISTRADOR INICIAL DE POLI SALUD\nCuenta: ".$email."\nContraseña inicial: ".$password."\nURL: ".getenv('APP_BASE_URL')."\n\nCambia esta contraseña al ingresar. Crea las cuentas oficiales desde Usuarios y desactiva esta cuenta inicial desde el administrador oficial.\n");fclose($f);if($written===false){throw new RuntimeException("No se pudo guardar el acceso inicial.");}chmod($access,0600);
 $q=$db->prepare("INSERT INTO public.personal(formulario,numero_escalafon,nombre,apellido_paterno,apellido_materno,genero,grado,lugar_nacimiento,ci,serie,seccion,estado_civil,estado) VALUES ('INICIAL','SIN REGISTRO','Administrador Inicial','','','SIN DEFINIR','CUENTA TEMPORAL','SIN REGISTRO','TEMP-ADMIN','SIN REGISTRO','SIN REGISTRO','SIN REGISTRO','ACTIVO') RETURNING id");$q->execute();$person=(int)$q->fetchColumn();
 $q=$db->prepare("INSERT INTO public.users(email,password,rol,alta,personal_id) VALUES (?,?,'Administrador Consultorio',true,?) RETURNING id");$q->execute(array($email,password_hash($password,PASSWORD_BCRYPT),$person));$user=(int)$q->fetchColumn();
 $q=$db->prepare("INSERT INTO public.destino(fecha,destino_comando,unidad,funcion,personal_id) VALUES (CURRENT_TIMESTAMP,'INICIAL','POLICONSULTORIO','Administrador inicial',?)");$q->execute(array($person));
 $db->commit();$committed=true;$saved=file_put_contents($marker,json_encode(array('state'=>'completa','created_at'=>date(DATE_ATOM),'database'=>getenv('DB_NAME'),'admin_id'=>$user,'admin_email'=>$email),JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));if($saved===false){throw new RuntimeException("La cuenta fue creada y su acceso está guardado; falta escribir el marcador de instalación. Revisa los permisos de .local.");}chmod($marker,0600);
 echo "Administrador inicial creado. Acceso guardado únicamente en el archivo privado .local/ACCESO-ADMIN-INICIAL.txt.\n";
}catch(Throwable $e){if($db->inTransaction())$db->rollBack();if(!$committed&&$created&&is_file($access))unlink($access);fwrite(STDERR,$e->getMessage()."\n");exit(1);}finally{umask($old);}
