<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Antecedente extends CI_Controller {
	function __construct()
	{
		parent::__construct();
        $this->load->model('antecedente_model');

    }

    public function index(){
        if($this->session->userdata('login')==1){
            $ante['ante']=$this->antecedente_model->dato_antecedente();
            $this->load->view('templete/menu');
            $this->load->view('antecedente',$ante);
            $dato['js']="<script src=''></script>";
//            $dato['js']="<script src='".base_url()."assets/js/responsable.js'></script>";
            $this->load->view('templete/footer',$dato);}
        else
        header('Location: '.base_url());
    }

    public function update(){
        $this->antecedente_model->update_ant();
        header('Location: '.base_url().'Antecedente');
        
    }
}