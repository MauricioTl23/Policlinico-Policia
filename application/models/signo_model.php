<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class signo_model extends CI_Model {

    public function store(){
        $signo= [
			'fk_id_historial'=> $this->input->post('idhist'),
			'talla'=>$this->input->post('talla'),
			'peso'=> $this->input->post('peso'),
			'temperatura'=>$this->input->post('tempt'),
			'fc'=>$this->input->post('fc'),
			'pa'=> $this->input->post('pa'),
			'fr'=>$this->input->post('fr')
        ];
		return $this->db->insert('medic.consulta_signo_vital',$signo);
	}

	public function storesigno(){
        $signo= [
			'fk_id_historial'=> $this->input->post('idhist'),
			'fecha'=>$this->input->post('fechac').' '.$this->input->post('horac').':00',
			'talla'=>$this->input->post('talla'),
			'peso'=> $this->input->post('peso'),
			'temperatura'=>$this->input->post('tempt'),
			'fc'=>$this->input->post('fc'),
			'pa'=> $this->input->post('pa'),
			'fr'=>$this->input->post('fr')
        ];
		return $this->db->insert('medic.consulta_signo_vital',$signo);
	}

	public function update()
    {
        $this->load->library('Edicion_segura');
        return $this->edicion_segura->guardar('consulta_signo_vital',function() { return $this->update_datos(); });
    }

    private function update_datos()
    {
		$id=$this->input->post('idsigno');
        $signo= [
			'talla'=>$this->input->post('talla'),
			'peso'=> $this->input->post('peso'),
			'temperatura'=>$this->input->post('tempt'),
			'fc'=>$this->input->post('fc'),
			'pa'=> $this->input->post('pa'),
			'fr'=>$this->input->post('fr')
		];
		$this->db->where('id_signo',$id);
		$this->db->where('fk_id_historial',(int)$this->session->userdata('historial')[0]);
            return $this->db->update('medic.consulta_signo_vital',$signo);
	}

	public function update_sig()
    {
        $this->load->library('Edicion_segura');
        return $this->edicion_segura->guardar('consulta_signo_vital',function() { return $this->update_sig_datos(); });
    }

    private function update_sig_datos()
    {
		$id=$this->input->post('idsigno3');
        $signo= [
			'talla'=>$this->input->post('talla3'),
			'peso'=> $this->input->post('peso3'),
			'temperatura'=>$this->input->post('temp3'),
			'fc'=>$this->input->post('fc3'),
			'pa'=> $this->input->post('pa3'),
			'fr'=>$this->input->post('fr3')
		];
		$this->db->where('id_signo',$id);
		$this->db->where('fk_id_historial',(int)$this->session->userdata('historial')[0]);
            return $this->db->update('medic.consulta_signo_vital',$signo);
    }



}
