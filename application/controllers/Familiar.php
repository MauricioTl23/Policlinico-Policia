<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Familiar extends MY_Controller {
	function __construct()
	{
		parent::__construct();
        $this->load->model('familiar_model');

    }

    public function index(){
        if($this->session->userdata('login')==1){
            $fam['fam']=$this->familiar_model->dato_familiar();
            $this->load->view('templete/menu');
            if($this->session->userdata('historial')[1]=='ASEGURADO' || $this->session->userdata('historial')[1]=='BENEFICIARIO')
                $this->load->view('familiar1',$fam);
            else
                $this->load->view('familiar',$fam);

            //$dato['js']="<script src=''></script>";
            $dato['js']="<script src='".base_url()."assets/js/modfam.js'></script>";
            $this->load->view('templete/footer',$dato);}
        else
        header('Location: '.base_url());
    }

    public function update(){
        $this->familiar_model->update_fam();
        header('Location: '.base_url().'Familiar');

    }


    public function store(){
        $this->familiar_model->store();
        header('Location: '.base_url().'Familiar');

    }

    public function dato_fm(){
        $idfam=$_POST['idfamiliar'];
        $query=$this->db->query("SELECT * FROM medic.familiar WHERE id_familiar=? AND fk_id_paciente=?",array($idfam, $this->session->userdata('historial')[2]));
        $row=$query->row();

        $myObj=$query->row_array();
        if (!$myObj) { show_404(); }

        echo json_encode($myObj);
    }
}
