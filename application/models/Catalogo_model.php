<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Listas de apoyo para los formularios clínicos. */
class catalogo_model extends CI_Model
{
    private static $cie10 = null;

    /** Diagnósticos CIE-10 (se consultan una sola vez por solicitud). */
    public function cie10()
    {
        if (self::$cie10 === null) {
            self::$cie10 = $this->db->query('SELECT id_cie10,descripcion FROM medic.cie10 ORDER BY id_cie10')->result_array();
        }
        return self::$cie10;
    }
    /** Piezas dentales del historial abierto. */
    public function piezas($idh)
    {
        return $this->db->query('SELECT id_odonto,diente FROM medic.odontograma WHERE fk_id_historial=? ORDER BY id_odonto',array((int)$idh))->result_array();
    }
}
