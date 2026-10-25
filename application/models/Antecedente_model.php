<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class antecedente_model extends CI_Model {

    public function dato_antecedente(){
        $idh=$this->session->userdata('historial')[0];
        $this->db->where('fk_id_historial',$idh);
        $resultado=$this->db->get('medic.antecedente');
        return $resultado->result_array()[0];
    }

    public function update_ant()
    {
        $this->load->library('Edicion_segura');
        return $this->edicion_segura->guardar('antecedente',function() { return $this->update_ant_datos(); });
    }

    private function update_ant_datos()
    {
        $ant=[
        'alergia' =>$this->input->post('alergia'),
        'asma'  =>$this->input->post('asma'),
        'diabete'  =>$this->input->post('diabete'),
        'tuberc'  =>$this->input->post('tuber'),
        'hiperten'  =>$this->input->post('hipert'),
        'hepatitis'  =>$this->input->post('hepat'),
        'enf_gastrica'  =>$this->input->post('enfgast'),
        'chagas'  =>$this->input->post('chagas'),
        'enf_renal'  =>$this->input->post('enfrenal'),
        'hemorragia'  =>$this->input->post('hemorra'),
        'epilepsia'  =>$this->input->post('epilep'),
        'cardiopatia'  =>$this->input->post('cardio'),
        'cancer'  =>$this->input->post('cancer'),
        'its'  =>$this->input->post('its'),
        'vih'  =>$this->input->post('vih'),
        'transt_psi'  =>$this->input->post('transpsi'),
        'itu'  =>$this->input->post('itu'),
        'otro' =>$this->input->post('otro'),
        'no_pat' =>$this->input->post('nopat'),
        'fam_pat' =>$this->input->post('fampat'),
        'fam_no_pat' =>$this->input->post('famnopat')
            ];
            $this->db->where('id_antecedente',$this->input->post('idant'));
            $this->db->where('fk_id_historial',(int)$this->session->userdata('historial')[0]);
            return $this->db->update('medic.antecedente',$ant);
    }

}
