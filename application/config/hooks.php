<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| Hooks
| -------------------------------------------------------------------------
| This file lets you define "hooks" to extend CI without hacking the core
| files.  Please see the user guide for info:
|
|	https://codeigniter.com/user_guide/general/hooks.html
|
*/

$hook['post_controller_constructor'][] = array('class'=>'Validar_acceso','function'=>'comprobar','filename'=>'Validar_acceso.php','filepath'=>'hooks');

$hook['post_controller_constructor'][] = array('class'=>'Validar_entrada','function'=>'comprobar','filename'=>'Validar_entrada.php','filepath'=>'hooks');
$hook['pre_system'][] = array('class'=>'Manejo_errores','function'=>'registrar','filename'=>'Manejo_errores.php','filepath'=>'hooks');
