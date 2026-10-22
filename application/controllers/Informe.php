<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Informe extends MY_Controller {
	function __construct()
	{
		parent::__construct();
        $this->load->model('informe_model');

    }

    public function informe_psi(){
        if($this->session->userdata('login')==1){
            if (isset($_POST['fec'])){
                $data['fec']=$_POST['fec'];
            }else{
                $data['fec']=date('Y-m-d');
            }
            $data['inf']=$this->informe_model->informePsi($data['fec']);
            $this->load->view('templete/header');
            $this->load->view('informepsi',$data);
            $dato['js']="<script src=''></script>";
            //$dato['js']="<script src='".base_url()."assets/js/modfam.js'></script>";
            $this->load->view('templete/footer',$dato);}
        else
        header('Location: '.base_url());
    }

    public function informe_med(){
        if($this->session->userdata('login')==1){
            if (isset($_POST['fec']) ){
                $data['fec']=$_POST['fec'];
            }else{
                $data['fec']=date('Y-m-d');
            }
            $data['inf']=$this->informe_model->informeMed($data['fec'],'MEDICINA GENERAL');
            $this->load->view('templete/header');
            $this->load->view('informemed',$data);
            $dato['js']="<script src=''></script>";
            //$dato['js']="<script src='".base_url()."assets/js/modfam.js'></script>";
            $this->load->view('templete/footer',$dato);}
        else
        header('Location: '.base_url());
    }

    public function informe_est(){
        if($this->session->userdata('login')==1){
            $this->load->view('templete/header');
            $this->load->view('informest');
            //$dato['js']="<script src=''></script>";
            $dato['js']="<script src='".base_url()."assets/js/infest.js'></script>";
            $this->load->view('templete/footer',$dato);}
        else
        header('Location: '.base_url());
    }

    public function datos_est(){
        $fecha=$_POST['fec'];
        $lugar=$_POST['esbapol'];
        echo json_encode($this->informe_model->informeEst($fecha,$lugar));

    }

    public function informe_ped(){
        if($this->session->userdata('login')==1){
            if (isset($_POST['fec'])){
                $data['fec']=$_POST['fec'];
            }else{
                $data['fec']=date('Y-m-d');
            }
            $data['inf']=$this->informe_model->informeMed($data['fec'],'PEDIATRIA');
            $this->load->view('templete/header');
            $this->load->view('informeped',$data);
            $dato['js']="<script src=''></script>";
            //$dato['js']="<script src='".base_url()."assets/js/modfam.js'></script>";
            $this->load->view('templete/footer',$dato);}
        else
        header('Location: '.base_url());
    }

    public function informe_odn(){
        if($this->session->userdata('login')==1){
            if (isset($_POST['fec'])){
                $data['fec']=$_POST['fec'];
            }else{
                $data['fec']=date('Y-m-d');
            }
            $data['inf']=$this->informe_model->informeOdn($data['fec']);
            $this->load->view('templete/header');
            $this->load->view('informeodn',$data);
            $dato['js']="<script src=''></script>";
            //$dato['js']="<script src='".base_url()."assets/js/modfam.js'></script>";
            $this->load->view('templete/footer',$dato);}
        else
        header('Location: '.base_url());
    }

    private function letra_tipo($tipo){
        $mapa=array('ASEGURADO'=>'A','BENEFICIARIO'=>'B','PARTICULAR'=>'P');
        return $mapa[$tipo]??'E';
    }
    private function letra_sexo($genero){
        return $genero==='MASCULINO'?'M':($genero==='FEMENINO'?'F':'');
    }
    public function imp_inf_odn(){
        $fec=$this->input->post('fec1');
        $lug=$this->session->userdata('unidad');
        $esp='ODONTOLOGIA';

        $med=$this->session->userdata('completo');
        $this->load->library('PdfInforme');
        $pdf = new PdfInforme();
        $pdf->valores($fec,$lug,$med,$esp);
        $pdf->AddPage();
        $filas=$this->informe_model->informeOdn($fec);
        $n=0;
        $cols=array(
            array('t'=>'N.º','w'=>6,'a'=>'C','k'=>function($r)use(&$n){return ++$n;}),
            array('t'=>'Grado','w'=>14,'k'=>'grado'),
            array('t'=>'Tipo','w'=>7,'a'=>'C','k'=>function($r){return $this->letra_tipo($r['tipo']);}),
            array('t'=>'CI','w'=>20,'k'=>'ci'),
            array('t'=>'Paterno','w'=>20,'k'=>'apellido_paterno'),
            array('t'=>'Materno','w'=>20,'k'=>'apellido_materno'),
            array('t'=>'Nombres','w'=>34,'k'=>'nombre'),
            array('t'=>'Edad','w'=>12,'k'=>'edad'),
            array('t'=>'Sexo','w'=>7,'a'=>'C','k'=>function($r){return $this->letra_sexo($r['genero']);}),
            array('t'=>'Diente','w'=>20,'k'=>'diente'),
            array('t'=>'CIE-10','w'=>11,'k'=>'codigo'),
            array('t'=>'Tratamiento','w'=>75,'k'=>'resumen_t'),
            array('t'=>'Médico','w'=>40,'k'=>'medico'),
        );
        $pdf->tabla($cols,$filas,array('vacio'=>'No hay atenciones registradas para este día.'));
        $pdf->resumen(array('Pacientes atendidos'=>count($filas)));
        $pdf->firmas(array(array('FIRMA DEL MÉDICO',$med),array('FIRMA DEL DIRECTOR','Dirección departamental')));
        $pdf->Output('I','InformeOdontologia.pdf');
        
    }

    public function imp_med_est(){
        $fec=$this->input->post('fec');
        $esbapol=$this->input->post('esbapol');
        $lug=$this->session->userdata('unidad');
        $date = new DateTime($fec);
        $df=['01'=>'ENERO','02'=>'FEBRERO','03'=>'MARZO',
        '04'=>'ABRIL','05'=>'MAYO','06'=>'JUNIO','07'=>'JULIO','08'=>'AGOSTO','09'=>'SEPTIEMBRE',
        '10'=>'OCTUBRE','11'=>'NOVIEMBRE','12'=>'DICIEMBRE'];
        $mes= $df[$date->format('m')];
        $anio= $date->format('Y');

        $med=$this->session->userdata('completo');
        $this->load->library('PdfInfEst');
        $pdf = new PdfInfEst();
        $pdf->valores($mes,$anio,$esbapol,$med);
        $pdf->AddPage();
        $filas=$this->informe_model->informeEst($fec,$esbapol);
        $n=0;
        $cols=array(
            array('t'=>'N.º','w'=>7,'a'=>'C','k'=>function($r)use(&$n){return ++$n;}),
            array('t'=>'Fecha','w'=>16,'k'=>function($r){return date('Y-m-d',strtotime($r['fecha']));}),
            array('t'=>'Nombres y apellidos','w'=>62,'k'=>function($r){return $r['nombre'].' '.$r['apellido_paterno'].' '.$r['apellido_materno'];}),
            array('t'=>'Edad','w'=>13,'k'=>'edad'),
            array('t'=>'Sexo','w'=>8,'a'=>'C','k'=>function($r){return $this->letra_sexo($r['genero']);}),
            array('t'=>'N/R','w'=>8,'a'=>'C','k'=>function($r){return date('Y-m-d',strtotime($r['fecha']))==date('Y-m-d',strtotime($r['fecreacion']))?'N':'R';}),
            array('t'=>'Diagnóstico','w'=>45,'k'=>'objetivo'),
            array('t'=>'CIE-10','w'=>11,'k'=>'codigo'),
            array('t'=>'Tratamiento','w'=>70,'k'=>'resumen'),
            array('t'=>'Médico','w'=>45,'k'=>'medico'),
        );
        $pdf->tabla($cols,$filas,array('vacio'=>'No hay atenciones registradas en este mes.'));
        $pdf->resumen(array('Atenciones'=>count($filas)));
        $pdf->firmas(array(array('FIRMA DEL MÉDICO',$med),array('FIRMA DEL DIRECTOR','Dirección departamental')));
        $pdf->Output('D','InformeEstudiantes.pdf');
        
    }

    public function imp_inf_med(){
        $fec=$this->input->post('fec1');
        $lug=$this->session->userdata('unidad');
        $esp='MEDICINA GENERAL';

        $med=$this->session->userdata('completo');
        $this->load->library('PdfInforme');
        $pdf = new PdfInforme();
        $pdf->valores($fec,$lug,$med,$esp);
        $pdf->AddPage();
        $filas=$this->informe_model->informeMed($fec,'MEDICINA GENERAL');
        $n=0;
        $cols=array(
            array('t'=>'N.º','w'=>6,'a'=>'C','k'=>function($r)use(&$n){return ++$n;}),
            array('t'=>'Grado','w'=>14,'k'=>'grado'),
            array('t'=>'Tipo','w'=>7,'a'=>'C','k'=>function($r){return $this->letra_tipo($r['tipo']);}),
            array('t'=>'CI','w'=>20,'k'=>'ci'),
            array('t'=>'Paterno','w'=>20,'k'=>'apellido_paterno'),
            array('t'=>'Materno','w'=>20,'k'=>'apellido_materno'),
            array('t'=>'Nombres','w'=>34,'k'=>'nombre'),
            array('t'=>'Edad','w'=>12,'k'=>'edad'),
            array('t'=>'Sexo','w'=>7,'a'=>'C','k'=>function($r){return $this->letra_sexo($r['genero']);}),
            array('t'=>'Lugar de trabajo','w'=>20,'k'=>'unidad'),
            array('t'=>'CIE-10','w'=>11,'k'=>'codigo'),
            array('t'=>'Tratamiento','w'=>75,'k'=>'resumen'),
            array('t'=>'Médico','w'=>40,'k'=>'medico'),
        );
        $pdf->tabla($cols,$filas,array('vacio'=>'No hay atenciones registradas para este día.'));
        $pdf->resumen(array('Pacientes atendidos'=>count($filas)));
        $pdf->firmas(array(array('FIRMA DEL MÉDICO',$med),array('FIRMA DEL DIRECTOR','Dirección departamental')));
        $pdf->Output('I','InformeMedicina.pdf');
        
    }
    
    public function imp_inf_ped(){
        $fec=$this->input->post('fec1');
        $lug=$this->session->userdata('unidad');
        $esp='PEDIATRIA';

        $med=$this->session->userdata('completo');
        $this->load->library('PdfInforme');
        $pdf = new PdfInforme();
        $pdf->valores($fec,$lug,$med,$esp);
        $pdf->AddPage();
        $filas=$this->informe_model->informeMed($fec,'PEDIATRIA');
        $n=0;
        $cols=array(
            array('t'=>'N.º','w'=>6,'a'=>'C','k'=>function($r)use(&$n){return ++$n;}),
            array('t'=>'Grado','w'=>14,'k'=>'grado'),
            array('t'=>'Tipo','w'=>7,'a'=>'C','k'=>function($r){return $this->letra_tipo($r['tipo']);}),
            array('t'=>'CI','w'=>20,'k'=>'ci'),
            array('t'=>'Paterno','w'=>20,'k'=>'apellido_paterno'),
            array('t'=>'Materno','w'=>20,'k'=>'apellido_materno'),
            array('t'=>'Nombres','w'=>34,'k'=>'nombre'),
            array('t'=>'Edad','w'=>12,'k'=>'edad'),
            array('t'=>'Sexo','w'=>7,'a'=>'C','k'=>function($r){return $this->letra_sexo($r['genero']);}),
            array('t'=>'Lugar de trabajo','w'=>20,'k'=>'unidad'),
            array('t'=>'CIE-10','w'=>11,'k'=>'codigo'),
            array('t'=>'Tratamiento','w'=>75,'k'=>'resumen'),
            array('t'=>'Médico','w'=>40,'k'=>'medico'),
        );
        $pdf->tabla($cols,$filas,array('vacio'=>'No hay atenciones registradas para este día.'));
        $pdf->resumen(array('Pacientes atendidos'=>count($filas)));
        $pdf->firmas(array(array('FIRMA DEL MÉDICO',$med),array('FIRMA DEL DIRECTOR','Dirección departamental')));
        $pdf->Output('I','InformePediatria.pdf');
        
    }

    public function imp_inf_psi(){
        $fec=$this->input->post('fec1');
        $lug=$this->session->userdata('unidad');
        $date = new DateTime($fec);
        $df=['01'=>'ENERO','02'=>'FEBRERO','03'=>'MARZO',
        '04'=>'ABRIL','05'=>'MAYO','06'=>'JUNIO','07'=>'JULIO','08'=>'AGOSTO','09'=>'SEPTIEMBRE',
        '10'=>'OCTUBRE','11'=>'NOVIEMBRE','12'=>'DICIEMBRE'];
        $mes= $df[$date->format('m')];
        $anio= $date->format('Y');

        $med=$this->session->userdata('completo');
        $this->load->library('PdfPsi');
        $pdf = new PdfPsi();
        $pdf->valores($mes,$anio,$lug,$med);
        $pdf->AddPage();
        $filas=$this->informe_model->informePsi($fec);
        $n=0;$cuenta=array('F'=>0,'M'=>0,'O'=>0,'A'=>0,'B'=>0,'P'=>0,'E'=>0);
        foreach ($filas as $r) {
            $sx=$this->letra_sexo($r['genero']);$cuenta[$sx===''?'O':$sx]++;
            $cuenta[$this->letra_tipo($r['tipo'])]++;
        }
        $cols=array(
            array('t'=>'N.º','w'=>6,'a'=>'C','k'=>function($r)use(&$n){return ++$n;}),
            array('t'=>'Fecha','w'=>16,'k'=>'fecha'),
            array('t'=>'Grado','w'=>14,'k'=>'grado'),
            array('t'=>'Nombres','w'=>34,'k'=>'nombre'),
            array('t'=>'Paterno','w'=>20,'k'=>'apellido_paterno'),
            array('t'=>'Materno','w'=>20,'k'=>'apellido_materno'),
            array('t'=>'Edad','w'=>12,'k'=>'edad'),
            array('t'=>'CIE-10','w'=>11,'k'=>'codigo'),
            array('t'=>'Sexo','w'=>7,'a'=>'C','k'=>function($r){return $this->letra_sexo($r['genero']);}),
            array('t'=>'Tipo','w'=>7,'a'=>'C','k'=>function($r){return $this->letra_tipo($r['tipo']);}),
            array('t'=>'Actividad','w'=>38,'k'=>'actividad'),
            array('t'=>'Nivel de intervención','w'=>38,'k'=>'nivel_int'),
            array('t'=>'Psicólogo','w'=>40,'k'=>'medico'),
        );
        $pdf->tabla($cols,$filas,array('vacio'=>'No hay atenciones registradas en este mes.'));
        $pdf->resumen(array('Femenino'=>$cuenta['F'],'Masculino'=>$cuenta['M'],'Otro'=>$cuenta['O'],'Asegurados'=>$cuenta['A'],'Beneficiarios'=>$cuenta['B'],'Particulares'=>$cuenta['P'],'Estudiantes'=>$cuenta['E'],'Total'=>count($filas)));
        $pdf->firmas(array(array('FIRMA DEL PSICÓLOGO/A',$med),array('FIRMA DEL DIRECTOR','Dirección departamental')));
        $pdf->Output('I','InformePsicologia.pdf');
        
    }

}