<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bucal extends CI_Controller {
	function __construct()
	{
		parent::__construct();
        $this->load->model('bucal_model');

    }

    public function index(){
        if($this->session->userdata('login')==1){
            $bucal['bucal']=$this->bucal_model->dato_bucal();
            $this->load->view('templete/menu');
            $this->load->view('bucal',$bucal);
            $dato['js']="<script src=''></script>";
            //$dato['js']="<script src='".base_url()."assets/js/modfam.js'></script>";
            $this->load->view('templete/footer',$dato);}
        else
        header('Location: '.base_url());
    }

    public function update(){
        $this->bucal_model->update_buc();
        header('Location: '.base_url().'Bucal');
        
    }

}