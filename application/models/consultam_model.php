<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class consultam_model extends CI_Model {

    public function dato_med(){
        $idh=$this->session->userdata('historial')[0];
        $tipo=$this->session->userdata('historial')[1];
        $idpac=$this->session->userdata('historial')[2];

        $query="SELECT * FROM medic.consulta_m c, medic.cie10 i,medic.consulta_signo_vital sv
        where c.fk_id_cie10=i.id_cie10
        and c.fk_id_consulta_sv=sv.id_signo
        and c.tipo='MEDICINA GENERAL'
        and c.fk_id_historial=?";
        //$row=$query->row();
        $res=$this->db->query($query,array($idh));
        return $res->result_array();
    }


    public function dato_ped(){
        $idh=$this->session->userdata('historial')[0];
        $tipo=$this->session->userdata('historial')[1];
        $idpac=$this->session->userdata('historial')[2];

        $query="SELECT * FROM medic.consulta_m c, medic.cie10 i ,medic.consulta_signo_vital sv
        where c.fk_id_cie10=i.id_cie10
        and c.fk_id_consulta_sv=sv.id_signo
        and c.tipo='PEDIATRIA'
        and c.fk_id_historial=?";
        //$row=$query->row();
        $res=$this->db->query($query,array($idh));
        return $res->result_array();
    }

    public function update_med(){
        $med=[
            'subjetivo'=>$this->input->post('subjet2'),
            'objetivo' =>$this->input->post('objet2'),
            'tratamiento'=>$this->input->post('trata2'),
            'resumen'=>$this->input->post('resumen2'),
            'fk_id_cie10' =>$this->input->post('cie102'),
           ];
            $this->db->where('id_con_m',$this->input->post('idmed2'));
            $this->db->where('fk_id_historial',(int)$this->session->userdata('historial')[0]);
            return $this->db->update('medic.consulta_m',$med);
    }

    public function update_ped(){
        $med=[
            'subjetivo'=>$this->input->post('subjet2'),
            'objetivo' =>$this->input->post('objet2'),
            'tratamiento'=>$this->input->post('trata2'),
            'resumen'=>$this->input->post('resumen2'),
            'fk_id_cie10' =>$this->input->post('cie102'),
           ];
            $this->db->where('id_con_m',$this->input->post('idmed2'));
            $this->db->where('fk_id_historial',(int)$this->session->userdata('historial')[0]);
            return $this->db->update('medic.consulta_m',$med);
    }


    public function storem(){

        $med=[
            'tipo' =>'MEDICINA GENERAL',
            'subjetivo'=>$this->input->post('subjet'),
            'objetivo' =>$this->input->post('objet'),
            'tratamiento'=>$this->input->post('trata'),
            'resumen'=>$this->input->post('resumen'),
            'fk_id_medico'=>$this->session->userdata('idUs'),
            'fk_id_cie10' =>$this->input->post('cie10'),
            'fk_id_consulta_sv'=>$this->input->post('idsigno'),
            'lugar'=>$this->session->userdata('unidad'),
            'fk_id_historial'=>$this->session->userdata('historial')[0]

            ];
            return $this->db->insert('medic.consulta_m',$med);
    }

    public function storeped(){

        $med=[
            'tipo' =>'PEDIATRIA',
            'subjetivo'=>$this->input->post('subjet'),
            'objetivo' =>$this->input->post('objet'),
            'tratamiento'=>$this->input->post('trata'),
            'resumen'=>$this->input->post('resumen'),
            'fk_id_medico'=>$this->session->userdata('idUs'),
            'fk_id_cie10' =>$this->input->post('cie10'),
            'fk_id_consulta_sv'=>$this->input->post('idsigno'),
            'lugar'=>$this->session->userdata('unidad'),
            'fk_id_historial'=>$this->session->userdata('historial')[0]

            ];
            return $this->db->insert('medic.consulta_m',$med);
    }
    public function registro(){

    }

    public function imp_med($fec){
        $idh=$this->session->userdata('historial')[0];

        $query="SELECT concat(grado,' ',nombre,' ',apellido_paterno,' ',apellido_materno) as medico,
        talla,peso,  temperatura,  fc,  pa,  fr,to_char(s.fecha,'YYYY-MM-DD HH24:MI') as fecha,
          tipo,  subjetivo,  objetivo,  tratamiento,  resumen,  lugar,  codigo,  descripcion
          FROM medic.consulta_signo_vital s,medic.consulta_m c, medic.cie10 i,public.personal p
        where c.fk_id_cie10=i.id_cie10
        and c.fk_id_consulta_sv=s.id_signo
        and c.fk_id_medico=p.id
        and c.tipo='MEDICINA GENERAL'
        and c.fk_id_historial=?
        and date(s.fecha)>=?";
        //$row=$query->row();
        $res=$this->db->query($query,array($idh,$fec));
        return $res->result_array();
    }


    public function imp_ped($fec){
        $idh=$this->session->userdata('historial')[0];

        $query="SELECT concat(grado,' ',nombre,' ',apellido_paterno,' ',apellido_materno) as medico,
          talla,peso,  temperatura,  fc,  pa,  fr,to_char(s.fecha,'YYYY-MM-DD HH24:MI') as fecha,
            tipo,  subjetivo,  objetivo,  tratamiento,  resumen,  lugar,  codigo,  descripcion
        FROM medic.consulta_signo_vital s,medic.consulta_m c, medic.cie10 i,public.personal p
        where c.fk_id_cie10=i.id_cie10
        and c.fk_id_consulta_sv=s.id_signo
        and c.fk_id_medico=p.id
        and c.tipo='PEDIATRIA'
        and c.fk_id_historial=?
        and date(s.fecha)>=?";
        //$row=$query->row();
        $res=$this->db->query($query,array($idh,$fec));
        return $res->result_array();
    }
}
