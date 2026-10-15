<?php
if (PHP_SAPI !== 'cli') { exit(1); }
require __DIR__.'/environment.php';
$db=new PDO('pgsql:host='.getenv('DB_HOST').';port='.getenv('DB_PORT').';dbname='.getenv('DB_NAME'),getenv('DB_USER'),getenv('DB_PASSWORD'),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
foreach (['public.personal','public.users','medic.paciente','medic.historial','medic.cie10'] as $table) {
    $count=$db->query('SELECT COUNT(*) FROM '.$table)->fetchColumn();
    echo $table.': '.$count." registros\n";
}
$db->beginTransaction();
try {
    $q=$db->prepare("INSERT INTO medic.paciente (ci,nombre,apellido_paterno,apellido_materno,genero,estado_civil,fecha_nacimiento,lugar) VALUES (?, 'PRUEBA AUTOMATICA','DESARROLLO','LOCAL','MASCULINO','SOLTERO','2000-01-01','EXTERNO') RETURNING id_paciente");
    $q->execute(['DEV-'.bin2hex(random_bytes(6))]); $id=$q->fetchColumn();
    $q=$db->prepare("UPDATE medic.paciente SET nombre='PRUEBA ACTUALIZADA' WHERE id_paciente=?");$q->execute([$id]);
    $q=$db->prepare('SELECT nombre FROM medic.paciente WHERE id_paciente=?');$q->execute([$id]);
    if ($q->fetchColumn()!=='PRUEBA ACTUALIZADA') { throw new RuntimeException('CRUD fallido'); }
    $q=$db->prepare('DELETE FROM medic.paciente WHERE id_paciente=?');$q->execute([$id]);
    $db->rollBack();
    echo "CRUD PostgreSQL OK (transaccion revertida).\n";
} catch (Throwable $e) { $db->rollBack(); throw $e; }
