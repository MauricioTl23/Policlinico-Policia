<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Paciente extends MY_Controller {
	function __construct()
	{
		parent::__construct();
        $this->load->model('paciente_model');
        $this->load->model('signo_model');

	}

	public function listasegurado()
	{
		if($this->session->userdata('login')==1){
			$this->session->unset_userdata('historial');
			$this->load->view('templete/header');
			$this->load->view('asegurado');
			//$dato['js']="<script src=''></script>";
			$dato['js']="<script src='".base_url()."assets/js/paciente2.js'></script>";
			$this->load->view('templete/footer',$dato);}
		else
        	header('Location: '.base_url());
    }

	public function listabeneficiario()
	{
		if($this->session->userdata('login')==1){
			$this->session->unset_userdata('historial');
			$this->load->view('templete/header');
			$this->load->view('beneficiario');
			//$dato['js']="<script src=''></script>";
			$dato['js']="<script src='".base_url()."assets/js/paciente2.js'></script>";
			$this->load->view('templete/footer',$dato);}
		else
        	header('Location: '.base_url());

	}

	public function listaparticular()
	{
		if($this->session->userdata('login')==1){
			$this->session->unset_userdata('historial');
			$this->load->view('templete/header');
		$this->load->view('particular');
		$dato['js']="<script src='".base_url()."assets/js/paciente.js'></script>";
		$this->load->view('templete/footer',$dato);}
		else
        header('Location: '.base_url());
    }

    public function crearAsegurado($id){
        if (!ctype_digit((string)$id)||(int)$id<1||(int)$id>2147483647||!$this->db->where('id',(int)$id)->get('public.personal')->num_rows()) { show_404(); }
        if (!$this->paciente_model->storeAsegurado((int)$id)) { $this->session->set_flashdata('ui_error','No se pudo completar el historial. No se guardaron cambios.'); }
        header('Location: '.base_url().'Paciente/listasegurado');
	}
    private function pagina_alta($view,$data,$clinico=false){
        $this->load->view($clinico?'templete/menu':'templete/header');
        $this->load->view($view,$data);
        $this->load->view('templete/footer');
    }
    /** Reúne los valores del formulario, validados por las reglas compartidas, sin perder lo que escribió la persona. */
    private function datos_alta($route){
        $this->load->library('validacion_entrada');
        $input=array();foreach(array_keys($this->validacion_entrada->perfiles()[$route]['fields']) as $key){ $v=$this->input->post($key);$input[$key]=is_string($v)?$v:''; }
        list($normalized,$errors)=$this->validacion_entrada->validar($route,$input);
        return array($normalized,$errors);
    }
    private function solo_post(){
        if ($this->input->method()!=='post') { show_error('Usa el formulario para guardar los datos.',405); }
    }

    public function nuevoAsegurado(){
        $this->pagina_alta('asegurado_form',array('v'=>array(),'errors'=>array(),'grados'=>$this->paciente_model->grados()));
    }
    public function guardarAsegurado(){
        $this->solo_post();
        list($d,$errors)=$this->datos_alta('paciente/guardarasegurado');
        $grados=$this->paciente_model->grados();
        if (!isset($errors['paterno'],$errors['materno']) && trim($d['paterno'].$d['materno'])==='') { $errors['paterno']='Apellido paterno: escribe al menos un apellido.'; }
        if ($d['grado']!=='' && !in_array($d['grado'],$grados,true)) { $errors['grado']='Grado: selecciona una de las opciones disponibles.'; }
        if (!$errors) {
            list($ok,$message)=$this->paciente_model->altaAsegurado($d);
            if ($ok) {
                $this->session->set_flashdata('ui_success','El asegurado se registró y su historial clínico '.$message.' ya está disponible. Búscalo en el directorio.');
                redirect('Paciente/listasegurado');
            }
            $errors['ci']=$message;
        }
        $this->output->set_status_header(422);
        $this->pagina_alta('asegurado_form',array('v'=>$d,'errors'=>$errors,'grados'=>$grados));
    }
    public function nuevoBeneficiario(){
        $q=$this->input->get('q');$q=is_string($q)?trim($q):'';
        $selected=$this->input->get('titular');$selected=is_string($selected)&&ctype_digit($selected)?(int)$selected:0;
        $found=$selected?array_filter(array($this->paciente_model->persona_por_id($selected))):$this->paciente_model->buscar_titular($q);
        $this->pagina_alta('beneficiario_form',array('v'=>array('titular'=>$selected?:''),'errors'=>array(),'q'=>$q,'titulares'=>array_values($found)));
    }
    public function guardarBeneficiario(){
        $this->solo_post();
        list($d,$errors)=$this->datos_alta('paciente/guardarbeneficiario');
        $titular=ctype_digit((string)$d['titular'])?$this->paciente_model->persona_por_id((int)$d['titular']):null;
        if (!isset($errors['titular']) && !$titular) { $errors['titular']='Titular: busca y selecciona al funcionario.'; }
        if (!$errors) {
            list($ok,$message)=$this->paciente_model->altaBeneficiario($d);
            if ($ok) {
                $this->session->set_flashdata('ui_success','El beneficiario se registró y su historial clínico '.$message.' ya está disponible. Búscalo en el directorio.');
                redirect('Paciente/listabeneficiario');
            }
            $errors[strpos($message,'CI')!==false?'ci':'titular']=$message;
        }
        $this->output->set_status_header(422);
        $this->pagina_alta('beneficiario_form',array('v'=>$d,'errors'=>$errors,'q'=>'','titulares'=>$titular?array($titular):array()));
    }

    /** Historial abierto del asegurado o beneficiario cuyos datos se corrigen. */
    private function persona_abierta(){
        $h=$this->session->userdata('historial');
        if (!in_array($h[1],array('ASEGURADO','BENEFICIARIO'),true)) {
            $this->session->set_flashdata('ui_error','Los datos de pacientes particulares se editan desde «Datos del paciente».');
            redirect('Menu/datosPaciente/'.(int)$h[0]);
        }
        return array((int)$h[0],$h[1],(int)$h[2]);
    }
    private function grados_con($actual){
        $grados=$this->paciente_model->grados();
        if ($actual!=='' && !in_array($actual,$grados,true)) { $grados[]=$actual; }
        return $grados;
    }
    public function editarPersona(){
        list($idh,$tipo,$id)=$this->persona_abierta();
        if ($tipo==='ASEGURADO') {
            $v=$this->paciente_model->datosAsegurado($id);if (!$v) { show_404(); }
            $this->pagina_alta('asegurado_form',array('v'=>$v,'errors'=>array(),'grados'=>$this->grados_con($v['grado']),'modo'=>'editar','historial'=>$idh),true);
        } else {
            $v=$this->paciente_model->datosBeneficiario($id);if (!$v) { show_404(); }
            $this->pagina_alta('beneficiario_form',array('v'=>$v,'errors'=>array(),'q'=>'','titulares'=>array(),'modo'=>'editar','historial'=>$idh,
                'titular_actual'=>$this->paciente_model->persona_por_id($v['titular'])),true);
        }
    }
    public function actualizarAsegurado(){
        $this->solo_post();
        list($idh,$tipo,$id)=$this->persona_abierta();
        if ($tipo!=='ASEGURADO') { show_error('Este historial no corresponde a un asegurado.',403); }
        list($d,$errors)=$this->datos_alta('paciente/actualizarasegurado');
        $actual=$this->paciente_model->datosAsegurado($id);if (!$actual) { show_404(); }
        $grados=$this->grados_con($actual['grado']);
        if (!isset($errors['paterno'],$errors['materno']) && trim($d['paterno'].$d['materno'])==='') { $errors['paterno']='Apellido paterno: escribe al menos un apellido.'; }
        if ($d['grado']!=='' && !in_array($d['grado'],$grados,true)) { $errors['grado']='Grado: selecciona una de las opciones disponibles.'; }
        if (!$errors) {
            list($ok,$message)=$this->paciente_model->actualizarAsegurado($id,$d);
            if ($ok) {
                $this->session->set_flashdata('ui_success','Los datos del asegurado se actualizaron correctamente.');
                redirect('Menu/datosPaciente/'.$idh);
            }
            $errors['ci']=$message;
        }
        $this->output->set_status_header(422);
        $this->pagina_alta('asegurado_form',array('v'=>$d,'errors'=>$errors,'grados'=>$grados,'modo'=>'editar','historial'=>$idh),true);
    }
    public function actualizarBeneficiario(){
        $this->solo_post();
        list($idh,$tipo,$id)=$this->persona_abierta();
        if ($tipo!=='BENEFICIARIO') { show_error('Este historial no corresponde a un beneficiario.',403); }
        list($d,$errors)=$this->datos_alta('paciente/actualizarbeneficiario');
        $actual=$this->paciente_model->datosBeneficiario($id);if (!$actual) { show_404(); }
        if (!$errors) {
            list($ok,$message)=$this->paciente_model->actualizarBeneficiario($id,$d);
            if ($ok) {
                $this->session->set_flashdata('ui_success','Los datos del beneficiario se actualizaron correctamente.');
                redirect('Menu/datosPaciente/'.$idh);
            }
            $errors[strpos($message,'CI')!==false?'ci':'nombre']=$message;
        }
        $this->output->set_status_header(422);
        $this->pagina_alta('beneficiario_form',array('v'=>$d,'errors'=>$errors,'q'=>'','titulares'=>array(),'modo'=>'editar','historial'=>$idh,
            'titular_actual'=>$this->paciente_model->persona_por_id($actual['titular'])),true);
    }

    public function anularHistorial(){
        $h=$this->session->userdata('historial');
        $r=$this->paciente_model->resumen_historial((int)$h[0]);if (!$r) { show_404(); }
        $this->pagina_alta('anular_form',array('r'=>$r,'atenciones'=>$this->paciente_model->atenciones_historial((int)$h[0]),'errors'=>array(),'v'=>array()),true);
    }
    public function guardarAnulacion(){
        $this->solo_post();
        $h=$this->session->userdata('historial');$idh=(int)$h[0];
        list($d,$errors)=$this->datos_alta('paciente/guardaranulacion');
        if (!isset($errors['motivo']) && mb_strlen($d['motivo'],'UTF-8')<10) { $errors['motivo']='Motivo de la anulación: explica con al menos 10 caracteres qué ocurrió.'; }
        $r=$this->paciente_model->resumen_historial($idh);if (!$r) { show_404(); }
        if (!$errors) {
            list($ok,$message)=$this->paciente_model->anular($idh,$d['motivo'],(int)$this->session->userdata('account_id'));
            if ($ok) {
                $this->session->unset_userdata('historial');
                $this->session->set_flashdata('ui_success','El historial '.$r['codigo'].' se anuló. Puedes restaurarlo desde «Historiales anulados».');
                redirect($r['tipo']==='ASEGURADO'?'Paciente/listasegurado':($r['tipo']==='BENEFICIARIO'?'Paciente/listabeneficiario':'Paciente/listaparticular'));
            }
            $errors['motivo']=$message;
        }
        $this->output->set_status_header(422);
        $this->pagina_alta('anular_form',array('r'=>$r,'atenciones'=>$this->paciente_model->atenciones_historial($idh),'errors'=>$errors,'v'=>$d),true);
    }
    public function anulados(){
        $this->session->unset_userdata('historial');
        $this->pagina_alta('anulados',array('lista'=>$this->paciente_model->anulados()));
    }
    public function restaurarHistorial($id=null){
        $this->solo_post();
        if (!ctype_digit((string)$id)||(int)$id<1||(int)$id>2147483647) { show_404(); }
        list($ok,$message)=$this->paciente_model->restaurar((int)$id);
        $this->session->set_flashdata($ok?'ui_success':'ui_error',$ok?'El historial se restauró y vuelve a aparecer en los directorios.':$message);
        redirect('Paciente/anulados');
    }

    public function crearParticular(){
        if ($this->paciente_model->storeParticular()) {
            $this->session->set_flashdata('ui_success', 'El paciente y su historial clínico se registraron correctamente. Puedes buscarlo en el directorio.');
        } else {
            $this->session->set_flashdata('ui_error', 'No se pudo registrar al paciente. Revisa si su cédula de identidad ya está registrada.');
        }
        redirect('Paciente/listaparticular');
    }


	public function crearBeneficiario($id){
        if (!ctype_digit((string)$id)||(int)$id<1||(int)$id>2147483647||!$this->db->where('id',(int)$id)->get('public.grupo_familiar')->num_rows()) { show_404(); }
        if (!$this->paciente_model->storeBeneficiario((int)$id)) { $this->session->set_flashdata('ui_error','No se pudo completar el historial. No se guardaron cambios.'); }
        header('Location: '.base_url().'Paciente/listabeneficiario');
	}

	public function updatePart(){
		$idh=$this->session->userdata('historial')[0];
        if ($this->paciente_model->updateParticular()) {
            $this->session->set_flashdata('ui_success', 'Los datos del paciente se guardaron correctamente.');
        } else {
            $this->session->set_flashdata('ui_error', 'No se pudieron guardar los cambios. Revisa los datos e inténtalo nuevamente.');
        }
        header('Location: '.base_url().'Menu/datosPaciente/'.$idh);
	}

	public function index(){

	}

	public function validaci(){
		$ci=$_POST['ci'];
		$result=$this->db->query('SELECT 1 FROM medic.paciente WHERE upper(trim(ci))=?',array($ci));
		echo $result->num_rows();
	}

	public function infopaciente(){
		$idh=$this->session->userdata('historial')[0];
		$htipo=$this->session->userdata('historial')[1];
		$idpac=$this->session->userdata('historial')[2];
		if($htipo=='PARTICULAR' || $htipo=='ESTUDIANTE')
		{
			$query="SELECT h.codigo,date(fecha) as fecha ,h.tipo,p.id_paciente
			,p.ci,p.nombre,p.apellido_paterno,
			p.apellido_materno,p.genero,p.estado_civil,p.lugar_nacimiento,p.fecha_nacimiento,
			p.telefono,p.celular,p.direccion,p.profesion,p.grupo_sanguineo,p.lugar,'' as grado
			,age(p.fecha_nacimiento) as edad
			FROM medic.historial h,medic.paciente p
			where h.fk_id_paciente = p.id_paciente and h.tipo=?
			and p.id_paciente=?";
			$paciente=$this->db->query($query,array($htipo,$idpac));
			//$this->session->set_userdata(('historial')[3]=>'l');
			$this->session->set_userdata(['edad'=>$paciente->result_array()[0]['edad']]);
			echo json_encode($paciente->result());

		}
		elseif($htipo=='ASEGURADO')
		{
			$query="SELECT h.codigo,date(fecha) as fecha,h.tipo,p.id,apellido_paterno,
			 apellido_materno,
  			 nombre,
  			 genero,
  			 grado,
  			 lugar_nacimiento,
  			 fecha_nacimiento,
  		     ci,
  			 estado_civil,
  			 profesion,
  			 telefono,
  			 celular,
  			 grupo_sanguineo,
			   'INTERNO' as lugar,
			   direccion,age(fecha_nacimiento) as edad
			FROM medic.historial h JOIN public.personal p ON h.fk_id_paciente=p.id LEFT JOIN LATERAL (SELECT direccion FROM public.domicilio WHERE personal_id=p.id ORDER BY id DESC LIMIT 1) d ON true
			where h.tipo=?
			and p.id=?";
						$paciente=$this->db->query($query,array($htipo,$idpac));
			$this->session->set_userdata(array('edad'=>$paciente->row_array()['edad']));
			echo json_encode($paciente->result());
		}
		elseif($htipo=='BENEFICIARIO')
		{
			$query="SELECT h.codigo,date(fecha) as fecha,h.tipo,
			   p.id,apellido_paterno,
			  apellido_materno,
			  nombre,
			  genero,
			  '' as grado,
			  lugar_nacimiento,
			  fecha_nacimiento,
			  ci,
			  '' as estado_civil,
			  ocupacion as profesion,
			  telefono,
			  '' as celular,
			  grupo_sanguineo,
			   'INTERNO' as lugar,
			  direccion ,age(fecha_nacimiento) as edad
			  FROM medic.historial h, public.grupo_familiar p
			where h.fk_id_paciente = p.id and h.tipo=?
			and p.id=?";
				$paciente=$this->db->query($query,array($htipo,$idpac));
			$this->session->set_userdata(['edad'=>$paciente->result_array()[0]['edad']]);
			echo json_encode($paciente->result());
		}
		else
        header('Location: '.base_url().'Paciente/listaparticular');

	}



}
