<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class estadisticas_model extends CI_Model
{
    private function consultas()
    {
        return "SELECT fecha, fk_id_historial AS historial, fk_id_cie10 AS cie10, fk_id_medico AS profesional,
            CASE WHEN upper(trim(tipo))='MEDICINA GENERAL' THEN 'Medicina general'
                 WHEN upper(trim(tipo))='PEDIATRIA' THEN 'Pediatría' ELSE 'Otros registros médicos' END AS especialidad
            FROM medic.consulta_m
            UNION ALL SELECT fecha,fk_id_historial,fk_id_cie10,fk_id_medico,'Odontología' FROM medic.consulta_o
            UNION ALL SELECT fecha,fk_id_historial,fk_id_cie10,fk_id_medico,'Psicología' FROM medic.consulta_psi";
    }

    private function periodo($desde, $hasta, $sql, $extra = array())
    {
        $cte = 'WITH consultas AS ('.$this->consultas().'), periodo AS (
            SELECT * FROM consultas WHERE fecha >= ?::date AND fecha < (?::date + INTERVAL \'1 day\')) ';
        return $this->db->query($cte.$sql, array_merge(array($desde,$hasta),$extra));
    }

    public function primera_fecha()
    {
        $row=$this->db->query('SELECT min(fecha)::date AS fecha FROM ('.$this->consultas().') c')->row_array();
        return $row['fecha'] ?: null;
    }

    public function primera_actividad()
    {
        $row=$this->db->query('SELECT min(fecha)::date AS fecha FROM (
            SELECT fecha FROM ('.$this->consultas().') c
            UNION ALL SELECT fecha FROM medic.historial WHERE anulado_at IS NULL
            UNION ALL SELECT fecha FROM medic.consulta_signo_vital) actividad')->row_array();
        return $row['fecha'] ?: null;
    }

    public function resumen($desde, $hasta)
    {
        $data=array();
        $data['resumen']=$this->periodo($desde,$hasta,
            'SELECT count(*) AS consultas,count(DISTINCT historial) AS pacientes,count(DISTINCT fecha::date) AS dias_activos FROM periodo')->row_array();
        $data['registros']=$this->db->query("SELECT
            (SELECT count(*) FROM medic.historial WHERE anulado_at IS NULL AND fecha>=?::date AND fecha<(?::date+INTERVAL '1 day')) AS nuevos,
            (SELECT count(*) FROM medic.consulta_signo_vital WHERE fecha>=?::date AND fecha<(?::date+INTERVAL '1 day')) AS signos",
            array($desde,$hasta,$desde,$hasta))->row_array();
        $data['especialidades']=$this->periodo($desde,$hasta,
            'SELECT especialidad AS etiqueta,count(*) AS total FROM periodo GROUP BY especialidad ORDER BY total DESC,especialidad')->result_array();
        $data['tipos']=$this->periodo($desde,$hasta,
            "SELECT CASE h.tipo WHEN 'ASEGURADO' THEN 'Asegurados' WHEN 'BENEFICIARIO' THEN 'Beneficiarios'
                WHEN 'PARTICULAR' THEN 'Particulares' WHEN 'ESTUDIANTE' THEN 'Estudiantes' ELSE 'Sin clasificar' END AS etiqueta,
                count(DISTINCT c.historial) AS total FROM periodo c LEFT JOIN medic.historial h ON h.id_historial=c.historial
                GROUP BY etiqueta ORDER BY total DESC,etiqueta")->result_array();
        $data['diagnosticos']=$this->periodo($desde,$hasta,
            "SELECT coalesce(i.codigo,'Sin código') AS codigo,coalesce(i.descripcion,'Diagnóstico no vinculado') AS descripcion,
                count(*) AS total FROM periodo c LEFT JOIN medic.cie10 i ON i.id_cie10=c.cie10
                GROUP BY i.codigo,i.descripcion ORDER BY total DESC,codigo,descripcion LIMIT 8")->result_array();
        $data['profesionales']=$this->periodo($desde,$hasta,
            "SELECT c.profesional,coalesce(nullif(trim(concat_ws(' ',p.nombre,p.apellido_paterno,p.apellido_materno)),''),'Sin profesional vinculado') AS nombre,
                count(*) AS total,count(DISTINCT c.historial) AS pacientes
                FROM periodo c LEFT JOIN public.personal p ON p.id=c.profesional
                GROUP BY c.profesional,p.nombre,p.apellido_paterno,p.apellido_materno ORDER BY total DESC,nombre,c.profesional LIMIT 8")->result_array();
        $demografia=" , atendidos AS (SELECT DISTINCT historial FROM periodo), personas AS (
            SELECT a.historial,
                CASE WHEN h.tipo='ASEGURADO' THEN p.genero WHEN h.tipo='BENEFICIARIO' THEN f.genero ELSE m.genero END AS genero,
                CASE WHEN h.tipo='ASEGURADO' THEN p.fecha_nacimiento::date WHEN h.tipo='BENEFICIARIO' THEN f.fecha_nacimiento::date ELSE m.fecha_nacimiento END AS nacimiento
            FROM atendidos a LEFT JOIN medic.historial h ON h.id_historial=a.historial
            LEFT JOIN public.personal p ON h.tipo='ASEGURADO' AND p.id=h.fk_id_paciente
            LEFT JOIN public.grupo_familiar f ON h.tipo='BENEFICIARIO' AND f.id=h.fk_id_paciente
            LEFT JOIN medic.paciente m ON h.tipo IN ('PARTICULAR','ESTUDIANTE') AND m.id_paciente=h.fk_id_paciente
        ) ";
        $data['generos']=$this->periodo($desde,$hasta,$demografia.
            "SELECT CASE upper(trim(genero)) WHEN 'MASCULINO' THEN 'Masculino' WHEN 'FEMENINO' THEN 'Femenino' ELSE 'Sin especificar' END AS etiqueta,
                count(*) AS total FROM personas GROUP BY etiqueta ORDER BY total DESC,etiqueta")->result_array();
        $data['edades']=$this->periodo($desde,$hasta,$demografia.
            " , edades AS (SELECT CASE WHEN nacimiento IS NULL OR nacimiento>?::date THEN NULL ELSE extract(year FROM age(?::date,nacimiento)) END AS edad FROM personas)
            SELECT CASE WHEN edad BETWEEN 0 AND 5 THEN '0–5 años' WHEN edad BETWEEN 6 AND 11 THEN '6–11 años'
                WHEN edad BETWEEN 12 AND 17 THEN '12–17 años' WHEN edad BETWEEN 18 AND 39 THEN '18–39 años'
                WHEN edad BETWEEN 40 AND 59 THEN '40–59 años' WHEN edad>=60 THEN '60 años o más' ELSE 'Sin fecha válida' END AS etiqueta,
                count(*) AS total,CASE WHEN edad BETWEEN 0 AND 5 THEN 1 WHEN edad BETWEEN 6 AND 11 THEN 2
                WHEN edad BETWEEN 12 AND 17 THEN 3 WHEN edad BETWEEN 18 AND 39 THEN 4 WHEN edad BETWEEN 40 AND 59 THEN 5
                WHEN edad>=60 THEN 6 ELSE 7 END AS orden FROM edades GROUP BY etiqueta,orden ORDER BY orden",
            array($hasta,$hasta))->result_array();
        $start=new DateTimeImmutable($desde);$end=new DateTimeImmutable($hasta);
        $days=$start->diff($end)->days+1;
        $data['mensual']=$days>62;
        $unit=$data['mensual']?'month':'day';
        $data['tendencia']=$this->periodo($desde,$hasta,
            " , calendario AS (SELECT generate_series(date_trunc('$unit',?::date),date_trunc('$unit',?::date),INTERVAL '1 $unit') AS fecha)
            SELECT d.fecha::date AS fecha,count(c.fecha) AS total FROM calendario d LEFT JOIN periodo c ON date_trunc('$unit',c.fecha)=d.fecha
            GROUP BY d.fecha ORDER BY d.fecha",array($desde,$hasta))->result_array();
        $previousEnd=$start->modify('-1 day');$previousStart=$start->modify('-'.$days.' days');
        $data['anterior']=$this->periodo($previousStart->format('Y-m-d'),$previousEnd->format('Y-m-d'),
            'SELECT count(*) AS consultas FROM periodo')->row_array();
        $data['anterior_desde']=$previousStart->format('Y-m-d');$data['anterior_hasta']=$previousEnd->format('Y-m-d');
        return $data;
    }
}
