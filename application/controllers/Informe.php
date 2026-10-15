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
    public function imp_inf_odn(){
        $fec=$this->input->post('fec1');
        $lug=$this->session->userdata('unidad');
        $esp='ODONTOLOGIA';

        $med=$this->session->userdata('completo');
        $this->load->library('PdfInforme');
        $pdf = new PdfInforme();
        $pdf->valores($fec,$lug,$med,$esp);
        $pdf->AddPage('L','Legal',0);
        $pdf->SetLeftMargin(20);
        $pdf->SetRightMargin(20);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(8,7,'Nro',1);
        $pdf->Cell(15,7,'Grado',1);
        $pdf->Cell(8,7,'Tipo',1);
        $pdf->Cell(15,7,'CI',1);
        $pdf->Cell(20,7,'Paterno',1);
        $pdf->Cell(20,7,'Materno',1);
        $pdf->Cell(45,7,'Nombres',1);
        $pdf->Cell(15,7,'Edad',1);
        $pdf->Cell(8,7,'Sexo',1);
        $pdf->Cell(20,7,'Diente',1);
        $pdf->Cell(10,7,'CIE10',1);
        $pdf->Cell(80,7,'Tratamiento',1);
        $pdf->Cell(60,7,'Medico',1);
        $i=0;
        $pdf->Ln();
        $pdf->SetFont('Arial','',6);
        $filas=$this->informe_model->informeOdn($fec);
        foreach ($filas as $row) {
            $i++;
            $pdf->Cell(8,5,$i,1);
            $pdf->Cell(15,5,$row['grado'],1);
            if($row['tipo']=='ASEGURADO')
                $tipo='A';
            elseif($row['tipo']=='BENEFICIARIO')
                $tipo='B';
            elseif ($row['tipo']=='PARTICULAR') 
                $tipo='P';
            else $tipo='E';
            $pdf->Cell(8,5,$tipo,1);
            $pdf->Cell(15,5,$row['ci'],1);
            $pdf->Cell(20,5,$row['apellido_paterno'],1);
            $pdf->Cell(20,5,$row['apellido_materno'],1);
            $pdf->Cell(45,5,$row['nombre'],1);
            $pdf->Cell(15,5,$row['edad'],1);
            if($row['genero']=='MASCULINO')
                $gen='M';
            elseif($row['genero']=='FEMENINO')   
                $gen='F';
            else $gen=''; 
            $pdf->Cell(8,5,$gen,1);
            $pdf->Cell(20,5,$row['diente'],1);
            $pdf->Cell(10,5,$row['codigo'],1);
            $pdf->Cell(80,5,$row['resumen_t'],1);
            $pdf->Cell(60,5,$row['medico'],1);   
            $pdf->Ln();
        }           
        $pdf->Output('I','InformeOdn.pdf');
        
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
        $pdf->AddPage('L','Legal',0);
        $pdf->SetLeftMargin(20);
        $pdf->SetRightMargin(20);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(8,7,'No',1);
        $pdf->Cell(15,7,'FECHA',1);
        $pdf->Cell(70,7,'NOMBRES Y APELLIDOS',1);
        $pdf->Cell(15,7,'EDAD',1);
        $pdf->Cell(10,7,'SEXO',1);
        $pdf->Cell(10,7,'N/R',1);
        $pdf->Cell(50,7,'DIAGNOSTICO',1);
        $pdf->Cell(10,7,'CIE10',1);
        $pdf->Cell(80,7,'TRATAMIENTO',1);
        $pdf->Cell(60,7,'MEDICO',1);
        $i=0;
        $pdf->Ln();
        $pdf->SetFont('Arial','',6);
        $filas=$this->informe_model->informeEst($fec,$esbapol);
        foreach ($filas as $row) {
            $i++;
            $pdf->Cell(8,5,$i,1);
            $pdf->Cell(15,5,date('Y-m-d',strtotime($row['fecha'])),1);
            $pdf->Cell(70,5,$row['nombre'].' '.$row['apellido_paterno'].' '.$row['apellido_materno'],1);
            $pdf->Cell(15,5,$row['edad'],1);
            if($row['genero']=='MASCULINO')
                $gen='M';
            elseif($row['genero']=='FEMENINO')   
                $gen='F';
            else $gen=''; 
            $pdf->Cell(10,5,$gen,1);
            $fec1= date('Y-m-d',strtotime($row['fecha']));
            $fec2= date('Y-m-d',strtotime($row['fecreacion']));
            if($fec1==$fec2)
                $nr='N';
            else $nr='R';
            $pdf->Cell(10,5,$nr,1);
            $pdf->Cell(50,5,$row['objetivo'],1);
            $pdf->Cell(10,5,$row['codigo'],1);
            $pdf->Cell(80,5,$row['resumen'],1);
            $pdf->Cell(60,5,$row['medico'],1);   
            $pdf->Ln();
        }           
        $pdf->Output('D','pdfEst.pdf');
        
    }

    public function imp_inf_med(){
        $fec=$this->input->post('fec1');
        $lug=$this->session->userdata('unidad');
        $esp='MEDICINA GENERAL';

        $med=$this->session->userdata('completo');
        $this->load->library('PdfInforme');
        $pdf = new PdfInforme();
        $pdf->valores($fec,$lug,$med,$esp);
        $pdf->AddPage('L','Legal',0);
        $pdf->SetLeftMargin(20);
        $pdf->SetRightMargin(20);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(8,7,'Nro',1);
        $pdf->Cell(15,7,'Grado',1);
        $pdf->Cell(8,7,'Tipo',1);
        $pdf->Cell(15,7,'CI',1);
        $pdf->Cell(20,7,'Paterno',1);
        $pdf->Cell(20,7,'Materno',1);
        $pdf->Cell(45,7,'Nombres',1);
        $pdf->Cell(15,7,'Edad',1);
        $pdf->Cell(8,7,'Sexo',1);
        $pdf->Cell(20,7,'Lugar Trab',1);
        $pdf->Cell(10,7,'CIE10',1);
        $pdf->Cell(80,7,'Tratamiento',1);
        $pdf->Cell(60,7,'Medico',1);
        $i=0;
        $pdf->Ln();
        $pdf->SetFont('Arial','',6);
        $filas=$this->informe_model->informeMed($fec,'MEDICINA GENERAL');
        foreach ($filas as $row) {
            $i++;
            $pdf->Cell(8,5,$i,1);
            $pdf->Cell(15,5,$row['grado'],1);
            if($row['tipo']=='ASEGURADO')
                $tipo='A';
            elseif($row['tipo']=='BENEFICIARIO')
                $tipo='B';
            elseif ($row['tipo']=='PARTICULAR') 
                $tipo='P';
            else $tipo='E';
            $pdf->Cell(8,5,$tipo,1);
            $pdf->Cell(15,5,$row['ci'],1);
            $pdf->Cell(20,5,$row['apellido_paterno'],1);
            $pdf->Cell(20,5,$row['apellido_materno'],1);
            $pdf->Cell(45,5,$row['nombre'],1);
            $pdf->Cell(15,5,$row['edad'],1);
            if($row['genero']=='MASCULINO')
                $gen='M';
            elseif($row['genero']=='FEMENINO')   
                $gen='F';
            else $gen=''; 
            $pdf->Cell(8,5,$gen,1);
            $pdf->Cell(20,5,$row['unidad'],1);
            $pdf->Cell(10,5,$row['codigo'],1);
            $pdf->Cell(80,5,$row['resumen'],1);
            $pdf->Cell(60,5,$row['medico'],1);   
            $pdf->Ln();
        }           
        $pdf->Output('I','InformeMed.pdf');
        
    }
    
    public function imp_inf_ped(){
        $fec=$this->input->post('fec1');
        $lug=$this->session->userdata('unidad');
        $esp='PEDIATRIA';

        $med=$this->session->userdata('completo');
        $this->load->library('PdfInforme');
        $pdf = new PdfInforme();
        $pdf->valores($fec,$lug,$med,$esp);
        $pdf->AddPage('L','Legal',0);
        $pdf->SetLeftMargin(20);
        $pdf->SetRightMargin(20);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(8,7,'Nro',1);
        $pdf->Cell(15,7,'Grado',1);
        $pdf->Cell(8,7,'Tipo',1);
        $pdf->Cell(15,7,'CI',1);
        $pdf->Cell(20,7,'Paterno',1);
        $pdf->Cell(20,7,'Materno',1);
        $pdf->Cell(45,7,'Nombres',1);
        $pdf->Cell(15,7,'Edad',1);
        $pdf->Cell(8,7,'Sexo',1);
        $pdf->Cell(20,7,'Lugar Trab',1);
        $pdf->Cell(10,7,'CIE10',1);
        $pdf->Cell(80,7,'Tratamiento',1);
        $pdf->Cell(60,7,'Medico',1);
        $i=0;
        $pdf->Ln();
        $pdf->SetFont('Arial','',6);
        $filas=$this->informe_model->informeMed($fec,'PEDIATRIA');
        foreach ($filas as $row) {
            $i++;
            $pdf->Cell(8,5,$i,1);
            $pdf->Cell(15,5,$row['grado'],1);
            if($row['tipo']=='ASEGURADO')
                $tipo='A';
            elseif($row['tipo']=='BENEFICIARIO')
                $tipo='B';
            elseif ($row['tipo']=='PARTICULAR') 
                $tipo='P';
            else $tipo='E';
            $pdf->Cell(8,5,$tipo,1);
            $pdf->Cell(15,5,$row['ci'],1);
            $pdf->Cell(20,5,$row['apellido_paterno'],1);
            $pdf->Cell(20,5,$row['apellido_materno'],1);
            $pdf->Cell(45,5,$row['nombre'],1);
            $pdf->Cell(15,5,$row['edad'],1);
            if($row['genero']=='MASCULINO')
                $gen='M';
            elseif($row['genero']=='FEMENINO')   
                $gen='F';
            else $gen=''; 
            $pdf->Cell(8,5,$gen,1);
            $pdf->Cell(20,5,$row['unidad'],1);
            $pdf->Cell(10,5,$row['codigo'],1);
            $pdf->Cell(80,5,$row['resumen'],1);
            $pdf->Cell(60,5,$row['medico'],1);   
            $pdf->Ln();
        }           
        $pdf->Output('I','InformeMed.pdf');
        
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
        $pdf->AddPage('L','Legal',0);
        $pdf->SetLeftMargin(20);
        $pdf->SetRightMargin(20);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(8,7,'No',1);
        $pdf->Cell(15,7,'FECHA',1);
        $pdf->Cell(15,7,'GRADO',1);
        $pdf->Cell(45,7,'NOMBRES',1);
        $pdf->Cell(20,7,'PATERNO',1);
        $pdf->Cell(20,7,'MATERNO',1);
        $pdf->Cell(15,7,'EDAD',1);
        $pdf->Cell(10,7,'CIE10',1);
        $pdf->Cell(10,7,'SEXO',1);
        $pdf->Cell(15,7,'TIPO PAC',1);
        $pdf->Cell(40,7,'ACTIVIDAD',1);
        $pdf->Cell(40,7,'NIVEL DE INT.',1);
        $pdf->Cell(60,7,'MEDICO',1);
        $i=0;
        $pdf->Ln();
        $pdf->SetFont('Arial','',6);
        $filas=$this->informe_model->informePsi($fec);
        $fem=0;$mas=0;$otro=0;$aseg=0;$ben=0;$part=0;$est=0;
        foreach ($filas as $row) {
         //   $i++;
         $i++;
         $pdf->Cell(8,5,$i,1);
         $pdf->Cell(15,5,$row['fecha'],1);
         $pdf->Cell(15,5,$row['grado'],1);
         $pdf->Cell(45,5,$row['nombre'],1);
         $pdf->Cell(20,5,$row['apellido_paterno'],1);
         $pdf->Cell(20,5,$row['apellido_materno'],1);
         $pdf->Cell(15,5,$row['edad'],1);
         $pdf->Cell(10,5,$row['codigo'],1);

         if($row['genero']=='MASCULINO')
             {$gen='M';$mas++;}
         elseif($row['genero']=='FEMENINO')   
             {$gen='F';$fem++;}
         else {$gen=''; $otro++;}
         $pdf->Cell(10,5,$gen,1);
         if($row['tipo']=='ASEGURADO')
             {$tipo='A';$aseg++;}
         elseif($row['tipo']=='BENEFICIARIO')
             {$tipo='B'; $ben++;}
         elseif ($row['tipo']=='PARTICULAR') 
             {$tipo='P'; $part++;}
         else {$tipo='E'; $est++;}
         $pdf->Cell(15,5,$tipo,1);

         $pdf->Cell(40,5,$row['actividad'],1);
         $pdf->Cell(40,5,$row['nivel_int'],1);
         $pdf->Cell(60,5,$row['medico'],1);   
         $pdf->Ln();
        }  
        $pdf->Ln();
                 
        $pdf->SetFont('Arial','B',6);
        $pdf->Cell(20,5,'Total Fem:',1);   
        $pdf->SetFont('Arial','',6);
        $pdf->Cell(10,5,$fem,1);   
        $pdf->SetFont('Arial','B',6);
         $pdf->Cell(20,5,'Total Mas:',1);   
         $pdf->SetFont('Arial','',6);
         $pdf->Cell(10,5,$mas,1);   
         $pdf->SetFont('Arial','B',6);
         $pdf->Cell(20,5,'Total Otro:',1);   
         $pdf->SetFont('Arial','',6);
         $pdf->Cell(10,5,$otro,1);   
        $pdf->Ln();
        $pdf->SetFont('Arial','B',6);
         $pdf->Cell(20,5,'Total Aseg:',1);   
         $pdf->SetFont('Arial','',6);
         $pdf->Cell(10,5,$aseg,1);   
        $pdf->SetFont('Arial','B',6);
        $pdf->Cell(20,5,'Total Benef:',1); 
        $pdf->SetFont('Arial','',6);
        $pdf->Cell(10,5,$ben,1);   
 
        $pdf->SetFont('Arial','B',6);
        $pdf->Cell(20,5,'Total Part:',1);   
        $pdf->SetFont('Arial','',6);
        $pdf->Cell(10,5,$part,1);   

        $pdf->Output('I','InformePsi.pdf');
        
    }

}