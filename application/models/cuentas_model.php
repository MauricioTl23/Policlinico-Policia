<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cuentas_model extends CI_Model
{
    public function roles() { return array('Administrador Consultorio','Medico General','Pediatra','Odontologo','Psicologo','Enfermera','Recepcion'); }
    public function lista() {
        return $this->db->query("SELECT u.id,u.email,u.rol,u.alta,p.nombre,p.apellido_paterno,p.apellido_materno,p.ci,
            COALESCE((SELECT unidad FROM public.destino WHERE personal_id=p.id ORDER BY fecha DESC NULLS LAST,id DESC LIMIT 1),'') unidad
            FROM public.users u JOIN public.personal p ON p.id=u.personal_id WHERE u.rol IN ? ORDER BY p.nombre,u.id",array($this->roles()))->result_array();
    }
    public function cuenta($id) {
        return $this->db->query("SELECT u.*,p.nombre,p.apellido_paterno,p.apellido_materno,p.ci,
            COALESCE((SELECT unidad FROM public.destino WHERE personal_id=p.id ORDER BY fecha DESC NULLS LAST,id DESC LIMIT 1),'') unidad
            FROM public.users u JOIN public.personal p ON p.id=u.personal_id WHERE u.id=? AND u.rol IN ?",array($id,$this->roles()))->row_array();
    }
    public function buscar($ci) {
        return $this->db->query("SELECT p.id,p.nombre,p.apellido_paterno,p.apellido_materno,p.ci,
            EXISTS(SELECT 1 FROM public.users u WHERE u.personal_id=p.id) tiene_cuenta
            FROM public.personal p WHERE upper(trim(p.ci))=upper(trim(?)) ORDER BY p.id",array($ci))->result_array();
    }
    public function guardar($data,$id=null) {
        $this->db->trans_begin();
        // Serialize duplicate checks and admin access changes with other account writes.
        $this->db->query('LOCK TABLE public.users,public.personal IN SHARE ROW EXCLUSIVE MODE');
        $old=$id?$this->cuenta($id):null;
        if ($id && !$old) { $this->db->trans_rollback();return 'La cuenta ya no está disponible.'; }
        $duplicate=$this->db->query('SELECT id FROM public.users WHERE lower(trim(email))=? AND id<>?',array($data['email'],$id?:0))->num_rows();
        if ($duplicate) { $this->db->trans_rollback();return 'Ese correo ya tiene una cuenta. Usa otro correo.'; }
        if ($id) { $person=$old['personal_id']; }
        else {
            $person=$data['personal_id'];
            $matches=$this->buscar($data['ci']);
            if ($person) {
                $found=false;foreach($matches as $item) { if ((int)$item['id']===$person) { $found=true; } }
                if (!$found) { $this->db->trans_rollback();return 'Busca y selecciona un funcionario válido mediante su CI.'; }
                if ($this->db->where('personal_id',$person)->get('public.users')->num_rows()) { $this->db->trans_rollback();return 'Este funcionario ya tiene una cuenta. Edita su acceso existente.'; }
            } else {
                if ($matches) { $this->db->trans_rollback();return 'Ese CI ya está registrado. Busca y selecciona al funcionario para evitar duplicarlo.'; }
                $this->db->insert('public.personal',array('formulario'=>'CONSULTORIO','numero_escalafon'=>'SIN REGISTRO','nombre'=>$data['nombre'],
                    'apellido_paterno'=>$data['apellido_paterno'],'apellido_materno'=>$data['apellido_materno'],'ci'=>$data['ci'],
                    'grado'=>$data['grado'],'genero'=>'SIN DEFINIR','lugar_nacimiento'=>'SIN REGISTRO','serie'=>'SIN REGISTRO','seccion'=>'SIN REGISTRO','estado_civil'=>'SIN REGISTRO','estado'=>'ACTIVO'));
                $person=$this->db->insert_id('public.personal_id_seq');
            }
        }
        $account=array('email'=>$data['email'],'rol'=>$data['rol'],'alta'=>$data['alta'],'personal_id'=>$person,'updated_at'=>date('Y-m-d H:i:s'));
        if ($data['password']!=='') { $account['password']=password_hash($data['password'],PASSWORD_BCRYPT); }
        if ($id) { $this->db->where('id',$id)->update('public.users',$account); }
        else { $account['created_at']=date('Y-m-d H:i:s');$this->db->insert('public.users',$account); }
        $latest=$this->db->query('SELECT unidad FROM public.destino WHERE personal_id=? ORDER BY fecha DESC NULLS LAST,id DESC LIMIT 1',array($person))->row_array();
        if (!$latest || $latest['unidad']!==$data['unidad']) {
            $this->db->insert('public.destino',array('fecha'=>date('Y-m-d H:i:s'),'destino_comando'=>'POLICONSULTORIO','unidad'=>$data['unidad'],'funcion'=>$data['rol'],'personal_id'=>$person));
        }
        if (!$this->db->trans_status()) { $this->db->trans_rollback();return 'No se pudo guardar la cuenta. Inténtalo de nuevo.'; }
        $this->db->trans_commit();return null;
    }
}
