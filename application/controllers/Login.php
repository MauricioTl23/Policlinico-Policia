<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {
	function __construct()
	{
		parent::__construct();
		$this->load->model('usuario_model');
	}

	public function index($error = null)
	{
		if ($error === null && $this->input->get('sesion') === 'expirada') { $error = 'Tu sesión se cerró por inactividad. Ingresa nuevamente para continuar.'; }
		$this->load->view('login', array('login_error' => $error));
	}

	private function minutos($segundos)
	{
		return max(1,(int)ceil($segundos/60));
	}

	private function bloqueado($minutos)
	{
		$this->output->set_status_header(429);
		$this->output->set_header('Retry-After: '.($minutos*60));
		$this->index('Por seguridad, el acceso se bloqueó temporalmente tras varios intentos fallidos. Inténtalo de nuevo en '.$minutos.' '.($minutos===1?'minuto':'minutos').'.');
	}

	public function consultar()
	{
		$this->load->model('acceso_model');
		$usr=$this->input->post('user');
		$con=$this->input->post('pass');
		$cuenta=$this->acceso_model->normalizar($usr);
		$ip=(string)$this->input->ip_address();
		$espera=$this->acceso_model->espera($cuenta,$ip);
		if ($espera>0) {
			$this->acceso_model->registrar($cuenta,'bloqueado');
			$this->bloqueado($this->minutos($espera));
			return;
		}
		$respuesta=is_string($usr)&&is_string($con)?$this->usuario_model->verificalogin($usr,$con):false;
		if ($respuesta)
		{
			$this->acceso_model->registrar($cuenta,'correcto',(int)$respuesta[0]->account_id);
			$this->acceso_model->mantenimiento();
			$this->session->sess_regenerate(TRUE);
			$datosusr = array(
                'account_id'=>$respuesta[0]->account_id,
                'credential_version'=>hash('sha256',$respuesta[0]->password),
				'grado'=>$respuesta[0]->grado,
				'nombre' =>$respuesta[0]->nombre,
				'paterno' =>$respuesta[0]->apellido_paterno,
				'materno' =>$respuesta[0]->apellido_materno,
				'rol' =>$respuesta[0]->rol,
				'completo' =>$respuesta[0]->grado.' '.$respuesta[0]->nombre.' '.
				$respuesta[0]->apellido_paterno.' '.$respuesta[0]->apellido_materno,
				'unidad'=>$respuesta[0]->unidad,
				'idUs'=>$respuesta[0]->id,
				'login'=>1
			  );
			  $this->session->set_userdata($datosusr);
			$this->principal();
		}
		else
		{
			$this->acceso_model->registrar($cuenta,'fallido');
			$espera=$this->acceso_model->espera($cuenta,$ip);
			if ($espera>0) { $this->bloqueado($this->minutos($espera));return; }
            $this->index('La cuenta o la contraseña no son correctas. Revisa tus datos e inténtalo de nuevo.');
        }
	}

	/** Señal de actividad del navegador: la petición ya renueva el tiempo de la sesión. */
	public function mantener()
	{
		$this->output->set_content_type('application/json');
		if ($this->input->method()!=='post') { $this->output->set_status_header(405)->set_output('{"ok":false}');return; }
		if ($this->session->userdata('login')!=1) { $this->output->set_status_header(401)->set_output('{"ok":false}');return; }
		$this->output->set_output('{"ok":true}');
	}

	public function principal()
	{
		if($this->session->userdata('login')==1){
			$this->load->view('templete/header');
			if ($this->session->userdata('rol')==='Recepcion') { $this->load->view('principal_recepcion'); }
			else { $this->load->model('resumen_model');$this->load->view('principal',$this->resumen_model->inicio()); }
			$dato['js']="<script src=''></script>";
			$this->load->view('templete/footer',$dato);
		}
		else redirect('');
	}

	public function salir(){
		if ($this->session->userdata('login')==1) {
			$this->load->model('acceso_model');
			$email=$this->db->query('SELECT email FROM public.users WHERE id=?',array((int)$this->session->userdata('account_id')))->row_array();
			$this->acceso_model->registrar($this->acceso_model->normalizar($email['email']??''),'salida',(int)$this->session->userdata('account_id'),$this->input->post('motivo')==='inactividad'?'Cierre por inactividad':null);
		}
		$this->session->sess_destroy();
		redirect('');
	}
}
