<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Impresion extends MY_Controller {
	function __construct()
	{
		parent::__construct();
        $this->load->model('paciente_model');
        $this->load->model('responsable_model');
        $this->load->model('antecedente_model');
        $this->load->model('fisico_model');
        $this->load->model('bucal_model');
        $this->load->model('familiar_model');
        $this->load->model('hpsicologia_model');
        $this->load->model('consultam_model');
        $this->load->model('consultao_model');
        $this->load->model('odontograma_model');

    }

    public function index(){
        if($this->session->userdata('login')==1){

            //$fisico['fisico']=$this->fisico_model->dato_fisico();
            $this->load->view('templete/menu');
            $this->load->view('impresion');
            $dato['js']="<script src=''></script>";
            //$dato['js']="<script src='".base_url()."assets/js/modfam.js'></script>";
            $this->load->view('templete/footer',$dato);}
        else
        header('Location: '.base_url());
    }



    public function prueba()
    {
        //Se agrega la clase desde thirdparty para usar FPDF
        //$this->load->add_package_path(APPPATH.'third_party/fpdf/fpdf.php');

        $this->load->library('Pdf');
        $pdf = new PDF();
        $pdf->AddPage('P','Letter',0);
        $pdf->SetLeftMargin(20);
        $pdf->SetRightMargin(20);

        $this->datos($pdf);

        if($this->input->post('antecedente'))
            $this->antece($pdf);

        if($this->input->post('familiar'))

            $this->familiares($pdf);
        if($this->input->post('fisico'))
            $this->fisico($pdf);
        if($this->input->post('bucal'))
            $this->bucal($pdf);
       // if($this->input->post('odontograma'))
         //   $this->odonto($pdf);

        $pdf->Output('D','Historial.pdf');
   }

private function antece($pdf){

    $pdf->SetFont('Arial','B',15);
    $ante=$this->antecedente_model->dato_antecedente();
    $pdf->Cell(0,5,'ANTECEDENTES PERSONALES',0,0,'C');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'ALERGIAS: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$ante['alergia'],0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'ASMA: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$ante['asma'],0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'DIABETES: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$ante['diabete'],0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'TUBERCULOSIS: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$ante['tuberc'],0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'HIPERTENCION: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$ante['hiperten'],0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'HEPATITIS: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$ante['hepatitis'],0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'ENF. GASTRICA: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$ante['enf_gastrica'],0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'CHAGAS: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$ante['chagas'],0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'ENF. RENAL: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$ante['enf_renal'],0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'HEMORRAGIAS: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$ante['hemorragia'],0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'EPILEPSIA: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$ante['epilepsia'],0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'CARDIOPATIAS: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$ante['cardiopatia'],0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'CANCER: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$ante['cancer'],0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'I.T.S.: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$ante['its'],0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'VIH: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$ante['vih'],0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'TRANS. PSICOLOGICO: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$ante['transt_psi'],0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'I.T.U.: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$ante['itu'],0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'OTROS: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$ante['otro'],0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'NO PATOLOGICOS: ',0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','',12);
    $pdf->MultiCell(0,5,$ante['no_pat']);
    $pdf->Ln();
    $pdf->Ln();

    $pdf->SetFont('Arial','B',15);
    $pdf->Cell(0,5,'ANTECEDENTES FAMILIARES',0,0,'C');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'PATOLOGICOS: ',0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','',12);
    $pdf->MultiCell(0,5,$ante['fam_pat']);
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'NO PATOLOGICOS: ',0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','',12);
    $pdf->MultiCell(0,5,$ante['fam_no_pat']);
    $pdf->Ln();
    $pdf->Ln();
    return $pdf;
}

private function fisico($pdf){
    $pdf->AddPage('P','Letter',0);
    $pdf->SetLeftMargin(20);
    $pdf->SetRightMargin(20);
    $pdf->SetFont('Arial','B',15);
        $fis=$this->fisico_model->dato_fisico();
        $pdf->Cell(0,5,'EXAMEN FISICO',0,0,'C');
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'ESTADO GENERAL: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$fis['general']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'PIEL Y ANEXOS: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$fis['piel_anexo']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'CABEZA Y CUELLO: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$fis['cabeza_cuello']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'TORAX: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$fis['torax']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'PULMONES: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$fis['pulmon']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'CARDIACO: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$fis['cardio']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'ABDOMEN: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$fis['abdomen']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'GENITOURINARIO: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$fis['genitour']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'EXTREMIDADES: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$fis['extremidad']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'ESTADO DE CONCIENCIA: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$fis['conciencia']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'OTROS(ESPECIFICAR): ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$fis['otro']);
        $pdf->Ln();
        $pdf->Ln();
    return $pdf;
}

private function bucal($pdf){
    $pdf->AddPage('P','Letter',0);
    $pdf->SetLeftMargin(20);
    $pdf->SetRightMargin(20);
    $pdf->SetFont('Arial','B',15);
        $pdf->Cell(0,5,'EXAMEN BUCAL',0,0,'C');
        $buc=$this->bucal_model->dato_bucal();
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'HIGIENE ORAL: ',0,0,'L');
        $pdf->SetFont('Arial','',12);
        $pdf->Cell(30,5,$buc['higuiene'],0,0,'L');
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'PROTESIS: ',0,0,'L');
        $pdf->SetFont('Arial','',12);
        $pdf->Cell(30,5,$buc['protesis'],0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'ESTADO DE PROTESIS: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$buc['estado_prot']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'PATOLOGIA DE PROTESIS: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$buc['pat_protesis']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',15);
        $pdf->Cell(0,5,'DESCRIPCION DE SIGNOS Y SINTOMAS DENTALES',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'DENTARIOS: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$buc['dentario']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'MUCOSA BUCAL: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$buc['mucosa']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'GLANDULAS SALIVALES: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$buc['glandula']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'LENGUA: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$buc['lengua']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'OCLUSION: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$buc['oclusion']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'LABIOS: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$buc['labio']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'ATM: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$buc['atm']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'OTROS: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$buc['otro']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'OBERVACIONES: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$buc['observacion']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'PRESENCIA DE TARTARO: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$buc['tartaro']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'MOVILIDAD DENTARIA: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$buc['movilidad']);
        $pdf->Ln();
        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(50,5,'BOLSAS PERIODONTALES: ',0,0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',12);
        $pdf->MultiCell(0,5,$buc['periodontal']);
        $pdf->Ln();
        $pdf->Ln();
    return $pdf;
}

   public function hojapsi($id){
       if (!ctype_digit((string)$id)||(int)$id<1||(int)$id>2147483647) { show_404(); }
       $psi=$this->db->where('id_psicologia',(int)$id)->where('fk_id_historial',(int)$this->session->userdata('historial')[0])->get('medic.historial_psi')->row_array();
       if (!$psi) { show_404(); }
       $this->load->library('Pdf');
       $pdf = new PDF();
       $pdf->AddPage('P','Letter',0);
       $pdf->SetLeftMargin(20);
       $pdf->SetRightMargin(20);
       $this->datos($pdf);
       $pdf->Ln();
       $this->familiares($pdf);
       $pdf->AddPage('P','Letter',0);
       $pdf->SetLeftMargin(20);
       $pdf->SetRightMargin(20);
       $pdf->SetFont('Arial','B',15);
       $pdf->Cell(0,10,'HOJA PSICOLOGIA',0,0,'C');
       $pdf->Ln();
       $pdf->Ln();
       $pdf->SetFont('Arial','B',10);
       $pdf->Cell(50,5,'FECHA CREACION: ',0,0,'L');
       $pdf->SetFont('Arial','',10);
       $pdf->Cell(0,5,$psi['fecha']);
       $pdf->Ln();

       $pdf->SetFont('Arial','B',10);
       $pdf->Cell(0,5,'RESUMEN CLINICO PSICOLOGICO: ',0,0,'L');
       $pdf->Ln();
       $pdf->SetFont('Arial','',10);
       $pdf->MultiCell(0,5,$psi['resumen']);
       $pdf->Ln();
       $pdf->SetFont('Arial','B',10);
       $pdf->Cell(0,5,'ASPECTOS VALORADOS: ',0,0,'L');
       $pdf->Ln();
       $pdf->SetFont('Arial','',10);
       $pdf->MultiCell(0,5,$psi['valorado']);
       $pdf->Ln();

       $pdf->SetFont('Arial','B',10);
       $pdf->Cell(0,5,' - Coeficiente Intelectual : ',0,0,'L');
       $pdf->Ln();
       $pdf->SetFont('Arial','',10);
       $pdf->MultiCell(0,5,$psi['iq']);
       $pdf->Ln();
       $pdf->SetFont('Arial','B',10);
       $pdf->Cell(0,5,' - Depresion : ',0,0,'L');
       $pdf->Ln();
       $pdf->SetFont('Arial','',10);
       $pdf->MultiCell(0,5,$psi['depresion']);
       $pdf->Ln();
       $pdf->SetFont('Arial','B',10);
       $pdf->Cell(0,5,' - Ansiedad : ',0,0,'L');
       $pdf->Ln();
       $pdf->SetFont('Arial','',10);
       $pdf->MultiCell(0,5,$psi['ansiedad']);
       $pdf->Ln();
       $pdf->SetFont('Arial','B',10);
       $pdf->Cell(0,5,' - Personalidad : ',0,0,'L');
       $pdf->Ln();
       $pdf->SetFont('Arial','',10);
       $pdf->MultiCell(0,5,$psi['personalidad']);
       $pdf->Ln();
       $pdf->SetFont('Arial','B',10);
       $pdf->Cell(0,5,' - Habilidades Sociales : ',0,0,'L');
       $pdf->Ln();
       $pdf->SetFont('Arial','',10);
       $pdf->MultiCell(0,5,$psi['habilidad_soc']);
       $pdf->Ln();

       $pdf->SetFont('Arial','B',10);
       $pdf->Cell(0,5,'CONDUCTA : ',0,0,'L');
       $pdf->Ln();
       $pdf->SetFont('Arial','',10);
       $pdf->MultiCell(0,5,$psi['conducta']);
       $pdf->Ln();
       $pdf->SetFont('Arial','B',10);
       $pdf->Cell(0,5,'DIAGNOSTICO PRELIMINAR : ',0,0,'L');
       $pdf->Ln();
       $pdf->SetFont('Arial','',10);
       $pdf->MultiCell(0,5,$psi['preliminar']);
       $pdf->Ln();
       $pdf->SetFont('Arial','B',10);
       $pdf->Cell(0,5,'RECOMENDACIONES : ',0,0,'L');
       $pdf->Ln();
       $pdf->SetFont('Arial','',10);
       $pdf->MultiCell(0,5,$psi['recomendacion']);
       $pdf->Ln();
       $pdf->Ln();
       $pdf->SetFont('Arial','B',10);
       $pdf->Cell(0,5,$this->session->userdata('completo'),0,0,'C');
       $pdf->Ln();
       $pdf->Cell(0,5,'FIRMA Y SELLO',0,0,'C');
       $pdf->Ln();
       $pdf->Output('I','HojaPsi.pdf');

   }
   private function familiares($pdf){
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(0,5,'GRUPO FAMILIAR',0,0,'C');
    $fam=$this->familiar_model->dato_familiar();
    $pdf->Ln();
    $pdf->SetFont('Arial','B',8);
    $pdf->Cell(45,7,'NOMBRE-APELLIDO',1);
    $pdf->Cell(20,7,'PARENTESCO',1);
    $pdf->Cell(10,7,'EDAD',1);

    $pdf->Cell(30,7,'OCUPACION',1);
    $pdf->Cell(25,7,'TELEFONO',1);
    $pdf->Cell(45,7,'DIRECCION',1);
    $pdf->Ln();
    $pdf->SetFont('Arial','',8);
    foreach ($fam as $row) {
        $pdf->Cell(45,7,$row['nombre'].' '.$row['apellido_paterno'].' '.$row['apellido_materno'],'LTRB',0,'L');
        $pdf->Cell(20,7,$row['parentesco'],'TRB',0,'L');
        $pdf->Cell(10,7,$row['edad'],'TRB',0,'L');

        $pdf->Cell(30,7,$row['ocupacion'],'TRB',0,'L');
        $pdf->Cell(25,7,$row['telefono'],'TRB',0,'L');
        $pdf->Cell(45,7,$row['direccion'],'TRB',0,'L');
        $pdf->Ln();
    }
       return $pdf;
   }

   private function datos($pdf)
   {
    $pdf->SetFont('Arial','B',15);
    $pdf->Cell(0,10,'HISTORIA CLINICA',0,0,'C');
    $pdf->Ln();
    $pdf->Ln();
    $pac=$this->paciente_model->infoPac();
        // Se crean números para generar algunas páginas en el documento
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(10,5,'N.H.C. :  ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(50,5,$pac['codigo'],0,0,'C');
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(30,5,'TIPO PACIENTE: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(50,5,$pac['tipo'],0,0,'C');

    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(20,5,'FECHA: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(30,5,$pac['fecha'],0,0,'L');
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(20,5,'Lugar: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(20,5,$pac['lugar'],0,0,'L');
    $pdf->Ln();
    $pdf->Ln();
    $pdf->SetFont('Arial','B',15);
    $pdf->Cell(50,5,'DATOS PERSONALES',0,0,'L');
    $pdf->Ln();
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'(GRADO) NOMBRE Y APELLIDO DEL PACIENTE: ',0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$pac['grado'].' '.$pac['nombre'].' '.$pac['apellido_paterno'].' '.$pac['apellido_materno'],0,0,'C');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(20,5,'EDAD: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(50,5,$pac['edad'],0,0,'L');
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(20,5,'SEXO: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    if($pac['genero']=='MASCULINO') $sexo='M';
    elseif($pac['genero']=='FEMENINO') $sexo='F';
    else $sexo='';
    $pdf->Cell(10,5,$sexo,0,0,'L');
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(35,5,'ESTADO CIVIL: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(50,5,$pac['estado_civil'],0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(50,5,'FECHA NACIMIENTO: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(30,5,$pac['fecha_nacimiento'],0,0,'C');
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(10,5,'CI: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(20,5,$pac['ci'],0,0,'C');
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(30,5,'PROFESION: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(50,5,$pac['profesion'],0,0,'C');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(30,5,'TELEFONO: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(30,5,$pac['telefono'],0,0,'C');
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(30,5,'CELULAR: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(30,5,$pac['celular'],0,0,'C');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(15,5,'DIRECCION: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,5,$pac['direccion'],0,0,'C');
    $pdf->Ln();
    $pdf->Ln();


    $pdf->SetFont('Arial','B',15);
    $resp=$this->responsable_model->datoR();
    $pdf->Cell(0,5,'RESPONSABLE',0,0,'L');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(20,5,'NOMBRE COMPLETO: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(150,5,$resp['nombre_completo'],0,0,'C');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(30,5,'TELEFONO: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(30,5,$resp['telefono'],0,0,'C');
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(30,5,'CELULAR: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(30,5,$resp['celular'],0,0,'C');
    $pdf->Ln();
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(15,5,'DIRECCION: ',0,0,'L');
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(150,5,$resp['domicilio'],0,0,'C');
    $pdf->Ln();
    $pdf->Ln();
        return $pdf;
   }

   public function consulta_medica(){
    $fec=$_POST['fecini'];
    $this->load->library('Pdf');
    $pdf = new PDF();
    $pdf->AddPage('P','Letter',0);
    $pdf->SetLeftMargin(20);
    $pdf->SetRightMargin(20);
    $pdf->SetFont('Arial','B',15);
    $pdf->Cell(0,10,'SEGUIMIENTO MEDICO',0,0,'C');
    $pdf->Ln();
    if(!isset($fec) || $fec=='')
        $fec=date('Y-m-d');
    $cons=$this->consultam_model->imp_med($fec);
    foreach ($cons as $row) {
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(15,4,'FECHA: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(25,4,$row['fecha'],'LTR',0,'C');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(15,4,'TALLA: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(10,4,$row['talla'],'LTR',0,'C');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(12,4,'PESO: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(10,4,$row['peso'],'LTR',0,'C');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(12,4,'TEMP.: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(10,4,$row['temperatura'],'LTR',0,'C');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(10,4,'FC: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(10,4,$row['fc'],'LTR',0,'C');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(10,4,'PA: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(15,4,$row['pa'],'LTR',0,'C');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(10,4,'FR: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(10,4,$row['fr'],'LTRB',0,'C');
        $pdf->Ln();

        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(0,4,'MOTIVO: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Ln();
        $pdf->MultiCell(0,4,$row['subjetivo'],'LR');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(0,4,'DESCRIPCION: ','LTR',0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',8);
        $pdf->MultiCell(0,4,$row['objetivo'],'LR');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(0,4,'DIAGNOSTICO: ','LTR',0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(35,4,'Codigo CIE10: '.$row['codigo'],'LR');
        $pdf->Cell(0,4,'Descripcion: '.poli_pdf_latin1($row['descripcion']),'LR');
        $pdf->Ln();
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(0,4,'TRATAMIENTO: ','LTR',0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',8);
        $pdf->MultiCell(0,4,$row['tratamiento'],'LR');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(0,4,'RESUMEN: ','LTR',0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',8);
        $pdf->MultiCell(0,4,$row['resumen'],'LRB');
        $pdf->SetFont('Arial','B',6);
        $pdf->Cell(80,8,'Lugar: '.$row['lugar'],'LRB',0,'L');
        $pdf->SetFont('Arial','',6);
        $pdf->Cell(0,8,$row['medico'],'LBR',2,'R');
        $pdf->Ln();
        $pdf->Ln();
        }
    $pdf->Output('D','ConsultaMed.pdf');
   }

   public function consulta_Pediat(){
    $fec=$_POST['fecini'];
    $this->load->library('Pdf');
    $pdf = new PDF();
    $pdf->AddPage('P','Letter',0);
    $pdf->SetLeftMargin(20);
    $pdf->SetRightMargin(20);
    $pdf->SetFont('Arial','B',15);
    $pdf->Cell(0,10,'SEGUIMIENTO MEDICO PEDIATRIA',0,0,'C');
    $pdf->Ln();
    if(!isset($fec) || $fec=='')
        $fec=date('Y-m-d');
    $cons=$this->consultam_model->imp_ped($fec);
    foreach ($cons as $row) {
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(15,4,'FECHA: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(25,4,$row['fecha'],'LTR',0,'C');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(15,4,'TALLA: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(10,4,$row['talla'],'LTR',0,'C');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(12,4,'PESO: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(10,4,$row['peso'],'LTR',0,'C');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(12,4,'TEMP.: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(10,4,$row['temperatura'],'LTR',0,'C');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(10,4,'FC: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(10,4,$row['fc'],'LTR',0,'C');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(10,4,'PA: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(15,4,$row['pa'],'LTR',0,'C');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(10,4,'FR: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(10,4,$row['fr'],'LTRB',0,'C');
        $pdf->Ln();

        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(0,4,'MOTIVO: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Ln();
        $pdf->MultiCell(0,4,$row['subjetivo'],'LR');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(0,4,'DESCRIPCION: ','LTR',0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',8);
        $pdf->MultiCell(0,4,$row['objetivo'],'LR');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(0,4,'DIAGNOSTICO: ','LTR',0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(35,4,'Codigo CIE10: '.$row['codigo'],'LR');
        $pdf->Cell(0,4,'Descripcion: '.poli_pdf_latin1($row['descripcion']),'LR');
        $pdf->Ln();
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(0,4,'TRATAMIENTO: ','LTR',0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',8);
        $pdf->MultiCell(0,4,$row['tratamiento'],'LR');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(0,4,'RESUMEN: ','LTR',0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',8);
        $pdf->MultiCell(0,4,$row['resumen'],'LRB');
        $pdf->SetFont('Arial','B',6);
        $pdf->Cell(80,8,'Lugar: '.$row['lugar'],'LRB',0,'L');
        $pdf->SetFont('Arial','',6);
        $pdf->Cell(0,8,$row['medico'],'LBR',2,'R');
        $pdf->Ln();
        $pdf->Ln();
        }
    $pdf->Output('D','ConsultaPed.pdf');
   }


private function odonto($pdf){
    //$odonto['odonto']=$this->odontograma_model->datos_od();
        $im=imagecreatefromjpeg($pag);
        header('Content-type:image/png');
        $pag=base_url().'Ondontograma/imagen';


        $pdf->Ln();
        $pdf->SetFont('Arial','B',15);
        $pdf->Cell(0,10,'ODONTOGRAMA',0,0,'C');
        $pdf->Ln();
        $path = "http://s.wordpress.com/mshots/v1/";
        $this->Image($path.urlencode($pag)."?w=200",60,30,90,0,'PNG');
        $pdf->Ln();
        return $pdf;
}
   public function consulta_odonto(){
    $fec=$_POST['fecini'];
    $this->load->library('Pdf');
    $pdf = new PDF();
    $pdf->AddPage('P','Letter',0);
    $pdf->SetLeftMargin(20);
    $pdf->SetRightMargin(20);
    $pdf->SetFont('Arial','B',15);
    $pdf->Cell(0,10,'SEGUIMIENTO ODONTOLOGICO',0,0,'C');
    $pdf->Ln();
    if(!isset($fec) || $fec=='')
        $fec=date('Y-m-d');
    $cons=$this->consultao_model->imp_odn($fec);
    foreach ($cons as $row) {
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(15,4,'FECHA: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(25,4,$row['fecha'],'LTR',0,'C');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(15,4,'TALLA: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(10,4,$row['talla'],'LTR',0,'C');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(12,4,'PESO: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(10,4,$row['peso'],'LTR',0,'C');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(12,4,'TEMP.: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(10,4,$row['temperatura'],'LTR',0,'C');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(10,4,'FC: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(10,4,$row['fc'],'LTR',0,'C');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(10,4,'PA: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(15,4,$row['pa'],'LTR',0,'C');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(10,4,'FR: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(10,4,$row['fr'],'LTRB',0,'C');
        $pdf->Ln();

        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(15,4,'Pieza: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(10,4,$row['diente'],'LTR');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(25,4,'Descripcion: ','LTR',0,'L');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(0,4,$row['descripcion'],'LTR');

        $pdf->Ln();
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(0,4,'DIAGNOSTICO: ','LTR',0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',8);
        $pdf->MultiCell(0,4,$row['diagnostico'],'LR');
        $pdf->SetFont('Arial','',8);
        $pdf->Cell(50,4,'Codigo CIE10: '.$row['codigo'],'LR');
        $pdf->Cell(0,4,'Descripcion: '.poli_pdf_latin1($row['descripcion']),'LR');
        $pdf->Ln();
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(0,4,'TRATAMIENTO: ','LTR',0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',8);
        $pdf->MultiCell(0,4,$row['tratamiento'],'LR');
        $pdf->SetFont('Arial','B',8);
        $pdf->Cell(0,4,'RESUMEN: ','LTR',0,'L');
        $pdf->Ln();
        $pdf->SetFont('Arial','',8);
        $pdf->MultiCell(0,4,$row['resumen_t'],'LRB');
        $pdf->SetFont('Arial','B',6);
        $pdf->Cell(80,8,'Lugar: '.$row['lugar'],'LRB',0,'L');
        $pdf->SetFont('Arial','',6);
        $pdf->Cell(0,8,$row['medico'],'LBR',2,'R');
        $pdf->Ln();
        $pdf->Ln();
}
    $pdf->Output('D','ConsultaOdont.pdf');
   }

}
