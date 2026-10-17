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
		$this->load->view('login', array('login_error' => $error));
	}

	public function consultar()
	{
    	$usr=$this->input->post('user');
		$con=$this->input->post('pass');
		$this->load->model('usuario_model');
		$respuesta=is_string($usr)&&is_string($con)?$this->usuario_model->verificalogin($usr,$con):false;
		if ($respuesta)
		{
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
            $this->index('La cuenta o la contraseña no son correctas. Revisa tus datos e inténtalo de nuevo.');
        }
	}

	public function principal()
	{
		if($this->session->userdata('login')==1){
			$this->load->view('templete/header');
			$this->load->view($this->session->userdata('rol')==='Recepcion'?'principal_recepcion':'principal');
			$dato['js']="<script src=''></script>";
			$this->load->view('templete/footer',$dato);
		}
		else redirect('');
	}

	public function salir(){
		$this->session->sess_destroy();
		redirect('');
	}
}
