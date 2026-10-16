<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Odontograma extends MY_Controller {
	function __construct()
	{
		parent::__construct();
        $this->load->model('odontograma_model');

    }

    public function index(){
        $rol=$this->session->userdata('rol');
        if($rol=='Odontologo' || $rol=='Administrador Consultorio')
            $permiso=true;
        else
            $permiso=false;
        if($this->session->userdata('login')==1){
            if($permiso){
            $odonto['odonto']=$this->odontograma_model->datos_od();
            $this->load->view('templete/menu');
            $this->load->view('odontograma',$odonto);
            //$dato['js']="<script src=''></script>";
            $dato['js']="<script src='".base_url()."assets/js/odonto.js'></script>";
            $this->load->view('templete/footer',$dato);}
            else
            header('Location: '.base_url().'Login/principal');
        }
        else
        header('Location: '.base_url());
    }

    public function imagen(){
        $rol=$this->session->userdata('rol');
        if($rol=='Odontologo' || $rol=='Administrador Consultorio')
            $permiso=true;
        else
            $permiso=false;
        if($this->session->userdata('login')==1){
            if($permiso){
            $odonto['odonto']=$this->odontograma_model->datos_od();
            $odonto['js']="<script src='".base_url()."assets/js/odonto.js'></script>";
            $this->load->view('odontograma1',$odonto);
            //$dato['js']="<script src=''></script>";
        }
            else
            header('Location: '.base_url().'Login/principal');
        }
        else
        header('Location: '.base_url());
    }

    public function update(){
        $this->odontograma_model->update_odonto();
        header('Location: '.base_url().'Odontograma');

    }

    public function dato(){
        $diente=$_POST['idodonto'];
        $idh=$this->session->userdata('historial')[0];
        $query="SELECT
        id_odonto,diente,detalle,estado,
         superior,arriba,abajo,izquierda,derecha,
         case when estado IN ('CORONA NECESARIA','CORONA REALIZADA','EXTRACCION NECESARIA','EXTRACCION REALIZADA','ENDODONCIA NECESARIA','ENDODONCIA REALIZADA','SELLANTE REALIZADO','SELLANTE NECESARIO','PROTESIS TOTAL NECESARIA','PROTESIS TOTAL REALIZADA','PROTESIS FIJA REALIZADA I','PROTESIS FIJA REALIZADA F','PROTESIS REALIZADA','PROTESIS REMOVIBLE REALIZADA I','PROTESIS REMOVIBLE REALIZADA F','PROTESIS FIJA NECESARIA I','PROTESIS FIJA NECESARIA F','PROTESIS REMOVIBLE NECESARIA I','PROTESIS REMOVIBLE NECESARIA F','PROTESIS NECESARIA') THEN concat(estado,'.jpg') else '' end as estado0,
        case when superior='NORMAL' THEN 'white' when superior='REQUIERE' then 'red' when superior='REALIZADO' THEN 'blue' else 'white' end as superior0,
        case when arriba='NORMAL' THEN 'white' when arriba='REQUIERE' then 'red' when arriba='REALIZADO' THEN 'blue' else 'white' end as arriba0,
        case when abajo='NORMAL' THEN 'white' when abajo='REQUIERE' then 'red' when abajo='REALIZADO' THEN 'blue' else 'white' end as abajo0,
        case when izquierda='NORMAL' THEN 'white' when izquierda='REQUIERE' then 'red' when izquierda='REALIZADO' THEN 'blue' else 'white' end as izquierda0,
        case when derecha='NORMAL' THEN 'white' when derecha='REQUIERE' then 'red' when derecha='REALIZADO' THEN 'blue' else 'white' end as derecha0

        from medic.odontograma where id_odonto=? AND fk_id_historial=?";
        $resultado=$this->db->query($query,array($diente,$idh));

        $myObj=$resultado->row_array();
        if (!$myObj) { show_404(); }

        echo json_encode($myObj);
    }

    private function pieza($num){
        $idh=$this->session->userdata('historial')[0];
        $query="SELECT
        id_odonto,diente,detalle,estado,
         superior,arriba,abajo,izquierda,derecha
        from medic.odontograma where diente=? and fk_id_historial=?";
        $resultado=$this->db->query($query,array($num,$idh));
        if($resultado->num_rows()>=1)
            $myObj=$resultado->row_array();
        if (!$myObj) { show_404(); }
        else
            $myObj=false;
        return $myObj;
    }

    public function imprimirodonto(){
        $odonto['odonto']=$this->odontograma_model->datos_od();
        $odonto['js']="<script src='".base_url()."assets/js/odonto.js'></script>";
        $this->load->view('odontograma1',$odonto);
        echo '';

    }

}
