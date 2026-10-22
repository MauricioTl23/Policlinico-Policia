<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Validar_entrada
{
    public function comprobar() {
        $app =& get_instance();
        $route=strtolower($app->router->class.'/'.$app->router->method);
        if (preg_match('~/(?:dato_\w+|dato|infopaciente)$~',$route)) { $app->output->set_content_type('application/json'); }
        $app->load->library('validacion_entrada');$profiles=$app->validacion_entrada->perfiles();
        if (in_array($route,array('paciente/crearasegurado','paciente/crearbeneficiario','login/consultar','login/salir'),true) && $app->input->method()!=='post') { show_error('Usa el formulario para realizar esta acción.',405); }
        if (!isset($profiles[$route])) { return; }
        // Formularios largos que vuelven a mostrarse con los datos escritos: el controlador aplica las mismas reglas.
        if (!empty($profiles[$route]['manual'])) { if ($app->input->method()!=='post') { show_error('Usa el formulario para guardar los datos.',405); } return; }
        if ($app->input->method()!=='post') {
            if (preg_match('~/(?:dato_\w+|dato|validaci|store\w*|update\w*|guardar|crearparticular)$~',$route)) { show_error('Usa el formulario para guardar los datos.',405); }
            return;
        }
        if ($route==='usuarios/guardar') {
            $token=$app->input->post('token');$expected=$app->session->userdata('cuentas_csrf');
            if (!is_string($token)||!is_string($expected)||!hash_equals($expected,$token)) { show_error('El formulario venció. Vuelve a abrirlo.',403); }
        }
        list($normalized,$errors)=$app->validacion_entrada->validar($route,$_POST);
        // Verify selected records as well as their numeric format, before models can write.
        $refs=array('idhist'=>array('historial','id_historial'), 'idpac'=>array('paciente','id_paciente'),
            'idfam'=>array('familiar','id_familiar'),'idfamiliar'=>array('familiar','id_familiar'),
            'idres'=>array('responsable','id_responsable'),'idant'=>array('antecedente','id_antecedente'),
            'idfis'=>array('fisico','id_fisico'),'idbucal'=>array('bucal','id_bucal'),
            'idhpsi'=>array('historial_psi','id_psicologia'),'idpsi'=>array('consulta_psi','id_cons_psi'),
            'idmed'=>array('consulta_m','id_con_m'),'idmed2'=>array('consulta_m','id_con_m'),
            'idodn'=>array('consulta_o','id_consulta_o'),'idodn2'=>array('consulta_o','id_consulta_o'),
            'idodonto'=>array('odontograma','id_odonto'),'idodonto2'=>array('odontograma','id_odonto'),'idodont'=>array('odontograma','id_odonto'),
            'idsigno'=>array('consulta_signo_vital','id_signo'),'idsigno3'=>array('consulta_signo_vital','id_signo'),
            'idsig'=>array('consulta_signo_vital','id_signo'),'cie10'=>array('cie10','id_cie10'),'cie102'=>array('cie10','id_cie10'),'idcie'=>array('cie10','id_cie10'));
        $history=$app->session->userdata('historial');
        foreach($profiles[$route]['fields'] as $key=>$rule) {
            if (($rule['type']??'')!=='id'||isset($errors[$key])||empty($normalized[$key])||!isset($refs[$key])) { continue; }
            list($table,$pk)=$refs[$key];$row=$app->db->where($pk,(int)$normalized[$key])->get('medic.'.$table)->row_array();
            $valid=(bool)$row;
            if ($valid&&is_array($history)&&isset($history[0],$history[2])) {
                if (isset($row['fk_id_historial'])) { $valid=(int)$row['fk_id_historial']===(int)$history[0]; }
                if ($table==='paciente') { $valid=in_array($history[1],array('PARTICULAR','ESTUDIANTE'),true)&&(int)$row[$pk]===(int)$history[2]; }
                if ($table==='historial'&&strpos($route,'signo/')!==0) { $valid=(int)$row[$pk]===(int)$history[0]; }
                if ($table==='familiar') { $valid=in_array($history[1],array('PARTICULAR','ESTUDIANTE'),true)&&(int)$row['fk_id_paciente']===(int)$history[2]; }
            }
            if ($valid&&$table==='consulta_m') {
                $expected=in_array($route,array('consultam/updatem'),true)?'MEDICINA GENERAL':($route==='consultam/updateped'?'PEDIATRIA':null);
                if ($expected!==null) { $valid=$row['tipo']===$expected; }
                elseif ($app->session->userdata('rol')!=='Administrador Consultorio') { $valid=$row['tipo']===($app->session->userdata('rol')==='Pediatra'?'PEDIATRIA':'MEDICINA GENERAL'); }
            }
            if ($valid&&$table==='historial'&&strpos($route,'signo/')===0) {
                $types=$route==='signo/storea'?array('ASEGURADO'):($route==='signo/storeb'?array('BENEFICIARIO'):array('PARTICULAR','ESTUDIANTE'));$valid=in_array($row['tipo'],$types,true);
            }
            if (!$valid) { $errors[$key]=($rule['label']??'Registro').': el registro seleccionado no está disponible para este paciente.'; }
        }
        foreach(array('codigo','cod','cod2') as $key) {
            if (!isset($profiles[$route]['fields'][$key])||isset($errors[$key])||empty($normalized[$key])) { continue; }
            $diagnosis=$app->db->where('codigo',$normalized[$key])->get('medic.cie10')->row_array();
            $selection=$normalized[$key==='cod2'?'cie102':'cie10']??'';
            if (!$diagnosis) { $errors[$key]='Código CIE-10: no encontramos ese código. Selecciona un diagnóstico de la lista.'; }
            elseif ($selection!=='' && (int)$diagnosis['id_cie10']!==(int)$selection) { $errors[$key]='El código y el diagnóstico no coinciden. Vuelve a seleccionar el diagnóstico.'; }
        }
        if ($errors) {
            $app->output->set_status_header(422);
            if ($app->input->is_ajax_request()) {
                $app->output->set_content_type('application/json')->set_output(json_encode(array('errors'=>$errors),JSON_UNESCAPED_UNICODE));
            } else {
                $app->load->view('templete/header');$app->load->view('entrada_error',array('errors'=>$errors));$app->load->view('templete/footer');
            }
            // Stop dispatch before any model writes. CI's output still needs its display step.
            $app->output->_display();exit;
        }
        $_POST=$normalized;
    }
}
