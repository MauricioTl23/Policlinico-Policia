<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Paciente extends MY_Controller {
	function __construct()
	{
		parent::__construct();
        $this->load->model('paciente_model');
        $this->load->model('signo_model');

	}

	public function listasegurado()
	{
		if($this->session->userdata('login')==1){
			$this->session->unset_userdata('historial');
			$this->load->view('templete/header');
			$this->load->view('asegurado');
			//$dato['js']="<script src=''></script>";
			$dato['js']="<script src='".base_url()."assets/js/paciente2.js'></script>";
			$this->load->view('templete/footer',$dato);}
		else
        	header('Location: '.base_url());
    }

	public function listabeneficiario()
	{
		if($this->session->userdata('login')==1){
			$this->session->unset_userdata('historial');
			$this->load->view('templete/header');
			$this->load->view('beneficiario');
			//$dato['js']="<script src=''></script>";
			$dato['js']="<script src='".base_url()."assets/js/paciente2.js'></script>";
			$this->load->view('templete/footer',$dato);}
		else
        	header('Location: '.base_url());

	}

	public function listaparticular()
	{
		if($this->session->userdata('login')==1){
			$this->session->unset_userdata('historial');
			$this->load->view('templete/header');
		$this->load->view('particular');
		$dato['js']="<script src='".base_url()."assets/js/paciente.js'></script>";
		$this->load->view('templete/footer',$dato);}
		else
        header('Location: '.base_url());
    }

    public function crearAsegurado($id){
        if (!ctype_digit((string)$id)||(int)$id<1||(int)$id>2147483647||!$this->db->where('id',(int)$id)->get('public.personal')->num_rows()) { show_404(); }
        if (!$this->paciente_model->storeAsegurado((int)$id)) { $this->session->set_flashdata('ui_error','No se pudo completar el historial. No se guardaron cambios.'); }
        header('Location: '.base_url().'Paciente/listasegurado');
	}
    public function crearParticular(){
        if ($this->paciente_model->storeParticular()) {
            $this->session->set_flashdata('ui_success', 'El paciente y su historial clínico se registraron correctamente. Puedes buscarlo en el directorio.');
        } else {
            $this->session->set_flashdata('ui_error', 'No se pudo registrar al paciente. Revisa si su cédula de identidad ya está registrada.');
        }
        redirect('Paciente/listaparticular');
    }


	public function crearBeneficiario($id){
        if (!ctype_digit((string)$id)||(int)$id<1||(int)$id>2147483647||!$this->db->where('id',(int)$id)->get('public.grupo_familiar')->num_rows()) { show_404(); }
        if (!$this->paciente_model->storeBeneficiario((int)$id)) { $this->session->set_flashdata('ui_error','No se pudo completar el historial. No se guardaron cambios.'); }
        header('Location: '.base_url().'Paciente/listabeneficiario');
	}

	public function updatePart(){
		$idh=$this->session->userdata('historial')[0];
        if ($this->paciente_model->updateParticular()) {
            $this->session->set_flashdata('ui_success', 'Los datos del paciente se guardaron correctamente.');
        } else {
            $this->session->set_flashdata('ui_error', 'No se pudieron guardar los cambios. Revisa los datos e inténtalo nuevamente.');
        }
        header('Location: '.base_url().'Menu/datosPaciente/'.$idh);
	}

	public function index(){

	}

	public function validaci(){
		$ci=$_POST['ci'];
		$result=$this->db->query('SELECT 1 FROM medic.paciente WHERE upper(trim(ci))=?',array($ci));
		echo $result->num_rows();
	}

	public function infopaciente(){
		$idh=$this->session->userdata('historial')[0];
		$htipo=$this->session->userdata('historial')[1];
		$idpac=$this->session->userdata('historial')[2];
		if($htipo=='PARTICULAR' || $htipo=='ESTUDIANTE')
		{
			$query="SELECT h.codigo,date(fecha) as fecha ,h.tipo,p.id_paciente
			,p.ci,p.nombre,p.apellido_paterno,
			p.apellido_materno,p.genero,p.estado_civil,p.lugar_nacimiento,p.fecha_nacimiento,
			p.telefono,p.celular,p.direccion,p.profesion,p.grupo_sanguineo,p.lugar,'SIN' as grado
			,age(p.fecha_nacimiento) as edad
			FROM medic.historial h,medic.paciente p
			where h.fk_id_paciente = p.id_paciente and h.tipo=?
			and p.id_paciente=?";
			$paciente=$this->db->query($query,array($htipo,$idpac));
			//$this->session->set_userdata(('historial')[3]=>'l');
			$this->session->set_userdata(['edad'=>$paciente->result_array()[0]['edad']]);
			echo json_encode($paciente->result());

		}
		elseif($htipo=='ASEGURADO')
		{
			$query="SELECT h.codigo,date(fecha) as fecha,h.tipo,p.id,apellido_paterno,
			 apellido_materno,
  			 nombre,
  			 genero,
  			 grado,
  			 lugar_nacimiento,
  			 fecha_nacimiento,
  		     ci,
  			 estado_civil,
  			 profesion,
  			 telefono,
  			 celular,
  			 grupo_sanguineo,
			   'INTERNO' as lugar,
			   direccion,age(fecha_nacimiento) as edad
			FROM medic.historial h JOIN public.personal p ON h.fk_id_paciente=p.id LEFT JOIN LATERAL (SELECT direccion FROM public.domicilio WHERE personal_id=p.id ORDER BY id DESC LIMIT 1) d ON true
			where h.tipo=?
			and p.id=?";
						$paciente=$this->db->query($query,array($htipo,$idpac));
			$this->session->set_userdata(array('edad'=>$paciente->row_array()['edad']));
			echo json_encode($paciente->result());
		}
		elseif($htipo=='BENEFICIARIO')
		{
			$query="SELECT h.codigo,date(fecha) as fecha,h.tipo,
			   p.id,apellido_paterno,
			  apellido_materno,
			  nombre,
			  genero,
			  'SIN' as grado,
			  lugar_nacimiento,
			  fecha_nacimiento,
			  ci,
			  genero as estado_civil,
			  ocupacion as profesion,
			  telefono,
			  '0' as celular,
			  grupo_sanguineo,
			   'INTERNO' as lugar,
			  direccion ,age(fecha_nacimiento) as edad
			  FROM medic.historial h, public.grupo_familiar p
			where h.fk_id_paciente = p.id and h.tipo=?
			and p.id=?";
				$paciente=$this->db->query($query,array($htipo,$idpac));
			$this->session->set_userdata(['edad'=>$paciente->result_array()[0]['edad']]);
			echo json_encode($paciente->result());
		}
		else
        header('Location: '.base_url().'Paciente/listaparticular');

	}



}
