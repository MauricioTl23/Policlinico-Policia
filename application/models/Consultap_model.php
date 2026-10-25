<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class consultap_model extends CI_Model {

    public function dato_psi(){
        $idh=$this->session->userdata('historial')[0];
        $tipo=$this->session->userdata('historial')[1];
        $idpac=$this->session->userdata('historial')[2];

        $query='SELECT * FROM medic.consulta_psi c, medic.cie10 i
        where c.fk_id_cie10=i.id_cie10
        and c.fk_id_historial=?';
        //$row=$query->row();
        $res=$this->db->query($query,array($idh));
        return $res->result_array();
    }

    public function update_psi()
    {
        $this->load->library('Edicion_segura');
        return $this->edicion_segura->guardar('consulta_psi',function() { return $this->update_psi_datos(); });
    }

    private function update_psi_datos()
    {
        $psi=[
            'actividad' => strtoupper($this->input->post('actividad2')),
            'nivel_int' => strtoupper($this->input->post('nivel2')),
            'observacion' => strtoupper($this->input->post('obser2')),
            'fk_id_cie10' => $this->input->post('cie102')
           ];
            $this->db->where('id_cons_psi',$this->input->post('idpsi'));
            $this->db->where('fk_id_historial',(int)$this->session->userdata('historial')[0]);
            return $this->db->update('medic.consulta_psi',$psi);
    }

    public function store(){

        $psi=[
            'fecha' => $this->input->post('fecha').' '.$this->input->post('hora').':00',
            'actividad' => strtoupper($this->input->post('actividad')),
            'nivel_int' => strtoupper($this->input->post('nivel')),
            'observacion' => strtoupper($this->input->post('obser')),
            'fk_id_cie10' => $this->input->post('cie10'),
            'fk_id_historial' => $this->session->userdata('historial')[0],
            'fk_id_medico' => $this->session->userdata('idUs'),
            'lugar' => $this->session->userdata('unidad')
            ];
            return $this->db->insert('medic.consulta_psi',$psi);
    }
}
