<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Usuarios extends MY_Controller
{
    public function __construct() { parent::__construct();$this->load->model('cuentas_model'); }
    private function token() {
        if (!$this->session->userdata('cuentas_csrf')) { $this->session->set_userdata('cuentas_csrf',bin2hex(random_bytes(32))); }
        return $this->session->userdata('cuentas_csrf');
    }
    private function pagina($view,$data) {
        $data['token']=$this->token();$data['roles']=$this->cuentas_model->roles();
        $this->load->view('templete/header');$this->load->view($view,$data);$this->load->view('templete/footer');
    }
    private function con_bloqueo($cuentas) {
        $this->load->model('acceso_model');
        foreach ($cuentas as $i=>$cuenta) { $cuentas[$i]['bloqueo']=$this->acceso_model->bloqueo_cuenta($this->acceso_model->normalizar($cuenta['email'])); }
        return $cuentas;
    }
    public function index() { $this->pagina('usuarios',array('cuentas'=>$this->con_bloqueo($this->cuentas_model->lista()))); }
    public function desbloquear($id=null) {
        if ($this->input->method()!=='post') { show_error('Usa el botón Desbloquear para realizar esta acción.',405); }
        $token=$this->input->post('token');
        if (!is_string($token)||!hash_equals($this->token(),$token)) { show_error('El formulario venció. Vuelve a abrirlo e inténtalo de nuevo.',403); }
        $account=$this->cuentas_model->cuenta($this->id($id));if (!$account) { show_404(); }
        $this->load->model('acceso_model');
        $cuenta=$this->acceso_model->normalizar($account['email']);
        if ($this->acceso_model->bloqueo_cuenta($cuenta)>0) {
            $this->acceso_model->desbloquear($cuenta,(int)$account['id'],'Desbloqueada por la cuenta #'.(int)$this->session->userdata('account_id'));
            $this->session->set_flashdata('ui_success','La cuenta '.$account['email'].' se desbloqueó. Ya puede ingresar.');
        } else { $this->session->set_flashdata('ui_success','La cuenta '.$account['email'].' no estaba bloqueada.'); }
        redirect('Usuarios');
    }
    private function id($id) { if (!ctype_digit((string)$id)||(int)$id<1) { show_404(); }return (int)$id; }
    private function texto($key) { $v=$this->input->post($key);return is_string($v)?trim($v):''; }
    public function nuevo() {
        $ci=$this->input->get('ci');$ci=is_string($ci)?trim($ci):'';
        $data=array('cuenta'=>array('ci'=>$ci,'alta'=>true),'error'=>null,'coincidencias'=>$ci!==''?$this->cuentas_model->buscar($ci):array());
        $this->pagina('usuario_form',$data);
    }
    public function editar($id=null) {
        $account=$this->cuentas_model->cuenta($this->id($id));if (!$account) { show_404(); }
        unset($account['password']);$this->load->model('acceso_model');$account['bloqueo']=$this->acceso_model->bloqueo_cuenta($this->acceso_model->normalizar($account['email']));$this->pagina('usuario_form',array('cuenta'=>$account,'error'=>null,'coincidencias'=>array()));
    }
    public function guardar($id=null) {
        if ($this->input->method()!=='post') { show_error('Envía el formulario para guardar.',405); }
        $token=$this->input->post('token');
        if (!is_string($token)||!hash_equals($this->token(),$token)) { show_error('El formulario venció. Vuelve a abrirlo e inténtalo de nuevo.',403); }
        $id=$id===null?null:$this->id($id);$old=$id?$this->cuentas_model->cuenta($id):null;
        if ($id&&!$old) { show_404(); }
        $data=array();foreach(array('ci','nombre','apellido_paterno','apellido_materno','grado','unidad','email','rol')as $key) { $data[$key]=$this->texto($key); }
        $data['email']=strtolower($data['email']);$raw=$this->input->post('password');$data['password']=is_string($raw)?$raw:'';
        $data['alta']=$this->texto('alta')==='1';$pid=$this->texto('personal_id');$data['personal_id']=ctype_digit($pid)?(int)$pid:0;
        $error=null;
        if (!filter_var($data['email'],FILTER_VALIDATE_EMAIL)||strlen($data['email'])>255) { $error='Escribe un correo electrónico válido.'; }
        elseif (!in_array($data['rol'],$this->cuentas_model->roles(),true)) { $error='Selecciona un rol válido.'; }
        elseif ($data['unidad']===''||mb_strlen($data['unidad'])>255) { $error='Indica una unidad de hasta 255 caracteres.'; }
        elseif (!$id && ($data['ci']===''||mb_strlen($data['ci'])>255)) { $error='Indica un CI válido.'; }
        elseif (!$id && !$data['personal_id'] && ($data['nombre']===''||mb_strlen($data['nombre'])>100||mb_strlen($data['apellido_paterno'])>50||mb_strlen($data['apellido_materno'])>50||mb_strlen($data['grado'])>255)) { $error='Completa el nombre y revisa la extensión de los datos personales.'; }
        elseif ((!$id||$data['password']!=='')&&(mb_strlen($data['password'])<12||strlen($data['password'])>72||strpos($data['password'],chr(0))!==false)) { $error='La contraseña debe tener al menos 12 caracteres y no superar 72 caracteres simples.'; }
        elseif ($data['password']!=='' && $data['password']!==$this->input->post('password_confirm')) { $error='Las contraseñas no coinciden.'; }
        elseif ($old && (int)$old['id']===(int)$this->session->userdata('account_id') && (!$data['alta']||$data['rol']!=='Administrador Consultorio'||$data['password']!=='')) { $error='Mantén tu cuenta activa y con rol de administrador. Para cambiar tu contraseña usa Mi contraseña.'; }
        if (!$error) { $error=$this->cuentas_model->guardar($data,$id); }
        if ($error) {
            $this->output->set_status_header(422);unset($data['password']);
            if ($old) { $data=array_merge($data,array_intersect_key($old,array_flip(array('id','personal_id','ci','nombre','apellido_paterno','apellido_materno')))); }
            $this->pagina('usuario_form',array('cuenta'=>$data,'error'=>$error,'coincidencias'=>!$id?$this->cuentas_model->buscar($data['ci']):array()));return;
        }
        $this->session->set_flashdata('ui_success',$id?'Cuenta actualizada. Los cambios de acceso se aplican en la siguiente solicitud.':'Cuenta creada. Comparte el correo y la contraseña de forma privada; el usuario puede cambiarla en Mi contraseña.');redirect('Usuarios');
    }
}
