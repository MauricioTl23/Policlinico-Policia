<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class usuario_model extends CI_Model {

	public function verificalogin($usu,$con)
	{

	$querylog=$this->db->query("SELECT u.id AS account_id,p.id,nombre,apellido_materno,apellido_paterno,grado,password,unidad,rol
         From public.users u,public.personal p, LATERAL (SELECT * FROM public.destino WHERE personal_id=p.id ORDER BY fecha DESC NULLS LAST,id DESC LIMIT 1) d
        where u.personal_id=p.id and p.id=d.personal_id and lower(trim(email))=lower(trim(?))
        and rol in ('Medico General','Pediatra','Odontologo','Psicologo','Enfermera','Recepcion','Administrador Consultorio')
        and u.alta=TRUE", array($usu));
        if ($querylog->num_rows()==1 ){
                $passw=$querylog->result()[0]->password;
                $rol=$querylog->result()[0]->rol;
                if (password_verify($con,$passw) )
                        return $querylog->result();
		else return false;
        }
		else return false;
    }


}
