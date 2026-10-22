<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class hpsicologia_model extends CI_Model {

    public function dato_hpsi(){
        $idh=$this->session->userdata('historial')[0];
        $tipo=$this->session->userdata('historial')[1];
        $idpac=$this->session->userdata('historial')[2];


        $this->db->where('fk_id_historial',$idh);
        $familiar=$this->db->get('medic.historial_psi');

        return $familiar->result_array();
    }

    public function dato_hp($id){

        $this->db->where('id_psicologia',$id);
        $familiar=$this->db->get('medic.historial_psi');

        return $familiar->result_array()[0];
    }

    public function update_hpsi()
    {
        $this->load->library('Edicion_segura');
        return $this->edicion_segura->guardar('historial_psi',function() { return $this->update_hpsi_datos(); });
    }

    private function update_hpsi_datos()
    {

        $psi=[
            'resumen' =>$this->input->post('resumen2'),
            'valorado' =>$this->input->post('valorado2'),
            'iq' =>$this->input->post('iq2'),
            'depresion' =>$this->input->post('depre2'),
            'ansiedad' =>$this->input->post('ansie2'),
            'personalidad' =>$this->input->post('person2'),
            'habilidad_soc' =>$this->input->post('hsocial2'),
            'conducta' =>$this->input->post('conducta2'),
            'preliminar' =>$this->input->post('prelim2'),
            'recomendacion' =>$this->input->post('recomen2')
            ];
            $this->db->where('id_psicologia',$this->input->post('idhpsi'));
            $this->db->where('fk_id_historial',(int)$this->session->userdata('historial')[0]);
            return $this->db->update('medic.historial_psi',$psi);
    }

    public function store(){

        $psi=[
            'resumen' =>$this->input->post('resumen'),
            'valorado' =>$this->input->post('valorado'),
            'iq' =>$this->input->post('iq'),
            'depresion' =>$this->input->post('depre'),
            'ansiedad' =>$this->input->post('ansie'),
            'personalidad' =>$this->input->post('person'),
            'habilidad_soc' =>$this->input->post('hsocial'),
            'conducta' =>$this->input->post('conducta'),
            'preliminar' =>$this->input->post('prelim'),
            'recomendacion' =>$this->input->post('recomen'),
            'fk_id_historial' => $this->session->userdata('historial')[0]
            ];
            return $this->db->insert('medic.historial_psi',$psi);
    }
}
