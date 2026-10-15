<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fisico extends MY_Controller {
	function __construct()
	{
		parent::__construct();
        $this->load->model('fisico_model');

    }

    public function index(){
        if($this->session->userdata('login')==1){
            $fisico['fisico']=$this->fisico_model->dato_fisico();
            $this->load->view('templete/menu');
            $this->load->view('fisico',$fisico);
            $dato['js']="<script src=''></script>";
            //$dato['js']="<script src='".base_url()."assets/js/modfam.js'></script>";
            $this->load->view('templete/footer',$dato);}
        else
        header('Location: '.base_url());
    }

    public function update(){
        $this->fisico_model->update_fis();
        header('Location: '.base_url().'Fisico');
        
    }

}