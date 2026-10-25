<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class bucal_model extends CI_Model {

    public function dato_bucal(){
        $idh=$this->session->userdata('historial')[0];
        $tipo=$this->session->userdata('historial')[1];
        $idpac=$this->session->userdata('historial')[2];

        $this->db->where('fk_id_historial',$idh);
        $bucal=$this->db->get('medic.bucal');

        return $bucal->result_array()[0];
    }

    public function update_buc()
    {
        $this->load->library('Edicion_segura');
        return $this->edicion_segura->guardar('bucal',function() { return $this->update_buc_datos(); });
    }

    private function update_buc_datos()
    {
        $buc=[
            'higuiene' =>strtoupper($this->input->post('higiene')),
            'protesis' =>strtoupper($this->input->post('protesis')),
            'estado_prot' =>$this->input->post('estpro'),
            'pat_protesis' =>$this->input->post('patprot'),
            'dentario' =>$this->input->post('dentario'),
            'mucosa' =>$this->input->post('mucosa'),
            'glandula' =>$this->input->post('glandula'),
            'lengua' =>$this->input->post('lengua'),
            'oclusion' =>$this->input->post('oclusion'),
            'labio' =>$this->input->post('labio'),
            'atm' =>$this->input->post('atm'),
            'otro'=>$this->input->post('otro'),
            'observacion'=>$this->input->post('obser'),
            'tartaro' =>$this->input->post('tartaro'),
            'movilidad' =>$this->input->post('mov'),
            'periodontal' =>$this->input->post('period')
            ];
            $this->db->where('id_bucal',$this->input->post('idbucal'));
            $this->db->where('fk_id_historial',(int)$this->session->userdata('historial')[0]);
            return $this->db->update('medic.bucal',$buc);
    }

}
