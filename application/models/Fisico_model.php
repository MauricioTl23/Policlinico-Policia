<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class fisico_model extends CI_Model {

    public function dato_fisico(){
        $idh=$this->session->userdata('historial')[0];
        $tipo=$this->session->userdata('historial')[1];
        $idpac=$this->session->userdata('historial')[2];

        $this->db->where('fk_id_historial',$idh);
        $fisico=$this->db->get('medic.fisico');

        return $fisico->result_array()[0];
    }

    public function update_fis()
    {
        $this->load->library('Edicion_segura');
        return $this->edicion_segura->guardar('fisico',function() { return $this->update_fis_datos(); });
    }

    private function update_fis_datos()
    {
        $fis=[
            'general' =>$this->input->post('general'),
            'piel_anexo' =>$this->input->post('piel'),
            'cabeza_cuello' =>$this->input->post('cabeza'),
            'torax' =>$this->input->post('torax'),
            'pulmon' =>$this->input->post('pulmon'),
            'cardio' =>$this->input->post('cardio'),
            'abdomen' =>$this->input->post('abdomen'),
            'genitour' =>$this->input->post('genito'),
            'extremidad' =>$this->input->post('extrem'),
            'conciencia' =>$this->input->post('conciencia'),
            'otro' =>$this->input->post('otro')

            ];
            $this->db->where('id_fisico',$this->input->post('idfis'));
            $this->db->where('fk_id_historial',(int)$this->session->userdata('historial')[0]);
            return $this->db->update('medic.fisico',$fis);
    }

}
