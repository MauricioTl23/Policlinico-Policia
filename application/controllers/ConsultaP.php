<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ConsultaP extends MY_Controller {
	function __construct()
	{
		parent::__construct();
        $this->load->model('consultap_model');
        $rol=$this->session->userdata('rol');
    }

    public function index(){
        $rol=$this->session->userdata('rol');
        if($this->session->userdata('login')==1){
            if($rol=='Psicologo'){
                $this->load->model('catalogo_model');
                $psi['psi']=$this->consultap_model->dato_psi();
                $psi['cie10']=$this->catalogo_model->cie10();
                $this->load->view('templete/menu');
                $this->load->view('consultap',$psi);

            //$dato['js']="<script src=''></script>";
                $dato['js']="<script src='".base_url()."assets/js/modpsi.js'></script>";
                $this->load->view('templete/footer',$dato);}
                else
                header('Location: '.base_url().'Login/principal');
            }
        else
        header('Location: '.base_url());
    }

    public function update(){
        $rol=$this->session->userdata('rol');
        if($rol=='Psicologo'){
                $this->consultap_model->update_psi();}
        header('Location: '.base_url().'ConsultaP');

    }

    public function store(){
        $rol=$this->session->userdata('rol');
        if($rol=='Psicologo'){
                $this->consultap_model->store();}
        header('Location: '.base_url().'ConsultaP');
    }

    public function dato_psi(){
        $idpsi=$_POST['idpsi'];
        $query=$this->db->query("SELECT * FROM medic.consulta_psi ps, medic.cie10 c WHERE
        ps.fk_id_cie10=c.id_cie10 and id_cons_psi=? AND ps.fk_id_historial=?",array($idpsi, $this->session->userdata('historial')[0]));
        $row=$query->row();

        $myObj=$query->row_array();
        if (!$myObj) { show_404(); }

        echo json_encode($myObj);
    }

    public function dato_cie(){
        $idcie=$_POST['idcie'];
        $query=$this->db->query("SELECT * FROM medic.cie10 WHERE id_cie10=?",array($idcie));
        $row=$query->row();

        $myObj=$query->row_array();
        if (!$myObj) { show_404(); }

        echo json_encode($myObj);
    }

    public function dato_codigo(){
        $cod=$_POST['codigo'];
        $query=$this->db->query("SELECT * FROM medic.cie10 WHERE codigo=?",array($cod));
        $row=$query->row();

        $myObj=$query->row_array();
        if (!$myObj) { show_404(); }

        echo json_encode($myObj);
    }
}
