<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__.'/environment.php';
if (is_file(dirname(__DIR__).'/.local/inicializacion.json') && getenv('DB_NAME')==='pconsultorio_dev') { echo "Base inicializada: no se crean cuentas de demostración.\n"; return; }
$db = new PDO('pgsql:host='.getenv('DB_HOST').';port='.getenv('DB_PORT').';dbname='.getenv('DB_NAME'), getenv('DB_USER'), getenv('DB_PASSWORD'), [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$roles = ['admin'=>'Administrador Consultorio', 'medico'=>'Medico General', 'pediatra'=>'Pediatra', 'odontologo'=>'Odontologo', 'psicologo'=>'Psicologo', 'enfermera'=>'Enfermera', 'recepcion'=>'Recepcion'];
$db->beginTransaction();
foreach ($roles as $user=>$role) {
    $email=$user.'@pconsultorio.test';
    $q=$db->prepare('SELECT 1 FROM public.users WHERE email=?'); $q->execute([$email]);
    if ($q->fetchColumn()) { continue; }
    $q=$db->prepare("INSERT INTO public.personal (formulario,numero_escalafon,apellido_paterno,apellido_materno,nombre,genero,grado,lugar_nacimiento,fecha_nacimiento,ci,serie,seccion,estado_civil,estado) VALUES ('DEV','DEV', 'DESARROLLO','LOCAL',?, 'SIN DEFINIR','LIC.','ORURO','1990-01-01',?,'DEV','DEV','SOLTERO','ACTIVO') RETURNING id");
    $q->execute([strtoupper($user),'DEV-'.strtoupper($user)]); $id=$q->fetchColumn();
    $q=$db->prepare('INSERT INTO public.users (email,password,rol,alta,personal_id) VALUES (?,?,?,TRUE,?)');
    $q->execute([$email,password_hash(getenv('DEV_PASSWORD'),PASSWORD_BCRYPT),$role,$id]);
    $q=$db->prepare("INSERT INTO public.destino (fecha,destino_comando,unidad,funcion,personal_id) VALUES (CURRENT_TIMESTAMP,'DESARROLLO LOCAL','POLICONSULTORIO DE PRUEBA',?,?)");
    $q->execute([$role,$id]);
}
$db->commit();
echo "Usuarios locales de desarrollo preparados (7 roles).\n";
