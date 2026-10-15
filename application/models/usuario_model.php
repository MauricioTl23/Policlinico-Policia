<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class usuario_model extends CI_Model {

	public function verificalogin($usu,$con)
	{

	$querylog=$this->db->query("SELECT p.id,nombre,apellido_materno,apellido_paterno,grado,password,unidad,rol
         From public.users u,public.personal p, public.destino d
        where u.personal_id=p.id and p.id=d.personal_id and email='$usu' 
        and rol in ('Medico General','Pediatra','Odontologo','Psicologo','Enfermera','Administrador Consultorio')
        and u.alta=TRUE and d.fecha=
         (select max(fecha) from public.destino d1 where d1.personal_id=u.id)");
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