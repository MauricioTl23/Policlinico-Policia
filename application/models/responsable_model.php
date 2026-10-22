<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class responsable_model extends CI_Model {

    public function resp_par($id){
        $this->db->where('fk_id_historial',$id);
        $resultado=$this->db->get('medic.responsable');
        return $resultado->row_array() ?: array('id_responsable'=>0,'nombre_completo'=>'','domicilio'=>'','telefono'=>'','celular'=>'');
    }

    public function resp_as($id){
        $query="SELECT id as id_responsable,nombre_completo,domicilio,telefono,celular from public.emergencia
        where personal_id=?";
        $resultado=$this->db->query($query,array($id));
        if($resultado->num_rows()>0)
        return $resultado->result_array()[0];
        else return ['id_responsable'=>'0','nombre_completo'=>'No Existe Contacto','domicilio'=>'','telefono'=>'0','celular'=>'0'];
    }

    public function datoR(){
        $idh=$this->session->userdata('historial')[0];
		$htipo=$this->session->userdata('historial')[1];
        $idpac=$this->session->userdata('historial')[2];
        if($htipo=='PARTICULAR' || $htipo=='ESTUDIANTE' || $htipo=='BENEFICIARIO' )
        {
            return ($this->resp_par($idh));
        }
        elseif ($htipo=='ASEGURADO') {
            return ($this->resp_as($idpac));
        }
    }

    public function update_resp()
    {
        $this->load->library('Edicion_segura');
        return $this->edicion_segura->guardar('responsable',function() { return $this->update_resp_datos(); });
    }

    private function update_resp_datos()
    {
        $resp=[
            'nombre_completo'=>$this->input->post('nombre'),
            'domicilio'=>strtoupper($this->input->post('domicilio')),
            'telefono'=>strtoupper($this->input->post('telefono')),
            'celular'=>strtoupper($this->input->post('celular'))
        ];
            $this->db->where('id_responsable',$this->input->post('idres'));
            $this->db->where('fk_id_historial',(int)$this->session->userdata('historial')[0]);
            return $this->db->update('medic.responsable',$resp);
    }

}
