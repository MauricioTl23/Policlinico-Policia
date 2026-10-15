<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cuenta extends MY_Controller
{
    public function index() {
        if (!$this->session->userdata('cuentas_csrf')) { $this->session->set_userdata('cuentas_csrf',bin2hex(random_bytes(32))); }
        $error=null;
        if ($this->input->method()==='post') {
            $token=$this->input->post('token');
            if (!is_string($token)||!hash_equals($this->session->userdata('cuentas_csrf'),$token)) { show_error('Vuelve a abrir el formulario.',403); }
            $row=$this->db->where('id',(int)$this->session->userdata('account_id'))->get('public.users')->row_array();
            $current=$this->input->post('actual');$password=$this->input->post('password');
            if (!is_string($current)||!password_verify($current,$row['password'])) { $error='La contraseña actual no es correcta.'; }
            elseif (!is_string($password)||mb_strlen($password)<12||strlen($password)>72||strpos($password,chr(0))!==false) { $error='Usa una contraseña de al menos 12 caracteres y hasta 72 caracteres simples.'; }
            elseif ($password!==$this->input->post('password_confirm')) { $error='Las nuevas contraseñas no coinciden.'; }
            elseif (password_verify($password,$row['password'])) { $error='Elige una contraseña diferente a la actual.'; }
            else {
                // Do not overwrite a concurrent admin password reset.
                $this->db->where('id',$row['id'])->where('password',$row['password'])->update('public.users',array('password'=>password_hash($password,PASSWORD_BCRYPT),'updated_at'=>date('Y-m-d H:i:s')));
                $this->session->sess_destroy();redirect('Login');
            }
            $this->output->set_status_header(422);
        }
        $this->load->view('templete/header');$this->load->view('cuenta',array('token'=>$this->session->userdata('cuentas_csrf'),'error'=>$error));$this->load->view('templete/footer');
    }
}
