<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bitacora_model extends CI_Model
{
    public function tablas() {
        return array('medic.paciente'=>'Pacientes particulares y estudiantes','medic.historial'=>'Apertura y tipo de historial',
            'medic.antecedente'=>'Antecedentes','medic.fisico'=>'Examen físico','medic.bucal'=>'Examen bucal',
            'medic.odontograma'=>'Odontograma','medic.consulta_signo_vital'=>'Signos vitales','medic.consulta_m'=>'Medicina general y pediatría',
            'medic.consulta_o'=>'Consultas odontológicas','medic.consulta_psi'=>'Consultas psicológicas','medic.historial_psi'=>'Evaluación psicológica',
            'medic.familiar'=>'Familiares de pacientes','medic.responsable'=>'Responsables','medic.cie10'=>'Catálogo CIE-10',
            'public.users'=>'Cuentas de usuario','public.personal'=>'Personal y asegurados','public.destino'=>'Unidad y destino',
            'public.domicilio'=>'Domicilios del personal','public.grupo_familiar'=>'Beneficiarios','public.emergencia'=>'Contactos de emergencia');
    }
    public function consultar($filters) {
        // Explicit timezone boundaries keep the building's calendar day independent of server settings.
        $where="fecha >= (?::date::timestamp AT TIME ZONE 'America/La_Paz') AND fecha < ((?::date+1)::timestamp AT TIME ZONE 'America/La_Paz')";
        $args=array($filters['desde'],$filters['hasta']);
        foreach(array('tabla'=>'tabla','operacion'=>'operacion','cuenta'=>"actor->>'cuenta'",'historial'=>'historial_referencia') as $key=>$column) {
            if ($filters[$key]!=='') { $where.=' AND '.$column.'=?';$args[]=$filters[$key]; }
        }
        $count=(int)$this->db->query('SELECT count(*) total FROM medic.bitacora WHERE '.$where,$args)->row_array()['total'];
        $pages=max(1,(int)ceil($count/50));$page=min((int)$filters['pagina'],$pages);$offset=($page-1)*50;
        $rows=$this->db->query("SELECT evento,to_char(fecha AT TIME ZONE 'America/La_Paz','DD/MM/YYYY HH24:MI:SS') fecha_local,
            actor,origen,solicitud,ruta,tabla,registro,historial_referencia,operacion,array_to_json(campos) campos
            FROM medic.bitacora WHERE ".$where.' ORDER BY fecha DESC,evento DESC LIMIT 50 OFFSET '.$offset,$args)->result_array();
        foreach($rows as &$row) { $row['actor']=json_decode($row['actor']?:'null',true);$row['campos']=json_decode($row['campos'],true); }unset($row);
        return array('eventos'=>$rows,'total'=>$count,'pagina'=>$page,'paginas'=>$pages);
    }
}
