<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Signo extends MY_Controller {
	function __construct()
	{
		parent::__construct();
		$this->load->model('signo_model');
	}

	public function storep()
	{
        $this->signo_model->store();
        header('Location: '.base_url().'Paciente/listaparticular');
	}

	public function storea()
	{
        $this->signo_model->store();
        header('Location: '.base_url().'Paciente/listasegurado');
	}

	public function storeb()
	{
        $this->signo_model->store();
        header('Location: '.base_url().'Paciente/listabeneficiario');
	}

	public function update()
	{
	$this->signo_model->update();
        header('Location: '.base_url().'Paciente/listaparticular');
        
	}
}