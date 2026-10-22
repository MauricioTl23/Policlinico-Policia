<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Listas de pacientes paginadas y filtradas en el servidor, y búsqueda global. */
class directorio_model extends CI_Model
{
    const MAX_FILAS = 100;

    /** Texto de búsqueda sin tildes ni mayúsculas, para comparar igual en PHP y en SQL. */
    public static function plegar($texto)
    {
        return mb_strtolower(strtr((string)$texto, array('á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ü'=>'u','ñ'=>'n','Á'=>'a','É'=>'e','Í'=>'i','Ó'=>'o','Ú'=>'u','Ü'=>'u','Ñ'=>'n')), 'UTF-8');
    }
    private function sql_plegar($expresion)
    {
        return "lower(translate(".$expresion.",'áéíóúüñÁÉÍÓÚÜÑ','aeiouunAEIOUUN'))";
    }
    private function comodin($texto)
    {
        return '%'.str_replace(array('!','%','_'), array('!!','!%','!_'), self::plegar($texto)).'%';
    }

    /**
     * Configuración de cada lista: tabla de origen, condición, columnas visibles y su expresión de orden.
     * 'campos' alimenta la búsqueda por nombre, CI y número de historial.
     */
    private function lista($tipo)
    {
        $historial = "JOIN medic.historial h ON h.fk_id_paciente=%s AND %s AND h.anulado_at IS NULL";
        $listas = array(
            'asegurados' => array('desde' => 'public.personal p '.sprintf($historial,'p.id',"h.tipo='ASEGURADO'"),
                'campos' => array('h.codigo','p.ci','p.nombre','p.apellido_paterno','p.apellido_materno','p.grado'),
                'orden' => array('h.codigo','p.ci','p.grado','p.nombre','p.apellido_paterno','p.apellido_materno'),
                'columnas' => 'h.id_historial,h.codigo,p.ci,p.grado,p.nombre,p.apellido_paterno,p.apellido_materno'),
            'beneficiarios' => array('desde' => 'public.grupo_familiar p '.sprintf($historial,'p.id',"h.tipo='BENEFICIARIO'"),
                'campos' => array('h.codigo','p.ci','p.nombre','p.apellido_paterno','p.apellido_materno'),
                'orden' => array('h.codigo','p.ci','p.nombre','p.apellido_paterno','p.apellido_materno'),
                'columnas' => 'h.id_historial,h.codigo,p.ci,p.nombre,p.apellido_paterno,p.apellido_materno'),
            'particulares' => array('desde' => 'medic.paciente p '.sprintf($historial,'p.id_paciente',"h.tipo IN ('PARTICULAR','ESTUDIANTE')"),
                'campos' => array('h.codigo','p.ci','p.nombre','p.apellido_paterno','p.apellido_materno'),
                'orden' => array('h.codigo','p.ci','p.nombre','p.apellido_paterno','p.apellido_materno','h.tipo'),
                'columnas' => 'h.id_historial,h.codigo,p.ci,p.nombre,p.apellido_paterno,p.apellido_materno,h.tipo'),
            'pendientes_asegurados' => array('desde' => 'public.personal p',
                'donde' => "NOT EXISTS (SELECT 1 FROM medic.historial h1 WHERE h1.tipo='ASEGURADO' AND h1.fk_id_paciente=p.id)",
                'campos' => array('p.ci','p.nombre','p.apellido_paterno','p.apellido_materno','p.grado'),
                'orden' => array('p.ci','p.grado','p.nombre','p.apellido_paterno','p.apellido_materno'),
                'columnas' => 'p.id,p.ci,p.grado,p.nombre,p.apellido_paterno,p.apellido_materno'),
            'pendientes_beneficiarios' => array('desde' => 'public.grupo_familiar p',
                'donde' => "NOT EXISTS (SELECT 1 FROM medic.historial h1 WHERE h1.tipo='BENEFICIARIO' AND h1.fk_id_paciente=p.id)",
                'campos' => array('p.ci','p.nombre','p.apellido_paterno','p.apellido_materno'),
                'orden' => array('p.ci','p.nombre','p.apellido_paterno','p.apellido_materno'),
                'columnas' => 'p.id,p.ci,p.nombre,p.apellido_paterno,p.apellido_materno'),
        );
        return isset($listas[$tipo]) ? $listas[$tipo] : null;
    }
    public function tipos() { return array('asegurados','beneficiarios','particulares','pendientes_asegurados','pendientes_beneficiarios'); }

    /**
     * Respuesta para DataTables en modo servidor. $filas recibe cada registro y devuelve la fila ya escapada.
     * $pedido: draw, start, length, buscar, columna, direccion (ya validados por el controlador).
     */
    public function tabla($tipo, $pedido, callable $filas)
    {
        $cfg = $this->lista($tipo);
        if (!$cfg) { return null; }
        $donde = isset($cfg['donde']) ? $cfg['donde'] : 'TRUE';
        $total = (int)$this->db->query('SELECT count(*) c FROM '.$cfg['desde'].' WHERE '.$donde)->row()->c;
        $params = array(); $filtro = $donde;
        if ($pedido['buscar'] !== '') {
            $condiciones = array();
            foreach (preg_split('/\s+/u', trim($pedido['buscar'])) as $palabra) {
                $partes = array();
                foreach ($cfg['campos'] as $campo) { $partes[] = $this->sql_plegar($campo)." LIKE ? ESCAPE '!'"; $params[] = $this->comodin($palabra); }
                $condiciones[] = '('.implode(' OR ', $partes).')';
            }
            $filtro .= ' AND '.implode(' AND ', $condiciones);
        }
        $filtrados = (int)$this->db->query('SELECT count(*) c FROM '.$cfg['desde'].' WHERE '.$filtro, $params)->row()->c;
        $orden = isset($cfg['orden'][$pedido['columna']]) ? $cfg['orden'][$pedido['columna']] : $cfg['orden'][0];
        $dir = $pedido['direccion'] === 'desc' ? 'DESC' : 'ASC';
        $sql = 'SELECT '.$cfg['columnas'].' FROM '.$cfg['desde'].' WHERE '.$filtro.' ORDER BY '.$orden.' '.$dir.', '.$cfg['orden'][0].' ASC LIMIT '.(int)$pedido['length'].' OFFSET '.(int)$pedido['start'];
        $datos = array();
        foreach ($this->db->query($sql, $params)->result_array() as $row) { $datos[] = $filas($row); }
        return array('draw' => (int)$pedido['draw'], 'recordsTotal' => $total, 'recordsFiltered' => $filtrados, 'data' => $datos);
    }

    /** Pacientes con una atención registrada hoy, por tipo de historial. */
    public function hoy($tipo)
    {
        $fuentes = array(
            'asegurados' => array('public.personal p', 'p.id', "h.tipo='ASEGURADO'"),
            'beneficiarios' => array('public.grupo_familiar p', 'p.id', "h.tipo='BENEFICIARIO'"),
            'particulares' => array('medic.paciente p', 'p.id_paciente', "h.tipo IN ('PARTICULAR','ESTUDIANTE')"),
        );
        if (!isset($fuentes[$tipo])) { return array(); }
        list($tabla, $clave, $filtro) = $fuentes[$tipo];
        return $this->db->query("SELECT DISTINCT h.id_historial,h.codigo,p.ci,p.nombre,p.apellido_paterno,p.apellido_materno,h.tipo
            FROM ".$tabla." JOIN medic.historial h ON h.fk_id_paciente=".$clave." AND ".$filtro." AND h.anulado_at IS NULL
            JOIN medic.consulta_signo_vital v ON v.fk_id_historial=h.id_historial
            WHERE date(v.fecha)=current_date ORDER BY h.codigo")->result_array();
    }

    /** Búsqueda global: cualquier paciente con historial, por CI, nombre o código. */
    public function buscar($texto, $limite = 8)
    {
        $texto = trim($texto);
        if (mb_strlen($texto, 'UTF-8') < 2) { return array(); }
        $partes = preg_split('/\s+/u', $texto);
        $params = array(); $filtro = array();
        $armar = function ($campos) use ($partes, &$params) {
            $condiciones = array();
            foreach ($partes as $palabra) {
                $o = array();
                foreach ($campos as $campo) { $o[] = $this->sql_plegar($campo)." LIKE ? ESCAPE '!'"; $params[] = $this->comodin($palabra); }
                $condiciones[] = '('.implode(' OR ', $o).')';
            }
            return implode(' AND ', $condiciones);
        };
        $consultas = array(
            "SELECT h.id_historial,h.codigo,h.tipo,p.ci,p.nombre,p.apellido_paterno,p.apellido_materno FROM public.personal p JOIN medic.historial h ON h.tipo='ASEGURADO' AND h.fk_id_paciente=p.id AND h.anulado_at IS NULL WHERE ".$armar(array('h.codigo','p.ci','p.nombre','p.apellido_paterno','p.apellido_materno')),
            "SELECT h.id_historial,h.codigo,h.tipo,p.ci,p.nombre,p.apellido_paterno,p.apellido_materno FROM public.grupo_familiar p JOIN medic.historial h ON h.tipo='BENEFICIARIO' AND h.fk_id_paciente=p.id AND h.anulado_at IS NULL WHERE ".$armar(array('h.codigo','p.ci','p.nombre','p.apellido_paterno','p.apellido_materno')),
            "SELECT h.id_historial,h.codigo,h.tipo,p.ci,p.nombre,p.apellido_paterno,p.apellido_materno FROM medic.paciente p JOIN medic.historial h ON h.tipo IN ('PARTICULAR','ESTUDIANTE') AND h.fk_id_paciente=p.id_paciente AND h.anulado_at IS NULL WHERE ".$armar(array('h.codigo','p.ci','p.nombre','p.apellido_paterno','p.apellido_materno')),
        );
        $exacto = $this->db->escape(mb_strtoupper($texto, 'UTF-8'));
        $sql = 'SELECT * FROM ('.implode(' UNION ALL ', $consultas).') r ORDER BY (upper(btrim(coalesce(r.ci,\'\')))='.$exacto.' OR upper(r.codigo)='.$exacto.') DESC, r.apellido_paterno, r.nombre LIMIT '.(int)$limite;
        return $this->db->query($sql, $params)->result_array();
    }
}
