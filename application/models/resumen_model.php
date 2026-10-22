<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Cifras de la pantalla de inicio. */
class resumen_model extends CI_Model
{
    public function inicio()
    {
        $counts = $this->db->query("SELECT COUNT(*) AS total, COUNT(*) FILTER (WHERE tipo='ASEGURADO') AS asegurados, COUNT(*) FILTER (WHERE tipo='BENEFICIARIO') AS beneficiarios, COUNT(*) FILTER (WHERE tipo IN ('PARTICULAR','ESTUDIANTE')) AS particulares FROM medic.historial WHERE anulado_at IS NULL")->row_array();
        $today = $this->db->query("SELECT COUNT(DISTINCT fk_id_historial) AS total FROM medic.consulta_signo_vital WHERE fecha::date=CURRENT_DATE")->row_array();
        $visits = $this->db->query("SELECT d.day::date AS fecha, COUNT(DISTINCT v.fk_id_historial) AS total FROM generate_series(CURRENT_DATE-6,CURRENT_DATE,'1 day'::interval) d(day) LEFT JOIN medic.consulta_signo_vital v ON v.fecha::date=d.day::date GROUP BY d.day ORDER BY d.day")->result_array();
        return array('counts' => $counts, 'today' => $today, 'visits' => $visits);
    }
}
