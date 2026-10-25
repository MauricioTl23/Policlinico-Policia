<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class paciente_model extends CI_Model {

	public function infoPac(){
		$idh=$this->session->userdata('historial')[0];
		$htipo=$this->session->userdata('historial')[1];
		$idpac=$this->session->userdata('historial')[2];
		if($htipo=='PARTICULAR' || $htipo=='ESTUDIANTE')
		{
			$query="SELECT h.codigo,date(fecha) as fecha ,h.tipo,p.ci,p.nombre,p.apellido_paterno,
			p.apellido_materno,p.genero,p.estado_civil,p.lugar_nacimiento,p.fecha_nacimiento,
			p.telefono,p.celular,p.direccion,p.profesion,p.grupo_sanguineo,p.lugar,'' as grado
			,age(p.fecha_nacimiento) as edad
			FROM medic.historial h,medic.paciente p
			where h.fk_id_paciente = p.id_paciente and h.tipo=?
			and p.id_paciente=?";
			$paciente=$this->db->query($query,array($htipo,$idpac));
			return $paciente->result_array()[0];

		}
		elseif($htipo=='ASEGURADO')
		{
			$query="SELECT h.codigo,date(fecha) as fecha,h.tipo,p.id,apellido_paterno,
			 apellido_materno,
  			 nombre,
  			 genero,
  			 grado,
  			 lugar_nacimiento,
  			 fecha_nacimiento,
  		     ci,
  			 estado_civil,
  			 profesion,
  			 telefono,
  			 celular,
  			 grupo_sanguineo,
			   'INTERNO' as lugar,
			   direccion,age(fecha_nacimiento) as edad
			FROM medic.historial h JOIN public.personal p ON h.fk_id_paciente=p.id LEFT JOIN LATERAL (SELECT direccion FROM public.domicilio WHERE personal_id=p.id ORDER BY id DESC LIMIT 1) d ON true
			where h.tipo=?
			and p.id=?";
						$paciente=$this->db->query($query,array($htipo,$idpac));
			return $paciente->result_array()[0];
		}
		elseif($htipo=='BENEFICIARIO')
		{
			$query="SELECT h.codigo,date(fecha) as fecha,h.tipo,
			   p.id,apellido_paterno,
			  apellido_materno,
			  nombre,
			  genero,
			  '' as grado,
			  lugar_nacimiento,
			  fecha_nacimiento,
			  ci,
			  '' as estado_civil,
			  ocupacion as profesion,
			  telefono,
			  '' as celular,
			  grupo_sanguineo,
			   'INTERNO' as lugar,
			  direccion ,age(fecha_nacimiento) as edad
			  FROM medic.historial h, public.grupo_familiar p
			where h.fk_id_paciente = p.id and h.tipo=?
			and p.id=?";
				$paciente=$this->db->query($query,array($htipo,$idpac));
			return $paciente->result_array()[0];
		}
		else
			return '';
	}
    private function transaccion($operation)
    {
        $debug=$this->db->db_debug;$this->db->db_debug=false;
        $this->db->trans_begin();
        try {
            $this->db->query('LOCK TABLE medic.historial,medic.paciente IN SHARE ROW EXCLUSIVE MODE');
            $ok=$operation();
            if (!$ok || !$this->db->trans_status()) { $this->db->trans_rollback();return false; }
            $this->db->trans_commit();return true;
        } catch (Throwable $error) {
            $this->db->trans_rollback();log_message('error','Registro clínico revertido.');return false;
        } finally { $this->db->db_debug=$debug; }
    }
    private function crear_historial($id,$tipo,$nombre,$apellido)
    {
        $category=in_array($tipo,array('PARTICULAR','ESTUDIANTE'),true)?'PACIENTE':$tipo;
        $existing=$this->db->query("SELECT id_historial FROM medic.historial WHERE fk_id_paciente=? AND (CASE WHEN tipo IN ('PARTICULAR','ESTUDIANTE') THEN 'PACIENTE' ELSE tipo END)=?",array($id,$category))->row_array();
        if ($existing) { return true; }
        $prefix=mb_substr(mb_strtoupper(trim($apellido?:$nombre)?:'P','UTF-8'),0,1,'UTF-8');
        $next=$this->db->query("SELECT COALESCE(MAX(CASE WHEN substring(codigo from 2) ~ '^[0-9]+$' THEN substring(codigo from 2)::numeric END),0)+1 numero FROM medic.historial WHERE left(codigo,1)=?",array($prefix))->row_array();
        $result=$this->db->query('INSERT INTO medic.historial(codigo,tipo,fk_id_paciente) VALUES (?,?,?) RETURNING id_historial',array($prefix.$next['numero'],$tipo,$id));
        if (!$result) { return false; }$history=$result->row_array()['id_historial'];
        if (!$this->creardatos($history)) { return false; }
        if ($tipo!=='ASEGURADO') { $this->db->insert('medic.responsable',array('fk_id_historial'=>$history)); }
        return $this->db->trans_status();
    }
    private function registrar_existente($id,$tipo,$table)
    {
        return $this->transaccion(function()use($id,$tipo,$table){
            $result=$this->db->query('SELECT nombre,apellido_paterno FROM '.$table.' WHERE id=? FOR KEY SHARE',array($id));
            if (!$result||!$result->num_rows()) { return false; }$person=$result->row_array();
            return $this->crear_historial($id,$tipo,$person['nombre'],$person['apellido_paterno']);
        });
    }
    public function storeAsegurado($id) { return $this->registrar_existente($id,'ASEGURADO','public.personal'); }
    public function storeBeneficiario($id) { return $this->registrar_existente($id,'BENEFICIARIO','public.grupo_familiar'); }
    private function texto($value,$upper=false)
    {
        $value=trim((string)$value);
        if ($value==='') { return null; }
        return $upper?mb_strtoupper($value,'UTF-8'):$value;
    }
    private function codigo_historial($id,$tipo)
    {
        $row=$this->db->query('SELECT codigo FROM medic.historial WHERE fk_id_paciente=? AND tipo=?',array($id,$tipo))->row_array();
        return $row?$row['codigo']:'';
    }
    public function grados()
    {
        return array_column($this->db->query('SELECT descripcion FROM public.grado GROUP BY descripcion ORDER BY min(id)')->result_array(),'descripcion');
    }
    public function persona_por_id($id)
    {
        return $this->db->query('SELECT id,ci,grado,nombre,apellido_paterno,apellido_materno FROM public.personal WHERE id=?',array((int)$id))->row_array();
    }
    public function buscar_titular($term)
    {
        $term=trim($term);
        if (mb_strlen($term,'UTF-8')<3) { return array(); }
        $like='%'.$this->db->escape_like_str(mb_strtoupper($term,'UTF-8')).'%';
        return $this->db->query("SELECT id,ci,grado,nombre,apellido_paterno,apellido_materno FROM public.personal
            WHERE upper(btrim(ci))=upper(btrim(?)) OR upper(concat_ws(' ',nombre,apellido_paterno,apellido_materno)) LIKE ?
            ORDER BY apellido_paterno,nombre LIMIT 15",array($term,$like))->result_array();
    }
    private function ci_en_uso($ci,$excluirTipo='',$excluirId=0)
    {
        $person=$this->db->query("SELECT id,nombre,apellido_paterno FROM public.personal WHERE upper(btrim(ci))=? AND NOT (?='asegurado' AND id=?) ORDER BY id LIMIT 1",array($ci,$excluirTipo,(int)$excluirId))->row_array();
        if ($person) { return array('asegurado',$person); }
        $relative=$this->db->query("SELECT id,nombre,apellido_paterno FROM public.grupo_familiar WHERE upper(btrim(ci))=? AND NOT (?='beneficiario' AND id=?) ORDER BY id LIMIT 1",array($ci,$excluirTipo,(int)$excluirId))->row_array();
        if ($relative) { return array('beneficiario',$relative); }
        $patient=$this->db->query("SELECT id_paciente id,nombre,apellido_paterno FROM medic.paciente WHERE upper(btrim(ci))=? ORDER BY id_paciente LIMIT 1",array($ci))->row_array();
        return $patient?array('particular',$patient):null;
    }
    /** Registra al funcionario y abre su historial en una sola operación. Devuelve array(ok, mensaje). */
    public function altaAsegurado($d)
    {
        $result=array(false,'No se pudo registrar al asegurado. No se guardaron cambios.');
        $this->transaccion(function()use($d,&$result){
            $this->db->query('LOCK TABLE public.personal,public.grupo_familiar,public.domicilio,public.emergencia IN SHARE ROW EXCLUSIVE MODE');
            $used=$this->ci_en_uso($d['ci']);
            if ($used) {
                $result=array(false,$used[0]==='asegurado'
                    ?'Ese CI ya está registrado como personal. Búscalo con «Abrir historial de personal ya registrado» en la lista de asegurados.'
                    :'Ese CI ya pertenece a otro paciente registrado. Verifica el número antes de continuar.');
                return false;
            }
            $now=date('Y-m-d H:i:s');
            if (!$this->db->insert('public.personal',array('formulario'=>'CONSULTORIO','numero_escalafon'=>'SIN REGISTRO',
                'apellido_paterno'=>$this->texto($d['paterno']),'apellido_materno'=>$this->texto($d['materno']),'nombre'=>$d['nombre'],
                'genero'=>$d['genero'],'grado'=>$this->texto($d['grado']),'lugar_nacimiento'=>$this->texto($d['lugarnac'],true)?:'SIN REGISTRO',
                'fecha_nacimiento'=>$d['fechanac'],'ci'=>$d['ci'],'serie'=>'SIN REGISTRO','seccion'=>'SIN REGISTRO','estado_civil'=>$d['civil'],
                'profesion'=>$this->texto($d['profesion'],true),'telefono'=>$this->texto($d['telefono']),'celular'=>$this->texto($d['celular']),
                'grupo_sanguineo'=>$this->texto($d['sangre']),'estado'=>'ACTIVO','created_at'=>$now,'updated_at'=>$now))) { return false; }
            $id=(int)$this->db->insert_id('public.personal_id_seq');
            if ($this->texto($d['direc'])!==null && !$this->db->insert('public.domicilio',array('direccion'=>$this->texto($d['direc'],true),
                'zona'=>'SIN REGISTRO','personal_id'=>$id,'created_at'=>$now,'updated_at'=>$now))) { return false; }
            if ($this->texto($d['contacto'])!==null && !$this->db->insert('public.emergencia',array('nombre_completo'=>$d['contacto'],
                'parentesco'=>$this->texto($d['contacto_parentesco'],true),'celular'=>$this->texto($d['contacto_celular']),
                'domicilio'=>$this->texto($d['contacto_domicilio'],true),'personal_id'=>$id,'created_at'=>$now,'updated_at'=>$now))) { return false; }
            if (!$this->crear_historial($id,'ASEGURADO',$d['nombre'],$d['paterno']?:'')) { return false; }
            $result=array(true,$this->codigo_historial($id,'ASEGURADO'));
            return true;
        });
        return $result;
    }
    /** Registra al familiar del titular y abre su historial. Devuelve array(ok, mensaje). */
    public function altaBeneficiario($d)
    {
        $result=array(false,'No se pudo registrar al beneficiario. No se guardaron cambios.');
        $this->transaccion(function()use($d,&$result){
            $this->db->query('LOCK TABLE public.personal,public.grupo_familiar IN SHARE ROW EXCLUSIVE MODE');
            if (!$this->db->query('SELECT 1 FROM public.personal WHERE id=? FOR KEY SHARE',array((int)$d['titular']))->num_rows()) {
                $result=array(false,'El titular seleccionado ya no está disponible. Búscalo nuevamente.');return false;
            }
            if ($d['ci']!=='') {
                if ($this->ci_en_uso($d['ci'])) { $result=array(false,'Ese CI ya está registrado en el sistema. Verifica el número antes de continuar.');return false; }
            }
            $same=$this->db->query("SELECT 1 FROM public.grupo_familiar WHERE personal_id=? AND upper(btrim(nombre))=upper(?) AND upper(btrim(coalesce(apellido_paterno,'')))=upper(?) AND date(fecha_nacimiento)=?",
                array((int)$d['titular'],$d['nombre'],(string)$d['paterno'],$d['fechanac']))->num_rows();
            if ($same) { $result=array(false,'Este beneficiario ya está registrado con el mismo titular, nombre y fecha de nacimiento.');return false; }
            $now=date('Y-m-d H:i:s');
            if (!$this->db->insert('public.grupo_familiar',array('ci'=>$this->texto($d['ci']),'nombre'=>$d['nombre'],
                'apellido_paterno'=>$this->texto($d['paterno']),'apellido_materno'=>$this->texto($d['materno']),'fecha_nacimiento'=>$d['fechanac'],
                'lugar_nacimiento'=>$this->texto($d['lugarnac'],true),'telefono'=>$this->texto($d['telefono']),'direccion'=>$this->texto($d['direc'],true),
                'genero'=>$d['genero'],'parentesco'=>$d['parentesco'],'grupo_sanguineo'=>$this->texto($d['sangre']),
                'grado_instruccion'=>$this->texto($d['instruccion'],true),'ocupacion'=>$this->texto($d['ocupacion'],true),
                'personal_id'=>(int)$d['titular'],'created_at'=>$now,'updated_at'=>$now))) { return false; }
            $id=(int)$this->db->insert_id('public.grupo_familiar_id_seq');
            if (!$this->crear_historial($id,'BENEFICIARIO',$d['nombre'],$d['paterno']?:'')) { return false; }
            $result=array(true,$this->codigo_historial($id,'BENEFICIARIO'));
            return true;
        });
        return $result;
    }
    private function opcion($valor,$mapa=array())
    {
        $valor=mb_strtoupper(trim((string)$valor),'UTF-8');
        return $mapa[$valor]??$valor;
    }
    /** Datos actuales del asegurado con los nombres de campo del formulario; null si no existe. */
    public function datosAsegurado($id)
    {
        $p=$this->db->query("SELECT ci,grado,nombre,apellido_paterno,apellido_materno,genero,estado_civil,lugar_nacimiento,
            to_char(fecha_nacimiento,'YYYY-MM-DD') fechanac,grupo_sanguineo,profesion,telefono,celular FROM public.personal WHERE id=?",array((int)$id))->row_array();
        if (!$p) { return null; }
        $dom=$this->db->query('SELECT direccion FROM public.domicilio WHERE personal_id=? ORDER BY id DESC LIMIT 1',array((int)$id))->row_array();
        $em=$this->db->query('SELECT nombre_completo,parentesco,celular,domicilio FROM public.emergencia WHERE personal_id=? ORDER BY id LIMIT 1',array((int)$id))->row_array();
        $lugar=trim((string)$p['lugar_nacimiento']);
        return array('ci'=>trim((string)$p['ci']),'grado'=>(string)$p['grado'],'nombre'=>(string)$p['nombre'],'paterno'=>(string)$p['apellido_paterno'],
            'materno'=>(string)$p['apellido_materno'],'fechanac'=>(string)$p['fechanac'],'lugarnac'=>$lugar==='SIN REGISTRO'?'':$lugar,
            'genero'=>$this->opcion($p['genero']),'civil'=>$this->opcion($p['estado_civil'],array('CONCUVINO'=>'CONCUBINO')),'sangre'=>$this->opcion($p['grupo_sanguineo']),
            'profesion'=>(string)$p['profesion'],'telefono'=>(string)$p['telefono'],'celular'=>(string)$p['celular'],'direc'=>(string)($dom['direccion']??''),
            'contacto'=>(string)($em['nombre_completo']??''),'contacto_parentesco'=>(string)($em['parentesco']??''),
            'contacto_celular'=>(string)($em['celular']??''),'contacto_domicilio'=>(string)($em['domicilio']??''));
    }
    public function datosBeneficiario($id)
    {
        $p=$this->db->query("SELECT ci,nombre,apellido_paterno,apellido_materno,to_char(fecha_nacimiento,'YYYY-MM-DD') fechanac,lugar_nacimiento,genero,parentesco,
            grupo_sanguineo,telefono,direccion,grado_instruccion,ocupacion,personal_id FROM public.grupo_familiar WHERE id=?",array((int)$id))->row_array();
        if (!$p) { return null; }
        return array('ci'=>trim((string)$p['ci']),'nombre'=>(string)$p['nombre'],'paterno'=>(string)$p['apellido_paterno'],'materno'=>(string)$p['apellido_materno'],
            'fechanac'=>(string)$p['fechanac'],'lugarnac'=>(string)$p['lugar_nacimiento'],'genero'=>$this->opcion($p['genero']),'parentesco'=>$this->opcion($p['parentesco']),
            'sangre'=>$this->opcion($p['grupo_sanguineo']),'telefono'=>(string)$p['telefono'],'direc'=>(string)$p['direccion'],'instruccion'=>(string)$p['grado_instruccion'],
            'ocupacion'=>(string)$p['ocupacion'],'titular'=>(int)$p['personal_id']);
    }
    /** Corrige los datos de un asegurado ya registrado. Devuelve array(ok, mensaje). */
    public function actualizarAsegurado($id,$d)
    {
        $this->load->library('Edicion_segura');
        return $this->edicion_segura->guardar('identidad',function() use($id,$d) { return $this->actualizarAsegurado_datos($id,$d); });
    }

    private function actualizarAsegurado_datos($id,$d)
    {
        $result=array(false,'No se pudieron guardar los cambios. Revisa los datos e inténtalo nuevamente.');
        $this->transaccion(function()use($id,$d,&$result){
            $this->db->query('LOCK TABLE public.personal,public.grupo_familiar,public.domicilio,public.emergencia IN SHARE ROW EXCLUSIVE MODE');
            if (!$this->db->query('SELECT 1 FROM public.personal WHERE id=?',array((int)$id))->num_rows()) { $result=array(false,'El registro ya no está disponible.');return false; }
            if ($this->ci_en_uso($d['ci'],'asegurado',$id)) { $result=array(false,'Ese CI ya pertenece a otra persona registrada. Verifica el número antes de continuar.');return false; }
            $now=date('Y-m-d H:i:s');
            if (!$this->db->where('id',(int)$id)->update('public.personal',array('apellido_paterno'=>$this->texto($d['paterno']),'apellido_materno'=>$this->texto($d['materno']),
                'nombre'=>$d['nombre'],'genero'=>$d['genero'],'grado'=>$this->texto($d['grado']),'lugar_nacimiento'=>$this->texto($d['lugarnac'],true)?:'SIN REGISTRO',
                'fecha_nacimiento'=>$d['fechanac'],'ci'=>$d['ci'],'estado_civil'=>$d['civil'],'profesion'=>$this->texto($d['profesion'],true),'telefono'=>$this->texto($d['telefono']),
                'celular'=>$this->texto($d['celular']),'grupo_sanguineo'=>$this->texto($d['sangre']),'updated_at'=>$now))) { return false; }
            $dom=$this->db->query('SELECT id FROM public.domicilio WHERE personal_id=? ORDER BY id DESC LIMIT 1',array((int)$id))->row_array();
            $address=$this->texto($d['direc'],true);
            if ($address!==null) {
                $ok=$dom?$this->db->where('id',(int)$dom['id'])->update('public.domicilio',array('direccion'=>$address,'updated_at'=>$now))
                        :$this->db->insert('public.domicilio',array('direccion'=>$address,'zona'=>'SIN REGISTRO','personal_id'=>(int)$id,'created_at'=>$now,'updated_at'=>$now));
                if (!$ok) { return false; }
            } elseif ($dom && !$this->db->where('id',(int)$dom['id'])->delete('public.domicilio')) { return false; }
            $em=$this->db->query('SELECT id FROM public.emergencia WHERE personal_id=? ORDER BY id LIMIT 1',array((int)$id))->row_array();
            if ($this->texto($d['contacto'])!==null) {
                $row=array('nombre_completo'=>$d['contacto'],'parentesco'=>$this->texto($d['contacto_parentesco'],true),'celular'=>$this->texto($d['contacto_celular']),
                    'domicilio'=>$this->texto($d['contacto_domicilio'],true),'updated_at'=>$now);
                $ok=$em?$this->db->where('id',(int)$em['id'])->update('public.emergencia',$row)
                       :$this->db->insert('public.emergencia',$row+array('personal_id'=>(int)$id,'created_at'=>$now));
                if (!$ok) { return false; }
            } elseif ($em && !$this->db->where('id',(int)$em['id'])->delete('public.emergencia')) { return false; }
            $result=array(true,'');
            return true;
        });
        return $result;
    }
    /** Corrige los datos de un beneficiario; su titular no cambia. Devuelve array(ok, mensaje). */
    public function actualizarBeneficiario($id,$d)
    {
        $this->load->library('Edicion_segura');
        return $this->edicion_segura->guardar('identidad',function() use($id,$d) { return $this->actualizarBeneficiario_datos($id,$d); });
    }

    private function actualizarBeneficiario_datos($id,$d)
    {
        $result=array(false,'No se pudieron guardar los cambios. Revisa los datos e inténtalo nuevamente.');
        $this->transaccion(function()use($id,$d,&$result){
            $this->db->query('LOCK TABLE public.personal,public.grupo_familiar IN SHARE ROW EXCLUSIVE MODE');
            $current=$this->db->query('SELECT personal_id FROM public.grupo_familiar WHERE id=?',array((int)$id))->row_array();
            if (!$current) { $result=array(false,'El registro ya no está disponible.');return false; }
            if ($d['ci']!=='' && $this->ci_en_uso($d['ci'],'beneficiario',$id)) { $result=array(false,'Ese CI ya pertenece a otra persona registrada. Verifica el número antes de continuar.');return false; }
            $same=$this->db->query("SELECT 1 FROM public.grupo_familiar WHERE id<>? AND personal_id=? AND upper(btrim(nombre))=upper(?) AND upper(btrim(coalesce(apellido_paterno,'')))=upper(?) AND date(fecha_nacimiento)=?",
                array((int)$id,(int)$current['personal_id'],$d['nombre'],(string)$d['paterno'],$d['fechanac']))->num_rows();
            if ($same) { $result=array(false,'Este titular ya tiene otro beneficiario con el mismo nombre y fecha de nacimiento.');return false; }
            if (!$this->db->where('id',(int)$id)->update('public.grupo_familiar',array('ci'=>$this->texto($d['ci']),'nombre'=>$d['nombre'],'apellido_paterno'=>$this->texto($d['paterno']),
                'apellido_materno'=>$this->texto($d['materno']),'fecha_nacimiento'=>$d['fechanac'],'lugar_nacimiento'=>$this->texto($d['lugarnac'],true),'telefono'=>$this->texto($d['telefono']),
                'direccion'=>$this->texto($d['direc'],true),'genero'=>$d['genero'],'parentesco'=>$d['parentesco'],'grupo_sanguineo'=>$this->texto($d['sangre']),
                'grado_instruccion'=>$this->texto($d['instruccion'],true),'ocupacion'=>$this->texto($d['ocupacion'],true),'updated_at'=>date('Y-m-d H:i:s')))) { return false; }
            $result=array(true,'');
            return true;
        });
        return $result;
    }
    private function sql_resumen_historial()
    {
        return "SELECT h.id_historial,h.codigo,h.tipo,to_char(h.fecha,'DD/MM/YYYY') fecha_apertura,h.anulado_at,h.anulado_motivo,
            to_char(h.anulado_at AT TIME ZONE 'America/La_Paz','DD/MM/YYYY HH24:MI') anulado_local,
            COALESCE(p.nombre,g.nombre,q.nombre) nombre,COALESCE(p.apellido_paterno,g.apellido_paterno,q.apellido_paterno) paterno,
            COALESCE(p.apellido_materno,g.apellido_materno,q.apellido_materno) materno,COALESCE(p.ci,g.ci,q.ci) ci,
            trim(concat_ws(' ',up.nombre,up.apellido_paterno,up.apellido_materno)) anulado_por_nombre
            FROM medic.historial h
            LEFT JOIN public.personal p ON h.tipo='ASEGURADO' AND p.id=h.fk_id_paciente
            LEFT JOIN public.grupo_familiar g ON h.tipo='BENEFICIARIO' AND g.id=h.fk_id_paciente
            LEFT JOIN medic.paciente q ON h.tipo IN ('PARTICULAR','ESTUDIANTE') AND q.id_paciente=h.fk_id_paciente
            LEFT JOIN public.users u ON u.id=h.anulado_por LEFT JOIN public.personal up ON up.id=u.personal_id";
    }
    public function resumen_historial($idh)
    {
        return $this->db->query($this->sql_resumen_historial().' WHERE h.id_historial=?',array((int)$idh))->row_array();
    }
    /** Atenciones clínicas registradas en el historial; con alguna, ya no puede anularse. */
    public function atenciones_historial($idh)
    {
        $row=$this->db->query('SELECT (SELECT count(*) FROM medic.consulta_signo_vital WHERE fk_id_historial=?)+(SELECT count(*) FROM medic.consulta_m WHERE fk_id_historial=?)
            +(SELECT count(*) FROM medic.consulta_o WHERE fk_id_historial=?)+(SELECT count(*) FROM medic.consulta_psi WHERE fk_id_historial=?)
            +(SELECT count(*) FROM medic.historial_psi WHERE fk_id_historial=?) total',array((int)$idh,(int)$idh,(int)$idh,(int)$idh,(int)$idh))->row_array();
        return (int)$row['total'];
    }
    public function anulados()
    {
        return $this->db->query($this->sql_resumen_historial().' WHERE h.anulado_at IS NOT NULL ORDER BY h.anulado_at DESC')->result_array();
    }
    /** Anula un historial abierto por error. Devuelve array(ok, mensaje). */
    public function anular($idh,$motivo,$cuenta)
    {
        $result=array(false,'No se pudo anular el historial. No se guardaron cambios.');
        $this->transaccion(function()use($idh,$motivo,$cuenta,&$result){
            $row=$this->db->query('SELECT anulado_at FROM medic.historial WHERE id_historial=? FOR UPDATE',array((int)$idh))->row_array();
            if (!$row) { $result=array(false,'El historial ya no está disponible.');return false; }
            if ($row['anulado_at']!==null) { $result=array(false,'Este historial ya estaba anulado.');return false; }
            $n=$this->atenciones_historial($idh);
            if ($n>0) { $result=array(false,'Este historial tiene '.$n.' registro(s) de atención. Solo se pueden anular historiales sin atenciones, abiertos por error.');return false; }
            if (!$this->db->query('UPDATE medic.historial SET anulado_at=now(),anulado_por=?,anulado_motivo=? WHERE id_historial=?',array((int)$cuenta,$motivo,(int)$idh))) { return false; }
            $result=array(true,'');
            return true;
        });
        return $result;
    }
    public function restaurar($idh)
    {
        $result=array(false,'No se pudo restaurar el historial.');
        $this->transaccion(function()use($idh,&$result){
            $row=$this->db->query('SELECT anulado_at FROM medic.historial WHERE id_historial=? FOR UPDATE',array((int)$idh))->row_array();
            if (!$row||$row['anulado_at']===null) { $result=array(false,'Este historial no está anulado.');return false; }
            if (!$this->db->query('UPDATE medic.historial SET anulado_at=NULL,anulado_por=NULL,anulado_motivo=NULL WHERE id_historial=?',array((int)$idh))) { return false; }
            $result=array(true,'');
            return true;
        });
        return $result;
    }
    /** Historial abierto y datos de su paciente, para el encabezado de las pantallas clínicas. */
    public function contexto($history)
    {
        $record = $this->db->where('id_historial',(int)$history[0])->get('medic.historial')->row_array();
        if (!$record) { return array(null,null); }
        $table = $history[1]==='ASEGURADO' ? 'public.personal' : ($history[1]==='BENEFICIARIO' ? 'public.grupo_familiar' : 'medic.paciente');
        $key = $table==='medic.paciente' ? 'id_paciente' : 'id';
        return array($record,$this->db->where($key,(int)$history[2])->get($table)->row_array());
    }
    public function storeParticular()
    {
		$particular= [
			'ci'=> strtoupper($this->input->post('ci')),
			'nombre'=>$this->input->post('nombre'),
			'apellido_paterno'=> $this->input->post('paterno'),
			'apellido_materno'=>$this->input->post('materno'),
			'genero'=>strtoupper($this->input->post('genero')),
			'estado_civil'=> strtoupper($this->input->post('civil')),
			'fecha_nacimiento'=>$this->input->post('fechanac'),
			'lugar_nacimiento'=>strtoupper($this->input->post('lugarnac')),
			'profesion'=>strtoupper($this->input->post('profesion')),
			'telefono'=>$this->input->post('telefono'),
			'celular'=>$this->input->post('celular'),
			'direccion'=> strtoupper($this->input->post('direc')),
			'lugar'=>strtoupper($this->input->post('lugar')),
			'grupo_sanguineo'=>strtoupper($this->input->post('sangre'))
        ];
        return $this->transaccion(function()use($particular){
            if ($this->db->query('SELECT 1 FROM medic.paciente WHERE upper(trim(ci))=?',array($particular['ci']))->num_rows()) { return false; }
            if (!$this->db->insert('medic.paciente',$particular)) { return false; }
            $id=$this->db->insert_id('medic.paciente','id_paciente');
            return $this->crear_historial($id,strtoupper($this->input->post('tipo')),$particular['nombre'],$particular['apellido_paterno']);
        });
    }

	public function updateParticular()
    {
        $this->load->library('Edicion_segura');
        return $this->edicion_segura->guardar('identidad',function() { return $this->updateParticular_datos(); });
    }

    private function updateParticular_datos()
    {

		$id=$this->input->post('idpac');
		$idh=$this->session->userdata('historial')[0];
		$particular= [
			'nombre'=>$this->input->post('nombre'),
			'apellido_materno'=>$this->input->post('materno'),
			'genero'=>strtoupper($this->input->post('genero')),
			'estado_civil'=> strtoupper($this->input->post('civil')),
			'fecha_nacimiento'=>$this->input->post('fechanac'),
			'lugar_nacimiento'=>strtoupper($this->input->post('lugarnac')),
			'profesion'=>strtoupper($this->input->post('profesion')),
			'telefono'=>$this->input->post('telefono'),
			'celular'=>$this->input->post('celular'),
			'direccion'=> strtoupper($this->input->post('direc')),
			'lugar'=>strtoupper($this->input->post('lugar')),
			'grupo_sanguineo'=>strtoupper($this->input->post('sangre'))
		];

        return $this->transaccion(function()use($id,$idh,$particular){
            if (!$this->db->query('SELECT 1 FROM medic.historial WHERE id_historial=? AND paciente_id=?',array($idh,$id))->num_rows()) { return false; }
            $this->db->where('id_historial',$idh)->update('medic.historial',array('tipo'=>strtoupper($this->input->post('tipo'))));
            return $this->db->where('id_paciente',$id)->update('medic.paciente',$particular);
        });
	}


public function creardatos($idh){
	$antecen=['fk_id_historial'=>"$idh"];
	if (!$this->db->insert("medic.antecedente",$antecen)) { return false; }

	$bucal=['fk_id_historial'=>$idh];
	if (!$this->db->insert("medic.bucal",$bucal)) { return false; }

	$fisico=['fk_id_historial'=>$idh];
	if (!$this->db->insert("medic.fisico",$fisico)) { return false; }
	$od18=[ 'diente'=>'18',
			'detalle'=>'TERCER MOLAR SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od17=[ 'diente'=>'17',
			'detalle'=>'SEGUNDO MOLAR SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od16=[ 'diente'=>'16',
			'detalle'=>'PRIMER MOLAR SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od15=[ 'diente'=>'15',
			'detalle'=>'SEGUNDO PREMOLAR SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od14=[ 'diente'=>'14',
			'detalle'=>'PRIMER PREMOLAR SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od13=[ 'diente'=>'13',
			'detalle'=>'CANINO SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od12=[ 'diente'=>'12',
			'detalle'=>'INCISIVO LATERAL SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od11=[ 'diente'=>'11',
			'detalle'=>'INCISIVO CENTRAL SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];

	$od21=[ 'diente'=>'21',
			'detalle'=>'INCISIVO SUPERIOR IZQUIERDO',
			'fk_id_historial'=>$idh];
	$od22=[ 'diente'=>'22',
			'detalle'=>'INCISIVO LATERAL SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od23=[ 'diente'=>'23',
			'detalle'=>'CANINO SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od24=[ 'diente'=>'24',
			'detalle'=>'PRIMER PREMOLAR SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od25=[ 'diente'=>'25',
			'detalle'=>'SEGUNDO PREMOLAR SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od26=[ 'diente'=>'26',
			'detalle'=>'PRIMER MOLAR SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od27=[ 'diente'=>'27',
			'detalle'=>'SEGUNDO MOLAR SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od28=[ 'diente'=>'28',
			'detalle'=>'TERCER MOLAR SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];

	$od48=[ 'diente'=>'48',
			'detalle'=>'TERCER MOLAR INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od47=[ 'diente'=>'47',
			'detalle'=>'SEGUNDO MOLAR INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od46=[ 'diente'=>'46',
			'detalle'=>'PRIMER MOLAR INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od45=[ 'diente'=>'45',
			'detalle'=>'SEGUNDO PREMOLAR INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od44=[ 'diente'=>'44',
			'detalle'=>'PRIMER PREMOLAR INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od43=[ 'diente'=>'43',
			'detalle'=>'CANINO INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od42=[ 'diente'=>'42',
			'detalle'=>'INCISIVO LATERAL INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od41=[ 'diente'=>'41',
			'detalle'=>'INCISIVO CENTRAL INFERIOR DERECHO',
			'fk_id_historial'=>$idh];

	$od31=[ 'diente'=>'31',
			'detalle'=>'INCISIVO CENTRAL INFERIOR IZQUIERDO',
			'fk_id_historial'=>$idh];
	$od32=[ 'diente'=>'32',
			'detalle'=>'INCISIVO LATERAL INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od33=[ 'diente'=>'33',
			'detalle'=>'CANINO INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od34=[ 'diente'=>'34',
			'detalle'=>'PRIMER PREMOLAR INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od35=[ 'diente'=>'35',
			'detalle'=>'SEGUNDO PREMOLAR INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od36=[ 'diente'=>'36',
			'detalle'=>'PRIMER MOLAR INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od37=[ 'diente'=>'37',
			'detalle'=>'SEGUNDO MOLAR INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od38=[ 'diente'=>'38',
			'detalle'=>'TERCER MOLAR INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];

	$od55=[ 'diente'=>'55',
			'detalle'=>'SEGUNDO PREMOLAR SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od54=[ 'diente'=>'54',
			'detalle'=>'PRIMER PREMOLAR SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od53=[ 'diente'=>'53',
			'detalle'=>'CANINO SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od52=[ 'diente'=>'52',
			'detalle'=>'INCISIVO LATERAL SUPERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od51=[ 'diente'=>'51',
			'detalle'=>'INCISIVO CENTRAL SUPERIOR DERECHO',
			'fk_id_historial'=>$idh];

	$od61=[ 'diente'=>'61',
			'detalle'=>'INCISIVO CENTRAL SUPERIOR IZQUIERDO',
			'fk_id_historial'=>$idh];
	$od62=[ 'diente'=>'62',
			'detalle'=>'INCISIVO LATERAL SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od63=[ 'diente'=>'63',
			'detalle'=>'CANINO SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od64=[ 'diente'=>'64',
			'detalle'=>'PRIMER PREMOLAR SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od65=[ 'diente'=>'65',
			'detalle'=>'SEGUNDO PREMOLAR SUPERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];

	$od85=[ 'diente'=>'85',
			'detalle'=>'SEGUNDO PREMOLAR INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od84=[ 'diente'=>'84',
			'detalle'=>'PRIMER PREMOLAR INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od83=[ 'diente'=>'83',
			'detalle'=>'CANINO INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od82=[ 'diente'=>'82',
			'detalle'=>'INCISIVO LATERAL INFERIOR DERECHO ',
			'fk_id_historial'=>$idh];
	$od81=[ 'diente'=>'81',
			'detalle'=>'INCISIVO CENTRAL INFERIOR DERECHO',
			'fk_id_historial'=>$idh];

	$od71=[ 'diente'=>'71',
			'detalle'=>'INCISIVO CENTRAL INFERIOR IZQUIERDO',
			'fk_id_historial'=>$idh];
	$od72=[ 'diente'=>'72',
			'detalle'=>'INCISIVO LATERAL INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od73=[ 'diente'=>'73',
			'detalle'=>'CANINO INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od74=[ 'diente'=>'74',
			'detalle'=>'PRIMER PREMOLAR INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];
	$od75=[ 'diente'=>'75',
			'detalle'=>'SEGUNDO PREMOLAR INFERIOR IZQUIERDO ',
			'fk_id_historial'=>$idh];

	if (!$this->db->insert("medic.odontograma",$od18)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od17)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od16)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od15)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od14)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od13)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od12)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od11)) { return false; }

	if (!$this->db->insert("medic.odontograma",$od21)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od22)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od23)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od24)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od25)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od26)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od27)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od28)) { return false; }

	if (!$this->db->insert("medic.odontograma",$od48)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od47)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od46)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od45)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od44)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od43)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od42)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od41)) { return false; }

	if (!$this->db->insert("medic.odontograma",$od31)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od32)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od33)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od34)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od35)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od36)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od37)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od38)) { return false; }

	if (!$this->db->insert("medic.odontograma",$od55)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od54)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od53)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od52)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od51)) { return false; }

	if (!$this->db->insert("medic.odontograma",$od61)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od62)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od63)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od64)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od65)) { return false; }

	if (!$this->db->insert("medic.odontograma",$od85)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od84)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od83)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od82)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od81)) { return false; }

	if (!$this->db->insert("medic.odontograma",$od71)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od72)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od73)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od74)) { return false; }
	if (!$this->db->insert("medic.odontograma",$od75)) { return false; }

	return true;
}

}

