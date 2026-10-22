<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Server-side access rules matching the existing clinical navigation. */
class MY_Controller extends CI_Controller
{
    public $edicion_versiones = null;

    protected function capturar_edicion()
    {
        // Una validación fallida vuelve a mostrar la versión ORIGINAL, nunca autoriza datos viejos con una firma nueva.
        if ($this->input->method()==='post') {
            $value=$this->input->post('poli_edicion');$this->edicion_versiones=is_string($value)&&strlen($value)<=8192?$value:'';
        } else {
            $this->load->library('Edicion_segura');$this->edicion_versiones=$this->edicion_segura->versiones();
        }
    }
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('login')!=1) { redirect('Login'); }
        $role=$this->session->userdata('rol');
        $all=array('Administrador Consultorio','Medico General','Pediatra','Odontologo','Psicologo','Enfermera','Recepcion');
        $controller=strtolower($this->router->class);
        $method=strtolower($this->router->method);
        $admin='Administrador Consultorio';
        $allowed=$all;
        if (in_array($controller,array('usuarios','respaldos','bitacora'),true)) { $allowed=array($admin);
        } elseif ($controller==='consultam') {
            if (in_array($method,array('pediatria','updateped','updatesv2','storeped'),true)) {
                $allowed=array($admin,'Pediatra');
            } elseif (in_array($method,array('index','updatem','updatesv','store'),true)) {
                $allowed=array($admin,'Medico General');
            } else { $allowed=array($admin,'Medico General','Pediatra'); }
        } elseif ($controller==='paciente' && in_array($method,array('anularhistorial','guardaranulacion','anulados','restaurarhistorial'),true)) { $allowed=array($admin);
        } elseif ($controller==='paciente' && in_array($method,array('editarpersona','actualizarasegurado','actualizarbeneficiario'),true)) { $allowed=array($admin,'Recepcion');
        } elseif ($controller==='fisico') { $allowed=array($admin,'Medico General','Pediatra');
        } elseif (in_array($controller,array('bucal','odontograma','consultao'),true)) { $allowed=array($admin,'Odontologo');
        } elseif (in_array($controller,array('consultap','hpsicologia'),true)) { $allowed=array('Psicologo');
        } elseif ($controller==='impresion') {
            $printRoles=array('hojapsi'=>array('Psicologo'),'consulta_medica'=>array($admin,'Medico General'),'consulta_pediat'=>array($admin,'Pediatra'),'consulta_odonto'=>array($admin,'Odontologo'));
            $allowed=$printRoles[$method]??array($admin,'Medico General','Pediatra','Odontologo','Enfermera');
        } elseif ($controller==='signo') { $allowed=array($admin,'Medico General','Pediatra','Odontologo','Enfermera');
        } elseif ($controller==='informe') {
            $reports=array('informe_med'=>'Medico General','imp_inf_med'=>'Medico General',
                'informe_est'=>'Medico General','datos_est'=>'Medico General','imp_med_est'=>'Medico General',
                'informe_ped'=>'Pediatra','imp_inf_ped'=>'Pediatra',
                'informe_odn'=>'Odontologo','imp_inf_odn'=>'Odontologo',
                'informe_psi'=>'Psicologo','imp_inf_psi'=>'Psicologo');
            $allowed=isset($reports[$method])?array($admin,$reports[$method]):array($admin);
        }
        if (!in_array($role,$allowed,true)) {
            show_error('Tu rol no tiene permiso para acceder a esta sección o realizar esta acción.',403,'Acceso restringido');
        }
        $needsHistory=in_array($controller,array('antecedente','bucal','consultam','consultao','consultap','familiar','fisico','hpsicologia','impresion','odontograma','responsable'),true)
            || ($controller==='signo' && $method==='update')
            || ($controller==='paciente' && in_array($method,array('infopaciente','updatepart','editarpersona','actualizarasegurado','actualizarbeneficiario','anularhistorial','guardaranulacion'),true));
        if ($needsHistory) {
            $history=$this->session->userdata('historial');
            $record=is_array($history)&&isset($history[0])?$this->db->where('id_historial',(int)$history[0])->where('anulado_at IS NULL',null,false)->get('medic.historial')->row_array():null;
            if (!$record) {
                $this->session->unset_userdata('historial');
                $this->session->set_flashdata('ui_error','Selecciona primero un paciente y abre su historial para continuar.');redirect('Paciente/listaparticular');
            }
            $history=array($record['id_historial'],$record['tipo'],$record['fk_id_paciente']);$this->session->set_userdata('historial',$history);
            if (($controller==='familiar'&&in_array($method,array('store','update'),true)) || ($controller==='signo' && $method==='update')
            || ($controller==='paciente'&&$method==='updatepart')) {
                if (!in_array($history[1],array('PARTICULAR','ESTUDIANTE'),true)) { show_error('Este registro proviene del personal asegurado y no se edita desde este formulario.',403); }
            }
            if ($controller==='responsable'&&$method==='update'&&$history[1]==='ASEGURADO') { show_error('El contacto del asegurado proviene de su registro de personal.',403); }
            // Nunca interpretar el formulario de otra pestaña usando la ficha actual de la sesión.
            $post=$this->input->method()==='post';
            $token=$post?$this->input->post('poli_historial'):$this->input->get('poli_historial');
            if (!$post && $this->input->is_ajax_request()) { $token=$this->input->get_request_header('X-Poli-Historial'); }
            $required=$post || $this->input->is_ajax_request() || ($controller==='impresion' && $method!=='index');
            if (($required || $token!==null) && (!is_string($token) || $token==='' || !hash_equals(poli_contexto_historial(),$token))) {
                $message='Cambió el paciente abierto o el formulario ya no es válido. No se guardaron cambios ni se generó el documento. Vuelve a abrir el historial del paciente que quieres atender.';
                $this->output->set_header('Cache-Control: no-store, private');
                if ($this->input->is_ajax_request()) {
                    $this->output->set_status_header(409)->set_content_type('application/json')
                        ->set_output(json_encode(array('error'=>'historial_cambiado','message'=>$message),JSON_UNESCAPED_UNICODE));
                    $this->output->_display();exit;
                }
                show_error($message,409,'Revisa el paciente antes de continuar');
            }
            $this->capturar_edicion();

        }
    }
}
