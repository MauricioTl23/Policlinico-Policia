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



    /** Documento nuevo con el membrete y el pie comunes. */
    private function nuevoPdf($titulo,$subtitulo='',$agregar=true)
    {
        $this->load->library('Pdf');
        $pdf=new Pdf();
        $pdf->docTitulo=$titulo;
        $pdf->docSubtitulo=$subtitulo;
        $pdf->usuario=trim((string)$this->session->userdata('completo'));
        if ($agregar) { $pdf->AddPage(); }
        return $pdf;
    }
    private function nombre_paciente($pac)
    {
        return trim(trim($pac['grado']).' '.$pac['nombre'].' '.$pac['apellido_paterno'].' '.$pac['apellido_materno']);
    }
    private function subtitulo_paciente($pac)
    {
        return 'Paciente: '.$this->nombre_paciente($pac).' · N.H.C. '.$pac['codigo'];
    }
    private function fecha_inicio($campo)
    {
        $fec=isset($_POST[$campo])?$_POST[$campo]:'';
        $date=is_string($fec)?DateTimeImmutable::createFromFormat('!Y-m-d',$fec):false;
        return ($date&&$date->format('Y-m-d')===$fec)?$fec:date('Y-m-d');
    }

    public function prueba()
    {
        $pac=$this->paciente_model->infoPac();
        $pdf=$this->nuevoPdf('HISTORIA CLÍNICA',$this->subtitulo_paciente($pac));
        $this->datos($pdf,$pac);

        if($this->input->post('antecedente'))
            $this->antece($pdf);

        if($this->input->post('familiar'))
            $this->familiares($pdf);
        if($this->input->post('fisico'))
            $this->fisico($pdf);
        if($this->input->post('bucal'))
            $this->bucal($pdf);
        if($this->input->post('odontograma'))
            $this->odonto($pdf);

        $pdf->Output('D','Historial.pdf');
    }

    private function antece($pdf){
        $ante=$this->antecedente_model->dato_antecedente();
        $pdf->seccion('Antecedentes personales');
        $campos=array('Alergias'=>'alergia','Asma'=>'asma','Diabetes'=>'diabete','Tuberculosis'=>'tuberc','Hipertensión'=>'hiperten','Hepatitis'=>'hepatitis',
            'Enf. gástrica'=>'enf_gastrica','Chagas'=>'chagas','Enf. renal'=>'enf_renal','Hemorragias'=>'hemorragia','Epilepsia'=>'epilepsia','Cardiopatías'=>'cardiopatia',
            'Cáncer'=>'cancer','I.T.S.'=>'its','VIH'=>'vih','Trans. psicológico'=>'transt_psi','I.T.U.'=>'itu','Otros'=>'otro');
        foreach(array_chunk($campos,3,true) as $grupo){
            $fila=array();
            foreach($grupo as $etiqueta=>$clave){ $fila[]=array($etiqueta,$ante[$clave]); }
            $pdf->fila($fila);
        }
        $pdf->bloque('No patológicos',$ante['no_pat']);
        $pdf->seccion('Antecedentes familiares');
        $pdf->bloque('Patológicos',$ante['fam_pat']);
        $pdf->bloque('No patológicos',$ante['fam_no_pat']);
        return $pdf;
    }

    private function fisico($pdf){
        $pdf->AddPage();
        $fis=$this->fisico_model->dato_fisico();
        $pdf->seccion('Examen físico');
        $campos=array('Estado general'=>'general','Piel y anexos'=>'piel_anexo','Cabeza y cuello'=>'cabeza_cuello','Tórax'=>'torax','Pulmones'=>'pulmon','Cardíaco'=>'cardio',
            'Abdomen'=>'abdomen','Genitourinario'=>'genitour','Extremidades'=>'extremidad','Estado de conciencia'=>'conciencia','Otros (especificar)'=>'otro');
        $pares=array();foreach($campos as $etiqueta=>$clave){ $pares[$etiqueta]=$fis[$clave]; }
        $pdf->campos($pares,2);
        return $pdf;
    }

    /** Solo el odontograma, con el membrete y los datos del paciente. */
    public function odontograma(){
        if ($this->input->method()!=='post') { show_error('Usa el botón del odontograma para descargar el PDF.',405); }
        $pac=$this->paciente_model->infoPac();
        $pdf=$this->nuevoPdf('ODONTOGRAMA',$this->subtitulo_paciente($pac),false);
        $this->load->model('odontograma_model');
        $pdf->AddPage();
        $pdf->seccion('Odontograma');
        $pdf->odontograma($this->odontograma_model->datos_od());
        $pdf->Output('D','Odontograma.pdf');
    }

    private function odonto($pdf){
        $pdf->AddPage();
        $pdf->seccion('Odontograma');
        $pdf->odontograma($this->odontograma_model->datos_od());
        return $pdf;
    }

    private function bucal($pdf){
        $pdf->AddPage();
        $buc=$this->bucal_model->dato_bucal();
        $pdf->seccion('Examen bucal');
        $pdf->fila(array(array('Higiene oral',$buc['higuiene']),array('Prótesis',$buc['protesis'])));
        $pdf->bloque('Estado de la prótesis',$buc['estado_prot']);
        $pdf->bloque('Patología de la prótesis',$buc['pat_protesis']);
        $pdf->seccion('Signos y síntomas dentales');
        $campos=array('Dentarios'=>'dentario','Mucosa bucal'=>'mucosa','Glándulas salivales'=>'glandula','Lengua'=>'lengua','Oclusión'=>'oclusion','Labios'=>'labio','ATM'=>'atm',
            'Otros'=>'otro','Observaciones'=>'observacion','Presencia de sarro'=>'tartaro','Movilidad dentaria'=>'movilidad','Bolsas periodontales'=>'periodontal');
        $pares=array();foreach($campos as $etiqueta=>$clave){ $pares[$etiqueta]=$buc[$clave]; }
        $pdf->campos($pares,3);
        return $pdf;
    }

   public function hojapsi($id){
       if (!ctype_digit((string)$id)||(int)$id<1||(int)$id>2147483647) { show_404(); }
       $psi=$this->db->where('id_psicologia',(int)$id)->where('fk_id_historial',(int)$this->session->userdata('historial')[0])->get('medic.historial_psi')->row_array();
       if (!$psi) { show_404(); }
       $pac=$this->paciente_model->infoPac();
       $pdf=$this->nuevoPdf('HOJA DE EVALUACIÓN PSICOLÓGICA',$this->subtitulo_paciente($pac));
       $this->datos($pdf,$pac);
       $this->familiares($pdf);
       $pdf->AddPage();
       $pdf->seccion('Evaluación psicológica');
       $pdf->fila(array(array('Fecha de creación',$psi['fecha'])));
       $pdf->bloque('Resumen clínico psicológico',$psi['resumen']);
       $pdf->seccion('Aspectos valorados');
       $pdf->bloque('Aspectos valorados',$psi['valorado']);
       $pdf->bloque('Coeficiente intelectual',$psi['iq']);
       $pdf->bloque('Depresión',$psi['depresion']);
       $pdf->bloque('Ansiedad',$psi['ansiedad']);
       $pdf->bloque('Personalidad',$psi['personalidad']);
       $pdf->bloque('Habilidades sociales',$psi['habilidad_soc']);
       $pdf->seccion('Conclusiones');
       $pdf->bloque('Conducta',$psi['conducta']);
       $pdf->bloque('Diagnóstico preliminar',$psi['preliminar']);
       $pdf->bloque('Recomendaciones',$psi['recomendacion']);
       $pdf->firmas(array(array($this->session->userdata('completo'),'Firma y sello')));
       $pdf->Output('I','HojaPsicologia.pdf');
   }

   private function familiares($pdf){
       $fam=$this->familiar_model->dato_familiar();
       $pdf->seccion('Grupo familiar');
       $pdf->tabla(array(
           array('t'=>'Nombre y apellido','w'=>45,'k'=>function($r){return $r['nombre'].' '.$r['apellido_paterno'].' '.$r['apellido_materno'];}),
           array('t'=>'Parentesco','w'=>22,'k'=>'parentesco'),
           array('t'=>'Edad','w'=>10,'k'=>'edad'),
           array('t'=>'Ocupación','w'=>28,'k'=>'ocupacion'),
           array('t'=>'Teléfono','w'=>24,'k'=>'telefono'),
           array('t'=>'Dirección','w'=>45,'k'=>'direccion'),
       ),$fam,array('vacio'=>'No hay familiares registrados.'));
       return $pdf;
   }

   private function datos($pdf,$pac)
   {
       $sexo=$pac['genero']=='MASCULINO'?'Masculino':($pac['genero']=='FEMENINO'?'Femenino':'');
       $pdf->seccion('Historial');
       $pdf->fila(array(array('N.H.C.',$pac['codigo']),array('Tipo de paciente',$pac['tipo']),array('Fecha de apertura',$pac['fecha']),array('Lugar',$pac['lugar'])));
       $pdf->seccion('Datos personales');
       $pdf->fila(array(array('Nombre completo (con grado)',$this->nombre_paciente($pac))));
       $pdf->fila(array(array('Edad',$pdf->edadTexto($pac['edad'])),array('Sexo',$sexo),array('Estado civil',$pac['estado_civil']),array('Fecha de nacimiento',substr((string)$pac['fecha_nacimiento'],0,10))));
       $pdf->fila(array(array('CI',$pac['ci']),array('Profesión',$pac['profesion']),array('Teléfono',$pac['telefono']),array('Celular',$pac['celular'])));
       $pdf->fila(array(array('Dirección',$pac['direccion'])));
       $resp=$this->responsable_model->datoR();
       $pdf->seccion('Responsable');
       $pdf->fila(array(array('Nombre completo',$resp['nombre_completo'])));
       $pdf->fila(array(array('Teléfono',$resp['telefono']),array('Celular',$resp['celular']),array('Dirección',$resp['domicilio'],2)));
       return $pdf;
   }

   /** Seguimiento de consultas desde una fecha, común a medicina, pediatría y odontología. */
   private function seguimiento($titulo,$archivo,$consultas,$odontologia=false)
   {
       $fec=$this->fecha_inicio('fecini');
       $pac=$this->paciente_model->infoPac();
       $pdf=$this->nuevoPdf($titulo,'Consultas desde el '.$fec,false);
       $pdf->docInfo=array(array('PACIENTE',$this->nombre_paciente($pac),3),array('N.H.C.',$pac['codigo']),array('CI',$pac['ci']));
       $pdf->AddPage();
       $cons=$consultas($fec);
       if(!$cons){ $pdf->aviso('No hay consultas registradas desde esta fecha.'); }
       foreach($cons as $row){
           $bloques=array();
           if($odontologia){
               $pieza=trim($row['diente'].($row['detalle']!==''&&$row['detalle']!==null?' · '.$row['detalle']:''));
               $bloques['Pieza dental']=$pieza;
               $bloques['Diagnóstico']=$row['diagnostico'];
               $bloques['Diagnóstico CIE-10']=trim($row['codigo'].' '.$row['descripcion']);
               $bloques['Tratamiento']=$row['tratamiento'];
               $bloques['Resumen']=$row['resumen_t'];
           } else {
               $bloques['Motivo']=$row['subjetivo'];
               $bloques['Descripción']=$row['objetivo'];
               $bloques['Diagnóstico CIE-10']=trim($row['codigo'].' '.$row['descripcion']);
               $bloques['Tratamiento']=$row['tratamiento'];
               $bloques['Resumen']=$row['resumen'];
           }
           $pdf->tarjetaConsulta(array('fecha'=>$row['fecha'],'lugar'=>(string)$row['lugar'],'medico'=>trim((string)$row['medico']),
               'vitales'=>array('Talla (cm)'=>$row['talla'],'Peso (kg)'=>$row['peso'],'Temp. (°C)'=>$row['temperatura'],'FC'=>$row['fc'],'PA'=>$row['pa'],'FR'=>$row['fr']),
               'bloques'=>$bloques));
       }
       $pdf->Output('D',$archivo);
   }

   public function consulta_medica(){
       $this->seguimiento('SEGUIMIENTO MÉDICO','ConsultaMedicina.pdf',function($fec){return $this->consultam_model->imp_med($fec);});
   }

   public function consulta_Pediat(){
       $this->seguimiento('SEGUIMIENTO MÉDICO · PEDIATRÍA','ConsultaPediatria.pdf',function($fec){return $this->consultam_model->imp_ped($fec);});
   }

   public function consulta_odonto(){
       $this->seguimiento('SEGUIMIENTO ODONTOLÓGICO','ConsultaOdontologia.pdf',function($fec){return $this->consultao_model->imp_odn($fec);},true);
   }

}
