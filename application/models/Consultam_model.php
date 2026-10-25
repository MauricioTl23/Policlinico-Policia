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

    public function update_med()
    {
        $this->load->library('Edicion_segura');
        return $this->edicion_segura->guardar('consulta_m',function() { return $this->update_med_datos(); });
    }

    private function update_med_datos()
    {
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

    public function update_ped()
    {
        $this->load->library('Edicion_segura');
        return $this->edicion_segura->guardar('consulta_m',function() { return $this->update_ped_datos(); });
    }

    private function update_ped_datos()
    {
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

    /** Signos vitales de los últimos 30 días que aún no tienen consulta de medicina. */
    public function pendientes_medicina($idh){
        return $this->db->query("SELECT id_signo,sv.fecha,talla,peso,temperatura,fc,fr,pa
        FROM medic.consulta_signo_vital sv left join medic.consulta_m m on (sv.id_signo= m.fk_id_consulta_sv)
        where m.fk_id_consulta_sv is null and date(sv.fecha)>= now() - '30 days'::interval
         and sv.fk_id_historial=?",array((int)$idh))->result();
    }
    /** Signos vitales de hoy que aún no tienen consulta de pediatría. */
    public function pendientes_pediatria($idh){
        return $this->db->query('SELECT id_signo,sv.fecha,talla,peso,temperatura,fc,fr,pa
        FROM medic.consulta_signo_vital sv left join medic.consulta_m m on (sv.id_signo= m.fk_id_consulta_sv)
        where m.fk_id_consulta_sv is null and date(sv.fecha)=DATE(now()) and
          sv.fk_id_historial=?',array((int)$idh))->result();
    }
}
