<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bitacora extends MY_Controller
{
    public function index()
    {
        if ($this->input->method()!=='get') { show_error('La bitácora se consulta desde sus filtros.',405); }
        $this->load->model('bitacora_model');
        $filters=array('desde'=>date('Y-m-d',strtotime('-29 days')),'hasta'=>date('Y-m-d'),'tabla'=>'','operacion'=>'','cuenta'=>'','historial'=>'','pagina'=>'1');
        foreach($filters as $key=>$default) {
            $value=$this->input->get($key);
            if ($value!==null) {
                if (!is_string($value)) { show_error('Los filtros deben contener un solo valor.',400); }
                $filters[$key]=trim($value);
            }
        }
        foreach(array('desde','hasta') as $key) {
            $value=$filters[$key];$date=preg_match('/^\d{4}-\d{2}-\d{2}$/D',$value)?DateTimeImmutable::createFromFormat('!Y-m-d',$value):false;
            if (!$date||$date->format('Y-m-d')!==$value) { show_error('Selecciona fechas válidas.',400); }
        }
        if ($filters['desde']>$filters['hasta']||$filters['hasta']>date('Y-m-d')||
            (new DateTimeImmutable($filters['desde']))->diff(new DateTimeImmutable($filters['hasta']))->days>366) {
            show_error('Selecciona un período de hasta un año, con inicio anterior o igual al fin y sin fechas futuras.',400);
        }
        $tables=$this->bitacora_model->tablas();
        if (($filters['tabla']!==''&&!isset($tables[$filters['tabla']]))||
            !in_array($filters['operacion'],array('','INSERT','UPDATE','DELETE'),true)) { show_error('Selecciona filtros de actividad válidos.',400); }
        foreach(array('cuenta','historial') as $key) {
            if ($filters[$key]!==''&&(!preg_match('/^[1-9][0-9]{0,18}$/D',$filters[$key]))) { show_error('El identificador debe ser un número positivo.',400); }
        }
        if (!preg_match('/^[1-9][0-9]{0,5}$/D',$filters['pagina'])) { show_error('Selecciona una página válida.',400); }
        $data=$this->bitacora_model->consultar($filters);
        $data['filtros']=$filters;$data['tablas']=$tables;
        $this->load->view('templete/header');$this->load->view('bitacora',$data);$this->load->view('templete/footer');
    }
    public function accesos()
    {
        if ($this->input->method()!=='get') { show_error('Los accesos se consultan desde sus filtros.',405); }
        $this->load->model('acceso_model');
        $filters=array('desde'=>date('Y-m-d',strtotime('-6 days')),'hasta'=>date('Y-m-d'),'resultado'=>'','cuenta'=>'','pagina'=>'1');
        foreach($filters as $key=>$default) {
            $value=$this->input->get($key);
            if ($value!==null) {
                if (!is_string($value)) { show_error('Los filtros deben contener un solo valor.',400); }
                $filters[$key]=trim($value);
            }
        }
        foreach(array('desde','hasta') as $key) {
            $value=$filters[$key];$date=preg_match('/^\d{4}-\d{2}-\d{2}$/D',$value)?DateTimeImmutable::createFromFormat('!Y-m-d',$value):false;
            if (!$date||$date->format('Y-m-d')!==$value) { show_error('Selecciona fechas válidas.',400); }
        }
        if ($filters['desde']>$filters['hasta']||$filters['hasta']>date('Y-m-d')||
            (new DateTimeImmutable($filters['desde']))->diff(new DateTimeImmutable($filters['hasta']))->days>366) {
            show_error('Selecciona un período de hasta un año, con inicio anterior o igual al fin y sin fechas futuras.',400);
        }
        if (!in_array($filters['resultado'],array('','correcto','fallido','bloqueado','salida','desbloqueado'),true)||mb_strlen($filters['cuenta'],'UTF-8')>255||
            preg_match('/[\x00-\x1F\x7F]/',$filters['cuenta'])) { show_error('Selecciona filtros de acceso válidos.',400); }
        if (!preg_match('/^[1-9][0-9]{0,5}$/D',$filters['pagina'])) { show_error('Selecciona una página válida.',400); }
        $data=$this->acceso_model->consultar($filters);
        $data['filtros']=$filters;
        $this->load->view('templete/header');$this->load->view('accesos',$data);$this->load->view('templete/footer');
    }
}
