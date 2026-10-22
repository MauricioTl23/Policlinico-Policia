<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ConsultaM extends MY_Controller {
	function __construct()
	{
		parent::__construct();
        $this->load->model('consultam_model');
        $this->load->model('signo_model');

    }

    public function index(){
        $rol=$this->session->userdata('rol');
        if($rol=='Medico General' || $rol=='Administrador Consultorio')
            $permiso=true;
        else
            $permiso=false;
        if($this->session->userdata('login')==1){
            if($permiso){
                $this->load->model('catalogo_model');
                $med['med']=$this->consultam_model->dato_med();
                $med['pendientes']=$this->consultam_model->pendientes_medicina((int)$this->session->userdata('historial')[0]);
                $med['cie10']=$this->catalogo_model->cie10();
                $this->load->view('templete/menu');
                $this->load->view('consultam',$med);

            //$dato['js']="<script src=''></script>";
                $dato['js']="<script src='".base_url()."assets/js/consmed.js'></script>";
                $this->load->view('templete/footer',$dato);
            }
            else
            header('Location: '.base_url().'Login/principal');
        }
        else
        header('Location: '.base_url());
    }

    public function pediatria(){
        $rol=$this->session->userdata('rol');
        if($rol=='Pediatra' || $rol=='Administrador Consultorio')
            $permiso=true;
        else
            $permiso=false;
        if($this->session->userdata('login')==1){
            if($permiso){
            $this->load->model('catalogo_model');
            $med['med']=$this->consultam_model->dato_ped();
            $med['pendientes']=$this->consultam_model->pendientes_pediatria((int)$this->session->userdata('historial')[0]);
            $med['cie10']=$this->catalogo_model->cie10();
            $this->load->view('templete/menu');
            $this->load->view('consultaped',$med);

            //$dato['js']="<script src=''></script>";
            $dato['js']="<script src='".base_url()."assets/js/consped.js'></script>";
            $this->load->view('templete/footer',$dato);}
        else
            header('Location: '.base_url().'Login/principal');
        }
        else
        header('Location: '.base_url());
    }

    public function updatem(){
        $this->consultam_model->update_med();
        header('Location: '.base_url().'ConsultaM');
    }

    public function updateped(){
        $this->consultam_model->update_ped();
        header('Location: '.base_url().'ConsultaM/pediatria');
    }

    public function updatesv(){
        $this->signo_model->update_sig();
        header('Location: '.base_url().'ConsultaM');
    }

    public function updatesv2(){
        $this->signo_model->update_sig();
        header('Location: '.base_url().'ConsultaM/pediatria');
    }

    public function store(){
        $this->consultam_model->storem();
        header('Location: '.base_url().'ConsultaM');

    }
    public function storeped(){
        $this->consultam_model->storeped();
        header('Location: '.base_url().'ConsultaM/pediatria');
    }

    public function storesigno(){
        $this->signo_model->storesigno();
        $rol=$this->session->userdata('rol');
        if($rol=='Medico General')
        header('Location: '.base_url().'ConsultaM');
        else
        header('Location: '.base_url().'ConsultaM/pediatria');
    }

    public function dato_med(){
        $idmed=$_POST['idmed'];
        $query=$this->db->query("SELECT *
        FROM medic.consulta_m m,medic.consulta_signo_vital sv, medic.cie10 c
         WHERE m.fk_id_consulta_sv=sv.id_signo
         and m.fk_id_cie10=c.id_cie10 and id_con_m=? AND m.fk_id_historial=?",array($idmed, $this->session->userdata('historial')[0]));
        $row=$query->row();
        $myObj=$query->row_array();
        if (!$myObj) { show_404(); }

        echo json_encode($myObj);
    }

    public function dato_signo(){
        $idsig=$_POST['idsigno'];
        $query=$this->db->query("SELECT * FROM medic.consulta_signo_vital WHERE id_signo=? AND fk_id_historial=?",array($idsig, $this->session->userdata('historial')[0]));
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
