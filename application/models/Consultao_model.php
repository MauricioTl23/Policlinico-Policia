<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class consultao_model extends CI_Model {

    public function dato_odn(){
        $idh=$this->session->userdata('historial')[0];
        $tipo=$this->session->userdata('historial')[1];
        $idpac=$this->session->userdata('historial')[2];

        $query='SELECT * FROM medic.consulta_o c, medic.cie10 i, medic.odontograma o
        where c.fk_id_cie10=i.id_cie10
        and c.fk_id_odontograma=o.id_odonto
        and c.fk_id_historial=?';
        //$row=$query->row();
        $res=$this->db->query($query,array($idh));
        return $res->result_array();
    }

    public function update_odn()
    {
        $this->load->library('Edicion_segura');
        return $this->edicion_segura->guardar('consulta_o',function() { return $this->update_odn_datos(); });
    }

    private function update_odn_datos()
    {
        $odn=[
            'diagnostico' =>$this->input->post('diag2'),
            'tratamiento'=>$this->input->post('trata2'),
            'resumen_t'=>$this->input->post('resumen2'),
            'fk_id_odontograma' =>$this->input->post('idodonto2'),
            'fk_id_cie10' =>$this->input->post('cie102')
           ];
            $this->db->where('id_consulta_o',$this->input->post('idodn2'));
            $this->db->where('fk_id_historial',(int)$this->session->userdata('historial')[0]);
            return $this->db->update('medic.consulta_o',$odn);
    }

    public function storeodn(){

        $odn=[
            'diagnostico' =>$this->input->post('diag'),
            'tratamiento'=>$this->input->post('trata'),
            'resumen_t'=>$this->input->post('resumen'),
            'fk_id_odontograma' =>$this->input->post('idodonto'),
            'fk_id_cie10' =>$this->input->post('cie10'),
            'fk_id_medico'=>$this->session->userdata('idUs'),
            'fk_id_consulta_sv' =>$this->input->post('idsigno'),
            'lugar'=>$this->session->userdata('unidad'),
            'fk_id_historial'=>$this->session->userdata('historial')[0]
            ];
            return $this->db->insert('medic.consulta_o',$odn);
    }

    public function registro(){

    }

    public function imp_odn($fec){
        $idh=$this->session->userdata('historial')[0];

        $query="SELECT
        diagnostico ,  tratamiento ,  resumen_t ,  to_char(c.fecha,'YYYY-MM-DD HH24:MI') as fecha,  lugar,
        codigo,  descripcion,
        diente ,  detalle,
        talla,peso,temperatura, fc,pa,  fr,
        concat(grado,' ',nombre,' ',apellido_paterno,' ',apellido_materno) as medico
         FROM medic.consulta_o c, medic.cie10 i, medic.odontograma o,
        medic.consulta_signo_vital s, public.personal p
        where c.fk_id_cie10=i.id_cie10
        and c.fk_id_odontograma=o.id_odonto
        and c.fk_id_consulta_sv=s.id_signo
        and c.fk_id_medico=p.id
        and date(c.fecha)>=?
        and c.fk_id_historial=?";
        //$row=$query->row();
        $res=$this->db->query($query,array($fec,$idh));
        return $res->result_array();
    }

    /** Signos vitales de los últimos 30 días del historial abierto. */
    public function signos_recientes($idh){
        return $this->db->query("SELECT id_signo,sv.fecha,talla,peso,temperatura,fc,fr,pa
        FROM medic.consulta_signo_vital sv
        where date(sv.fecha) >= now() - '30 days'::interval and sv.fk_id_historial=? order by sv.fecha desc",array((int)$idh))->result();
    }
}
