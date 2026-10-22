<?php
// Solo para preparar fallos y catálogos ficticios de las pruebas aisladas. Nunca se carga desde la web.
function poli_pruebas_mantenimiento(){
 if(PHP_SAPI!=='cli'||getenv('POLI_TEST_MODE')!=='1'||!preg_match('/^pconsultorio_pruebas_[a-f0-9]{8}$/D',(string)getenv('DB_NAME'))){throw new RuntimeException('La conexión de pruebas requiere una base temporal.');}
 return new PDO('pgsql:host='.getenv('POLI_TEST_ADMIN_HOST').';port='.getenv('DB_PORT').';dbname='.getenv('DB_NAME'),getenv('POLI_TEST_ADMIN_USER')?:'postgres',getenv('POLI_TEST_ADMIN_PASSWORD')?:'',array(PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false));
}
