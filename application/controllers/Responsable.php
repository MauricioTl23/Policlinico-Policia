<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Responsable extends CI_Controller {
	function __construct()
	{
		parent::__construct();
        $this->load->model('responsable_model');

    }

    public function index(){
        if($this->session->userdata('login')==1){
            $respon['respon']=$this->datoResp();
            $this->load->view('templete/menu');
            $this->load->view('responsable',$respon);
            $dato['js']="<script src=''></script>";
            $this->load->view('templete/footer',$dato);}
        else
        header('Location: '.base_url());
    }

    public function datoResp(){
        $idh=$this->session->userdata('historial')[0];
		$htipo=$this->session->userdata('historial')[1];
        $idpac=$this->session->userdata('historial')[2];
        if($htipo=='PARTICULAR' || $htipo=='ESTUDIANTE' || $htipo=='BENEFICIARIO' )
        {
            return ($this->responsable_model->resp_par($idh));
        }
        elseif ($htipo=='ASEGURADO') {
            return ($this->responsable_model->resp_as($idpac));
        }
    }

    public function update(){
        $this->responsable_model->update_resp();
        header('Location: '.base_url().'Responsable');
        
    }
}