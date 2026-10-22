<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu extends MY_Controller {
	function __construct()
	{
		parent::__construct();

    }

    private function menuh($id){
        if (!ctype_digit((string)$id)||(int)$id<1||(int)$id>2147483647) { show_404(); }
		$this->db->where('id_historial',(int)$id);
		$historial=$this->db->get('medic.historial');
        if (!$historial->num_rows()) { $this->session->unset_userdata('historial');show_404(); }
        if ($historial->result_array()[0]['anulado_at']!==null) {
            $this->session->unset_userdata('historial');
            $admin=$this->session->userdata('rol')==='Administrador Consultorio';
            $this->session->set_flashdata('ui_error','Este historial fue anulado y no se puede abrir.'.($admin?' Puedes restaurarlo desde «Historiales anulados».':''));
            redirect($admin?'Paciente/anulados':'Paciente/listaparticular');
        }
        $tipo=$historial->result_array()[0]['tipo'];
		$paciente=$historial->result_array()[0]['fk_id_paciente'];
        $this->session->unset_userdata('historial');
		$this->session->set_userdata('historial',array($id,$tipo,$paciente));
        $this->capturar_edicion();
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