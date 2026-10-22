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
        $app->output->set_header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=(), interest-cohort=()');
        $app->output->set_header('Cross-Origin-Opener-Policy: same-origin');
        $app->output->set_header('Cross-Origin-Resource-Policy: same-origin');
        // Todo se sirve desde el propio origen: sin scripts ni hojas de estilo en línea (solo atributos style) ni recursos externos, y sin marcos.
        $app->output->set_header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; style-src-attr 'unsafe-inline'; img-src 'self' data: blob:; font-src 'self' data:; connect-src 'self'; frame-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
        if (parse_url((string)$app->config->item('base_url'),PHP_URL_SCHEME)==='https') {
            $app->output->set_header('Strict-Transport-Security: max-age=31536000');
        }
        if ($app->session->userdata('login')!=1) { return; }
        if ($controller==='login' && in_array($method,array('index','consultar','salir'),true)) { return; }
        $id=$app->session->userdata('account_id');
        $row=$id?$app->db->query('SELECT password,rol,alta,personal_id,email FROM public.users WHERE id=?',array($id))->row_array():null;
        if (!$row || !in_array($row['rol'],array('Administrador Consultorio','Medico General','Pediatra','Odontologo','Psicologo','Enfermera','Recepcion'),true) || !in_array($row['alta'],array(true,'t','1',1),true)
            || $row['rol']!==$app->session->userdata('rol') || (int)$row['personal_id']!==(int)$app->session->userdata('idUs')
            || !hash_equals(hash('sha256',$row['password']),(string)$app->session->userdata('credential_version'))) {
            $app->session->sess_destroy();redirect('Login');
        }
        // Cierre por inactividad también en el servidor: una sesión vieja no se reutiliza aunque su archivo siga existiendo.
        $limite=(int)$app->config->item('sess_expiration');$ultima=(int)$app->session->userdata('ultima_actividad');
        if ($ultima>0 && time()-$ultima>$limite) { $app->session->sess_destroy();redirect('Login?sesion=expirada'); }
        $app->session->set_userdata('ultima_actividad',time());
        // Server-controlled attribution for every write performed on this connection.
        // Session settings are request-scoped because database persistent connections are disabled.
        $actor=array('cuenta'=>(string)$id,'personal'=>(string)$row['personal_id'],'correo'=>$row['email'],
            'nombre'=>trim($app->session->userdata('nombre').' '.$app->session->userdata('paterno').' '.$app->session->userdata('materno')),'rol'=>$row['rol']);
        $app->db->query("SELECT set_config('poli.actor',?,false),set_config('poli.solicitud',?,false),set_config('poli.ruta',?,false)",
            array(json_encode($actor,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),bin2hex(random_bytes(16)),$controller.'/'.$method));
        // Reception has an explicit route allowlist, including AJAX and POST actions.
        // New controllers and methods stay unavailable until deliberately authorized.
        if ($row['rol']==='Recepcion') {
            $routes=array(
                'login'=>array('principal','mantener'),
                'ayuda'=>array('index','guia'),
                'cuenta'=>array('index'),
                'paciente'=>array('listasegurado','listabeneficiario','listaparticular','crearasegurado','crearbeneficiario','crearparticular','nuevoasegurado','guardarasegurado','nuevobeneficiario','guardarbeneficiario','editarpersona','actualizarasegurado','actualizarbeneficiario','tabla','buscar','updatepart','validaci','infopaciente'),
                'menu'=>array('datospaciente'),
                'responsable'=>array('index','update'),
                'familiar'=>array('index','store','update','dato_fm')
            );
            if (!isset($routes[$controller]) || !in_array($method,$routes[$controller],true)) {
                show_error('Recepción solo tiene acceso al registro y los datos generales de pacientes.',403,'Acceso restringido');
            }
        }
    }
}
