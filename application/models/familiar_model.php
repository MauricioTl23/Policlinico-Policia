<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class familiar_model extends CI_Model {

    public function dato_familiar(){
        $idh=$this->session->userdata('historial')[0];
        $tipo=$this->session->userdata('historial')[1];
        $idpac=$this->session->userdata('historial')[2];
        $query1="SELECT
          '0' as id_familiar,nombre, apellido_paterno, apellido_materno,
          date(fecha_nacimiento) as fecha_nacimiento,
          telefono,
          direccion,
          parentesco,
          date_part('year',age( (fecha_nacimiento)))  as edad,
          ocupacion from public.grupo_familiar where personal_id=?";

        $query2="SELECT '0' as id_familiar,p.nombre,p.apellido_paterno,p.apellido_materno,
        date(p.fecha_nacimiento) as fecha_nacimiento,p.telefono,d.direccion,
        'OFICIAL' as parentesco,date_part('year',age(p.fecha_nacimiento)) as edad,p.profesion as ocupacion
        FROM public.personal p LEFT JOIN LATERAL
          (SELECT direccion FROM public.domicilio WHERE personal_id=p.id ORDER BY id DESC LIMIT 1) d ON true
        WHERE p.id=(SELECT personal_id FROM public.grupo_familiar WHERE id=?)
        UNION
        SELECT '0' as id_familiar,nombre,apellido_paterno,apellido_materno,
        date(fecha_nacimiento) as fecha_nacimiento,telefono,direccion,parentesco,
        date_part('year',age(fecha_nacimiento)) as edad,ocupacion
        FROM public.grupo_familiar WHERE personal_id=
          (SELECT personal_id FROM public.grupo_familiar WHERE id=?)";
        if($tipo=='ASEGURADO')
        {
            $familiar=$this->db->query($query1,array($idpac));
        }
        elseif ($tipo=='BENEFICIARIO') {
            $familiar=$this->db->query($query2,array($idpac,$idpac));
        }
        else {
            $q="SELECT id_familiar,nombre,apellido_paterno,apellido_materno , fecha_nacimiento,
            parentesco ,date_part('year',age(date(fecha_nacimiento))) as edad,
            estado_civil,  ocupacion ,  telefono    ,direccion
            from medic.familiar where fk_id_paciente=?";
        $familiar=$this->db->query($q,array($idpac));
        }
        return $familiar->result_array();
    }

    public function update_fam()
    {
        $this->load->library('Edicion_segura');
        return $this->edicion_segura->guardar('familiar',function() { return $this->update_fam_datos(); });
    }

    private function update_fam_datos()
    {
        if($this->input->post('fechanac2')=='')
            $fec= NULL;
        else
            $fec=$this->input->post('fechanac2');
        $fam=[
            'nombre' => $this->input->post('nombre2'),
            'apellido_paterno' => $this->input->post('paterno2'),
            'apellido_materno' => $this->input->post('materno2'),
            'parentesco' => strtoupper($this->input->post('parentesco2')),
            'fecha_nacimiento' => $fec,
            'estado_civil' => strtoupper($this->input->post('civil2')),
            'ocupacion' => strtoupper($this->input->post('ocupacion2')),
            'telefono' => ($this->input->post('telefono2')),
            'direccion' => strtoupper($this->input->post('direccion2'))
            ];
            $this->db->where('id_familiar',$this->input->post('idfam'));
            $this->db->where('fk_id_paciente',(int)$this->session->userdata('historial')[2]);
            return $this->db->update('medic.familiar',$fam);
    }

    public function store(){
        if($this->input->post('fechanac')=='')
            $fec= NULL;
        else
            $fec=$this->input->post('fechanac');
        $fam=[
            'nombre' => $this->input->post('nombre'),
            'apellido_paterno' => $this->input->post('paterno'),
            'apellido_materno' => $this->input->post('materno'),
            'parentesco' => strtoupper($this->input->post('parentesco')),
            'fecha_nacimiento' => $fec,
            'estado_civil' => strtoupper($this->input->post('civil')),
            'ocupacion' => strtoupper($this->input->post('ocupacion')),
            'telefono' => ($this->input->post('telefono')),
            'direccion' => strtoupper($this->input->post('direccion')),
            'fk_id_paciente' => $this->session->userdata('historial')[2]
            ];
            return $this->db->insert('medic.familiar',$fam);
    }
}
