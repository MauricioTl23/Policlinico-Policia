<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class odontograma_model extends CI_Model {

    public function datos_od(){
        $idh=$this->session->userdata('historial')[0];
        $query="SELECT
        id_odonto,diente,detalle,estado,
        case when superior='NORMAL' THEN 'white' when superior='REQUIERE' then 'red' when superior='REALIZADO' THEN 'blue' else 'white' end as sup,
        case when arriba='NORMAL' THEN 'white' when arriba='REQUIERE' then 'red' when arriba='REALIZADO' THEN 'blue' else 'white' end as ar,
        case when abajo='NORMAL' THEN 'white' when abajo='REQUIERE' then 'red' when abajo='REALIZADO' THEN 'blue' else 'white' end as ab,
        case when izquierda='NORMAL' THEN 'white' when izquierda='REQUIERE' then 'red' when izquierda='REALIZADO' THEN 'blue' else 'white' end as iz,
        case when derecha='NORMAL' THEN 'white' when derecha='REQUIERE' then 'red' when derecha='REALIZADO' THEN 'blue' else 'white' end as de
        from medic.odontograma where fk_id_historial=?";
        $resultado=$this->db->query($query,array($idh));
        return $resultado->result_array();
    }

    public function update_odonto()
    {
        $this->load->library('Edicion_segura');
        return $this->edicion_segura->guardar('odontograma',function() { return $this->update_odonto_datos(); });
    }

    private function update_odonto_datos()
    {
        $odonto=[
            'superior' =>strtoupper($this->input->post('centro')),
            'arriba' =>strtoupper($this->input->post('arriba')),
            'abajo' =>strtoupper($this->input->post('abajo')),
            'izquierda' =>strtoupper($this->input->post('izquierda')),
            'derecha' =>strtoupper($this->input->post('derecha')),
            'estado' =>strtoupper($this->input->post('estado'))
        ];
            $this->db->where('id_odonto',$this->input->post('idodont'));
            $this->db->where('fk_id_historial',(int)$this->session->userdata('historial')[0]);
            return $this->db->update('medic.odontograma',$odonto);
    }

    public function pieza($num){
        $idh=$this->session->userdata('historial')[0];
        $query="SELECT
        id_odonto,diente,detalle,
        case when estado IN ('CORONA NECESARIA','CORONA REALIZADA','EXTRACCION NECESARIA','EXTRACCION REALIZADA','ENDODONCIA NECESARIA','ENDODONCIA REALIZADA','SELLANTE REALIZADO','SELLANTE NECESARIO','PROTESIS TOTAL NECESARIA','PROTESIS TOTAL REALIZADA','PROTESIS FIJA REALIZADA I','PROTESIS FIJA REALIZADA F','PROTESIS REALIZADA','PROTESIS REMOVIBLE REALIZADA I','PROTESIS REMOVIBLE REALIZADA F','PROTESIS FIJA NECESARIA I','PROTESIS FIJA NECESARIA F','PROTESIS REMOVIBLE NECESARIA I','PROTESIS REMOVIBLE NECESARIA F','PROTESIS NECESARIA') THEN concat(estado,'.jpg') else '' end as estado,
        case when superior='NORMAL' THEN 'white' when superior='REQUIERE' then 'red' when superior='REALIZADO' THEN 'blue' else 'white' end as superior,
        case when arriba='NORMAL' THEN 'white' when arriba='REQUIERE' then 'red' when arriba='REALIZADO' THEN 'blue' else 'white' end as arriba,
        case when abajo='NORMAL' THEN 'white' when abajo='REQUIERE' then 'red' when abajo='REALIZADO' THEN 'blue' else 'white' end as abajo,
        case when izquierda='NORMAL' THEN 'white' when izquierda='REQUIERE' then 'red' when izquierda='REALIZADO' THEN 'blue' else 'white' end as izquierda,
        case when derecha='NORMAL' THEN 'white' when derecha='REQUIERE' then 'red' when derecha='REALIZADO' THEN 'blue' else 'white' end as derecha

        from medic.odontograma where diente=? and fk_id_historial=?";
        $resultado=$this->db->query($query,array($num,$idh));
        if($resultado->num_rows()>=1)
            $myObj=($resultado->result_array())[0];
        else
            $myObj=false;
        return $myObj;
    }


}
