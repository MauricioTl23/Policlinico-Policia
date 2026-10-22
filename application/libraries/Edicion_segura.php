<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Control optimista por sección del historial. Las versiones se capturan ANTES de leer los formularios. */
class Edicion_segura
{
    private $app;
    public function __construct() { $this->app =& get_instance(); }

    private function secciones($h)
    {
        $id=(int)$h[0];$persona=(int)$h[2];$result=array();
        foreach(array('antecedente'=>'id_antecedente','bucal'=>'id_bucal','fisico'=>'id_fisico','responsable'=>'id_responsable',
            'consulta_m'=>'id_con_m','consulta_o'=>'id_consulta_o','consulta_psi'=>'id_cons_psi',
            'historial_psi'=>'id_psicologia','odontograma'=>'id_odonto','consulta_signo_vital'=>'id_signo') as $table=>$pk) {
            $result[$table]=array(array('medic.'.$table,$pk,'fk_id_historial=?',array($id)));
        }
        $result['identidad']=array(array('medic.historial','id_historial','id_historial=?',array($id)));
        if (in_array($h[1],array('PARTICULAR','ESTUDIANTE'),true)) {
            $result['identidad'][]=array('medic.paciente','id_paciente','id_paciente=?',array($persona));
            $result['familiar']=array(array('medic.familiar','id_familiar','fk_id_paciente=?',array($persona)));
        } elseif ($h[1]==='ASEGURADO') {
            $result['identidad'][]=array('public.personal','id','id=?',array($persona));
            $result['identidad'][]=array('public.domicilio','id','personal_id=?',array($persona));
            $result['identidad'][]=array('public.emergencia','id','personal_id=?',array($persona));
        } else {
            $result['identidad'][]=array('public.grupo_familiar','id','id=?',array($persona));
        }
        return $result;
    }

    private function firmas($h,$only=null)
    {
        $queries=array();$params=array();
        foreach($this->secciones($h) as $section=>$parts) {
            if ($only!==null && $section!==$only) { continue; }
            $rows=array();
            foreach($parts as $p) {
                list($table,$pk,$where,$values)=$p;
                // xmin cambia con cada transacción que actualiza una fila, también fuera de la aplicación.
                // Solo viaja una firma opaca: no se envían los valores clínicos ni los IDs de transacción.
                $rows[]="SELECT '".$table.":'||".$pk."::text||':'||xmin::text version FROM ".$table.' WHERE '.$where;
                $params=array_merge($params,$values);
            }
            $queries[]="SELECT '".$section."' section,md5(COALESCE(string_agg(version,'|' ORDER BY version),'')) revision FROM (".implode(' UNION ALL ',$rows).') filas';
        }
        $query=$this->app->db->query(implode(' UNION ALL ',$queries),$params);
        if (!$query) { throw new RuntimeException('No se pudo comprobar la versión del registro.'); }
        poli_contexto_historial();$secret=(string)$this->app->session->userdata('contexto_historial_clave');$result=array();
        foreach($query->result_array() as $row) {
            $result[$row['section']]=hash_hmac('sha256',(int)$h[0].':'.$row['section'].':'.$row['revision'],$secret);
        }
        return $result;
    }

    public function versiones()
    {
        $h=$this->app->session->userdata('historial');
        if (!is_array($h) || empty($h[0])) { return ''; }
        return json_encode(array('h'=>(int)$h[0],'v'=>$this->firmas($h)),JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
    }

    private function conflicto($section)
    {
        $message='Otra persona o pestaña modificó estos datos después de que abriste el formulario. Tu edición no se guardó y se conservan los cambios ya registrados. Copia lo que necesites conservar, vuelve a abrir esta sección y revisa la versión actual antes de editarla.';
        $this->app->output->set_header('Cache-Control: no-store, private');
        if ($this->app->input->is_ajax_request()) {
            $this->app->output->set_status_header(409)->set_content_type('application/json')
                ->set_output(json_encode(array('error'=>'edicion_desactualizada','message'=>$message),JSON_UNESCAPED_UNICODE));
            $this->app->output->_display();exit;
        }
        $this->app->load->library('validacion_entrada');
        $route=strtolower($this->app->router->class.'/'.$this->app->router->method);
        $profiles=$this->app->validacion_entrada->perfiles();$lines=array();
        foreach(($profiles[$route]['fields']??array()) as $key=>$rule) {
            $value=$this->app->input->post($key);
            if (($rule['type']??'')!=='id' && is_string($value) && $value!=='') { $lines[]=($rule['label']??$key).": ".$value; }
        }
        $h=$this->app->session->userdata('historial');
        $this->app->output->set_status_header(409)->set_content_type('text/html');
        $this->app->load->view('edicion_conflicto',array('message'=>$message,'draft'=>implode("\n\n",$lines),
            'return_url'=>poli_historial_url('Menu/datosPaciente/'.(int)($h[0]??0))));
        $this->app->output->_display();exit;
    }

    /** La comprobación y el guardado comparten transacción y bloqueos, evitando la carrera entre ambos. */
    public function guardar($section,$operation)
    {
        $h=$this->app->session->userdata('historial');$raw=$this->app->input->post('poli_edicion');
        $versions=is_string($raw)&&strlen($raw)<=8192?json_decode($raw,true):null;
        if (!is_array($h) || !is_array($versions) || ($versions['h']??null)!==(int)$h[0]
            || !is_string($versions['v'][$section]??null) || !preg_match('/^[a-f0-9]{64}$/D',$versions['v'][$section])) { $this->conflicto($section); }
        $db=$this->app->db;$db->trans_begin();
        try {
            if ($section==='identidad') {
                // Mismo orden que las transacciones de registro/edición existentes, antes de bloquear filas.
                if (!$db->query('LOCK TABLE medic.historial,medic.paciente IN SHARE ROW EXCLUSIVE MODE')
                    || !$db->query('LOCK TABLE public.personal,public.grupo_familiar,public.domicilio,public.emergencia IN SHARE ROW EXCLUSIVE MODE')) {
                    throw new RuntimeException('No se pudo proteger la edición.');
                }
            }
            $root=$db->query('SELECT tipo,fk_id_paciente,anulado_at FROM medic.historial WHERE id_historial=? FOR UPDATE',array((int)$h[0]));
            if (!$root) { throw new RuntimeException('No se pudo proteger el historial.'); }
            $row=$root->row_array();
            if (!$row || $row['anulado_at']!==null || $row['tipo']!==$h[1] || (int)$row['fk_id_paciente']!==(int)$h[2]) {
                $db->trans_rollback();$this->conflicto($section);
            }
            $sections=$this->secciones($h);
            if (!isset($sections[$section])) { $db->trans_rollback();$this->conflicto($section); }
            if ($section==='familiar') {
                // La FK de nuevas filas también respeta este bloqueo y evita inserciones entre comprobar y guardar.
                if (!$db->query('SELECT id_paciente FROM medic.paciente WHERE id_paciente=? FOR UPDATE',array((int)$h[2]))) {
                    throw new RuntimeException('No se pudo proteger el registro familiar.');
                }
            }
            foreach($sections[$section] as $part) {
                list($table,$pk,$where,$params)=$part;
                if (!$db->query('SELECT '.$pk.' FROM '.$table.' WHERE '.$where.' ORDER BY '.$pk.' FOR UPDATE',$params)) {
                    throw new RuntimeException('No se pudo proteger el registro.');
                }
            }
            $actual=$this->firmas($h,$section);
            if (!hash_equals($actual[$section],$versions['v'][$section])) { $db->trans_rollback();$this->conflicto($section); }
            $result=$operation();
            if ($result===false || (is_array($result)&&isset($result[0])&&$result[0]===false) || !$db->trans_status()) { $db->trans_rollback(); }
            else { $db->trans_commit(); }
            return $result;
        } catch (Throwable $error) {
            $db->trans_rollback();throw $error;
        }
    }
}
