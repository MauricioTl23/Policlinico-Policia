<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hpsicologia extends MY_Controller {
	function __construct()
	{
		parent::__construct();
        $this->load->model('hpsicologia_model');
        $rol=$this->session->userdata('rol');
    }

    public function index(){
        $rol=$this->session->userdata('rol');
        if($this->session->userdata('login')==1){
            if($rol=='Psicologo'){
            $hpsi['hpsi']=$this->hpsicologia_model->dato_hpsi();
            $this->load->view('templete/menu');
            $this->load->view('hpsicologia',$hpsi);

            //$dato['js']="<script src=''></script>";
            $dato['js']="<script src='".base_url()."assets/js/modhpsi.js'></script>";
            $this->load->view('templete/footer',$dato);}
            else
                header('Location: '.base_url().'Login/principal');
        }

        else
            header('Location: '.base_url());
    }

    public function update(){
        $this->hpsicologia_model->update_hpsi();
        header('Location: '.base_url().'Hpsicologia');

    }

    public function store(){
        $this->hpsicologia_model->store();
        header('Location: '.base_url().'Hpsicologia');

    }

    public function dato_hpsi(){
        $idhpsi=$_POST['idhpsi'];
        $query=$this->db->query("SELECT * FROM medic.historial_psi WHERE id_psicologia=? AND fk_id_historial=?",array($idhpsi, $this->session->userdata('historial')[0]));
        $row=$query->row();

        $myObj=$query->row_array();
        if (!$myObj) { show_404(); }

        echo json_encode($myObj);
    }
}
