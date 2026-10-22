<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ConsultaO extends MY_Controller {
	function __construct()
	{
		parent::__construct();
        $this->load->model('consultao_model');
        $this->load->model('signo_model');
        $rol=$this->session->userdata('rol');
        if($rol=='Odontologo' || $rol=='Administrador Consultorio')
            $permiso=true;
        else
            $permiso=false;
    }

    public function index(){
        $rol=$this->session->userdata('rol');
        if($rol=='Odontologo' || $rol=='Administrador Consultorio')
            $permiso=true;
        else
            $permiso=false;
        if($this->session->userdata('login')==1){
            if($permiso){
            $this->load->model('catalogo_model');
            $odn['odn']=$this->consultao_model->dato_odn();
            $odn['pendientes']=$this->consultao_model->signos_recientes((int)$this->session->userdata('historial')[0]);
            $odn['cie10']=$this->catalogo_model->cie10();
            $odn['piezas']=$this->catalogo_model->piezas((int)$this->session->userdata('historial')[0]);
            $this->load->view('templete/menu');
            $this->load->view('consultaodn',$odn);
            //$dato['js']="<script src=''></script>";
            $dato['js']="<script src='".base_url()."assets/js/consodn.js'></script>";
            $this->load->view('templete/footer',$dato);}
            else
            header('Location: '.base_url().'Login/principal');
        }
        else
        header('Location: '.base_url());
    }

    public function updateo(){
        $rol=$this->session->userdata('rol');
        if($rol=='Odontologo'){
                $this->consultao_model->update_odn();}
        header('Location: '.base_url().'ConsultaO');

    }

    public function updatesv(){
        $rol=$this->session->userdata('rol');
        if($rol=='Odontologo'){
                $this->signo_model->update_sig();}
        header('Location: '.base_url().'ConsultaO');

    }

    public function storeodn(){
        $rol=$this->session->userdata('rol');
        if($rol=='Odontologo'){
                $this->consultao_model->storeodn();}
        header('Location: '.base_url().'ConsultaO');

    }

    public function dato_odn(){
        $idodn=$_POST['idodn'];
        $query=$this->db->query("SELECT *
        FROM medic.consulta_o o,medic.consulta_signo_vital sv, medic.cie10 c, medic.odontograma d
         WHERE o.fk_id_consulta_sv=sv.id_signo and d.id_odonto=o.fk_id_odontograma
         and o.fk_id_cie10=c.id_cie10 and o.id_consulta_o=? AND o.fk_id_historial=?",array($idodn, $this->session->userdata('historial')[0]));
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

    public function dato_odonto(){
        $idodonto=$_POST['idodonto'];
        $query=$this->db->query("SELECT * FROM medic.odontograma WHERE id_odonto=?
        and fk_id_historial=?",array($idodonto,$this->session->userdata('historial')[0]));
        $row=$query->row();
        $myObj=$query->row_array();
        if (!$myObj) { show_404(); }
        echo json_encode($myObj);
    }

    public function storesigno()
	{
        $this->signo_model->storesigno();
        header('Location: '.base_url().'ConsultaO');
	}
}
