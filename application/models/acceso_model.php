<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Registro de accesos y bloqueo temporal ante intentos fallidos repetidos. */
class acceso_model extends CI_Model
{
    const VENTANA_MINUTOS = 15;
    const LIMITE_CUENTA_IP = 5;   // misma cuenta desde el mismo equipo
    const LIMITE_CUENTA = 15;     // misma cuenta desde cualquier equipo
    const LIMITE_IP = 40;         // cualquier cuenta desde el mismo equipo
    const CONSERVAR_DIAS = 400;
    const CONSERVAR_LOGS_DIAS = 90;

    public function normalizar($cuenta)
    {
        $cuenta = is_string($cuenta) ? preg_replace('/[\x00-\x1F\x7F]/u', '', trim($cuenta)) : '';
        return mb_substr(mb_strtolower((string)$cuenta, 'UTF-8'), 0, 255, 'UTF-8');
    }

    /** Segundos que faltan para poder intentar de nuevo; 0 si no hay bloqueo. */
    public function espera($cuenta, $ip)
    {
        $scopes = array(
            array('cuenta_texto=? AND ip=?', array($cuenta, $ip), self::LIMITE_CUENTA_IP, true),
            array('cuenta_texto=?', array($cuenta), self::LIMITE_CUENTA, true),
            array('ip=?', array($ip), self::LIMITE_IP, false),
        );
        $wait = 0;
        foreach ($scopes as $scope) {
            list($where, $params, $limit, $resets) = $scope;
            $sql = "SELECT EXTRACT(EPOCH FROM (a.fecha + interval '".self::VENTANA_MINUTOS." minutes' - now())) AS espera
                FROM public.accesos a WHERE a.resultado='fallido' AND ".$where."
                AND a.fecha > now() - interval '".self::VENTANA_MINUTOS." minutes'
                AND NOT EXISTS (SELECT 1 FROM public.accesos d WHERE d.resultado='desbloqueado' AND d.cuenta_texto=a.cuenta_texto AND d.fecha>a.fecha)";
            if ($resets) {
                // Un ingreso correcto de esa cuenta reinicia su conteo de fallos.
                $sql .= " AND a.fecha > COALESCE((SELECT max(fecha) FROM public.accesos WHERE resultado='correcto' AND cuenta_texto=?),'-infinity'::timestamptz)";
                $params[] = $cuenta;
            }
            $sql .= ' ORDER BY a.fecha DESC OFFSET '.($limit - 1).' LIMIT 1';
            $row = $this->db->query($sql, $params)->row_array();
            if ($row) { $wait = max($wait, (int)ceil((float)$row['espera'])); }
        }
        return max(0, $wait);
    }

    /** Segundos de bloqueo vigentes para una cuenta desde cualquier equipo; 0 si no está bloqueada. */
    public function bloqueo_cuenta($cuenta)
    {
        $espera = $this->espera($cuenta, '-');
        $ips = $this->db->query("SELECT DISTINCT ip FROM public.accesos WHERE cuenta_texto=? AND resultado IN ('fallido','bloqueado')
            AND fecha > now() - interval '".self::VENTANA_MINUTOS." minutes'", array($cuenta))->result_array();
        foreach ($ips as $row) { $espera = max($espera, $this->espera($cuenta, $row['ip'])); }
        return $espera;
    }
    /** El administrador levanta el bloqueo: los fallos anteriores dejan de contar. */
    public function desbloquear($cuenta, $cuentaId, $detalle)
    {
        $this->registrar($cuenta, 'desbloqueado', $cuentaId, $detalle);
    }

    public function registrar($cuenta, $resultado, $cuentaId = null, $detalle = null)
    {
        $agent = (string)$this->input->user_agent();
        $this->db->query('INSERT INTO public.accesos (cuenta_texto,cuenta_id,ip,resultado,navegador,detalle) VALUES (?,?,?,?,?,?)',
            array($cuenta, $cuentaId, mb_substr((string)$this->input->ip_address(), 0, 45), $resultado,
                $agent === '' ? null : mb_substr(preg_replace('/[\x00-\x1F\x7F]/u', '', $agent), 0, 200, 'UTF-8'),
                $detalle === null ? null : mb_substr((string)$detalle, 0, 200, 'UTF-8')));
    }

    /** Depura registros antiguos de accesos y de errores del servidor. */
    public function mantenimiento()
    {
        $this->db->query("DELETE FROM public.accesos WHERE fecha < now() - interval '".self::CONSERVAR_DIAS." days'");
        $limit = time() - self::CONSERVAR_LOGS_DIAS * 86400;
        foreach (glob(APPPATH.'logs/log-*.php') ?: array() as $file) {
            if (is_file($file) && filemtime($file) < $limit) { @unlink($file); }
        }
    }

    public function consultar($filters)
    {
        $where = array('a.fecha >= ?::date', "a.fecha < (?::date + interval '1 day')");
        $params = array($filters['desde'], $filters['hasta']);
        if ($filters['resultado'] !== '') { $where[] = 'a.resultado=?'; $params[] = $filters['resultado']; }
        if ($filters['cuenta'] !== '') {
            $where[] = "a.cuenta_texto LIKE ? ESCAPE '!'";
            $params[] = '%'.str_replace(array('!', '%', '_'), array('!!', '!%', '!_'), mb_strtolower($filters['cuenta'], 'UTF-8')).'%';
        }
        $condition = implode(' AND ', $where);
        $total = (int)$this->db->query("SELECT count(*) c FROM public.accesos a WHERE ".$condition, $params)->row()->c;
        $perPage = 50;
        $pages = max(1, (int)ceil($total / $perPage));
        $page = min((int)$filters['pagina'], $pages);
        $rows = $this->db->query("SELECT a.id,to_char(a.fecha AT TIME ZONE 'America/La_Paz','DD/MM/YYYY HH24:MI:SS') AS fecha_local,
            a.cuenta_texto,a.cuenta_id,a.ip,a.resultado,a.navegador,a.detalle FROM public.accesos a WHERE ".$condition."
            ORDER BY a.fecha DESC,a.id DESC LIMIT ".$perPage.' OFFSET '.(($page - 1) * $perPage), $params)->result_array();
        return array('eventos' => $rows, 'total' => $total, 'pagina' => $page, 'paginas' => $pages);
    }
}
