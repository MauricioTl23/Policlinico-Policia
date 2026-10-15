<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Estadisticas extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('login')!=1) { redirect('Login'); }
        if ($this->session->userdata('rol')!=='Administrador Consultorio') {
            show_error('Las estadísticas están disponibles únicamente para el Administrador Consultorio.',403,'Acceso restringido');
        }
        $this->load->model('estadisticas_model');
    }

    private function fecha_valida($value)
    {
        if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$value)) { return false; }
        $date=DateTimeImmutable::createFromFormat('!Y-m-d',$value);
        return $date && $date->format('Y-m-d')===$value;
    }

    private function datos()
    {
        $first=$this->estadisticas_model->primera_fecha();
        $activityFirst=$this->estadisticas_model->primera_actividad();
        $desde=$this->input->get('desde');$hasta=$this->input->get('hasta');
        if ($desde===null && $hasta===null) { $desde=date('Y-m-01');$hasta=date('Y-m-d'); }
        if (!$this->fecha_valida($desde)||!$this->fecha_valida($hasta)||$desde>$hasta||$hasta>date('Y-m-d')) {
            show_error('Selecciona fechas válidas: el inicio debe ser anterior o igual al fin, y el fin no puede estar en el futuro.',400,'Revisa el período');
        }
        if ((new DateTimeImmutable($desde))->diff(new DateTimeImmutable($hasta))->days>3660) {
            show_error('Selecciona un período de hasta diez años para consultar las estadísticas.',400,'Período demasiado amplio');
        }
        $data=$this->estadisticas_model->resumen($desde,$hasta);
        $data['desde']=$desde;$data['hasta']=$hasta;$data['primera_fecha']=$first;
        $data['query']=http_build_query(array('desde'=>$desde,'hasta'=>$hasta));
        $data['presets']=array(
            'Este mes'=>array(date('Y-m-01'),date('Y-m-d')),
            'Últimos 30 días'=>array(date('Y-m-d',strtotime('-29 days')),date('Y-m-d')),
            'Este año'=>array(date('Y-01-01'),date('Y-m-d'))
        );
        if ($activityFirst && $activityFirst<=date('Y-m-d')) {
            $limit=date('Y-m-d',strtotime('-3660 days'));
            $label=$activityFirst<$limit?'Últimos 10 años':'Todo el historial';
            $data['presets'][$label]=array(max($activityFirst,$limit),date('Y-m-d'));
        }
        return $data;
    }

    public function index()
    {
        $data=$this->datos();
        $this->load->view('templete/header');
        $this->load->view('estadisticas',$data);
        $this->load->view('templete/footer',array('js'=>"<script src='".base_url('assets/js/estadisticas.js')."'></script>"));
    }

    public function exportar()
    {
        $data=$this->datos();
        $this->output->set_content_type('text/csv','UTF-8');
        $this->output->set_header('Content-Disposition: attachment; filename="estadisticas-'.$data['desde'].'-'.$data['hasta'].'.csv"');
        $stream=fopen('php://temp','r+');fwrite($stream,"\xEF\xBB\xBF");
        $row=function($values)use($stream){$values=array_map(function($value){return is_string($value)&&preg_match('/^[=+@\-]/',ltrim($value))?"'".$value:$value;},$values);fputcsv($stream,$values,';','"','');};
        $row(array('POLI Salud — Estadísticas','Desde',$data['desde'],'Hasta',$data['hasta']));
        $row(array('Indicador','Total'));
        foreach(array('Consultas registradas'=>$data['resumen']['consultas'],'Historiales únicos atendidos'=>$data['resumen']['pacientes'],'Nuevos historiales'=>$data['registros']['nuevos'],'Registros de signos vitales'=>$data['registros']['signos'],'Días con consultas'=>$data['resumen']['dias_activos'])as $label=>$total){$row(array($label,$total));}
        foreach(array('especialidades'=>'Consultas por especialidad','tipos'=>'Historiales atendidos por tipo','generos'=>'Historiales atendidos por género','edades'=>'Historiales atendidos por edad')as $key=>$title){$row(array());$row(array($title,'Total'));foreach($data[$key]as $item){$row(array($item['etiqueta'],$item['total']));}}
        $row(array());$row(array('Fecha','Consultas'));foreach($data['tendencia']as $item){$row(array($item['fecha'],$item['total']));}
        $row(array());$row(array('Código CIE-10','Diagnóstico (8 más frecuentes)','Consultas'));foreach($data['diagnosticos']as $item){$row(array($item['codigo'],$item['descripcion'],$item['total']));}
        $row(array());$row(array('Criterio','Las consultas se cuentan por registro clínico; los signos vitales se muestran por separado. Pacientes: historiales únicos. Edad al cierre del período.'));
        rewind($stream);$this->output->set_output(stream_get_contents($stream));fclose($stream);
    }
}
