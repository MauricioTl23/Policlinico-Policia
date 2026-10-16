<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Validar_acceso
{
    public function comprobar() {
        $app =& get_instance();
        $controller=strtolower($app->router->class);$method=strtolower($app->router->method);
        $app->output->set_header('Cache-Control: no-store, private');
        $app->output->set_header('X-Content-Type-Options: nosniff');
        $app->output->set_header('X-Frame-Options: DENY');
        $app->output->set_header('Referrer-Policy: same-origin');
        if ($app->session->userdata('login')!=1) { return; }
        if ($controller==='login' && in_array($method,array('index','consultar','salir'),true)) { return; }
        $id=$app->session->userdata('account_id');
        $row=$id?$app->db->query('SELECT password,rol,alta,personal_id FROM public.users WHERE id=?',array($id))->row_array():null;
        if (!$row || !in_array($row['rol'],array('Administrador Consultorio','Medico General','Pediatra','Odontologo','Psicologo','Enfermera'),true) || !in_array($row['alta'],array(true,'t','1',1),true)
            || $row['rol']!==$app->session->userdata('rol') || (int)$row['personal_id']!==(int)$app->session->userdata('idUs')
            || !hash_equals(hash('sha256',$row['password']),(string)$app->session->userdata('credential_version'))) {
            $app->session->sess_destroy();redirect('Login');
        }
    }
}
