<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu extends MY_Controller {
	function __construct()
	{
		parent::__construct();

    }

    public function menuh($id){
		$this->db->where('id_historial',$id);
		$historial=$this->db->get('medic.historial');
        $tipo=$historial->result_array()[0]['tipo'];
		$paciente=$historial->result_array()[0]['fk_id_paciente'];
        $this->session->unset_userdata('historial');
		$this->session->set_userdata('historial',array($id,$tipo,$paciente));
    }

    public function datosPaciente($id){
		if($this->session->userdata('login')==1){
			$this->menuh($id);
			$tip=$this->session->userdata('historial')[1];
			$this->load->view('templete/menu');
			if($tip=='PARTICULAR' || $tip=='ESTUDIANTE')
				$this->load->view('datopac');
			else {
				$this->load->view('datopac1');				
				}
		    $dato['js']="<script src='".base_url()."assets/js/datopaciente.js'></script>";
		    $this->load->view('templete/footer',$dato);}
		else
        header('Location: '.base_url());
    }

    
    

}