<?php
$controller = strtolower($this->uri->segment(1) ?: 'login');
$method = strtolower($this->uri->segment(2) ?: 'index');
$role = (string) $this->session->userdata('rol');
$name = (string) $this->session->userdata('completo');
$firstName = trim((string) $this->session->userdata('nombre'));
$titles = ['bitacora'=>'Bitácora de actividad','respaldos'=>'Respaldos','usuarios'=>'Usuarios','cuenta'=>'Mi contraseña','ayuda'=>'Ayuda','estadisticas'=>'Estadísticas','login'=>'Resumen de hoy','paciente'=>'Directorio de pacientes','informe'=>'Informes de atención','menu'=>'Datos del paciente','responsable'=>'Persona responsable','antecedente'=>'Antecedentes clínicos','familiar'=>'Grupo familiar','fisico'=>'Examen físico','consultam'=>'Consulta médica','bucal'=>'Examen bucal','odontograma'=>'Odontograma','consultao'=>'Consulta odontológica','hpsicologia'=>'Evaluación psicológica','consultap'=>'Consulta psicológica','impresion'=>'Imprimir historial'];
$title = $titles[$controller] ?? 'Atención clínica';
$descriptions = ['bitacora'=>'Consulta quién realizó cada cambio, cuándo y en qué registro.','respaldos'=>'Revisa las copias automáticas y guarda una copia externa cuando lo necesites.','usuarios'=>'Administra las cuentas y los permisos del equipo de salud.','cuenta'=>'Mantén tu acceso seguro con una contraseña personal.','ayuda'=>'Pasos cortos para las tareas de cada día, según tu rol.','estadisticas'=>'Una visión clara de la actividad clínica para apoyar la gestión del policonsultorio.','login'=>'Tu espacio de trabajo para una atención más cercana.','paciente'=>'Encuentra un paciente, abre su historial o registra una nueva atención.','informe'=>'Consulta la actividad de tu especialidad y prepara tus reportes.','menu'=>'Consulta la identificación y los datos de contacto del paciente.','responsable'=>'Mantén a mano el contacto de la persona responsable.','antecedente'=>'Toda la información relevante para la atención del paciente.','familiar'=>'Consulta y registra la información del entorno familiar.','impresion'=>'Elige las secciones que quieres incluir en el documento.'];
$description = $descriptions[$controller] ?? 'Registra la atención y consulta la información del historial seleccionado.';
$patientList = ['listasegurado'=>'Asegurados','listabeneficiario'=>'Beneficiarios','listaparticular'=>'Particulares y estudiantes'];
if ($controller === 'paciente') { $title = $patientList[$method] ?? $title; }
$altaMethods = ['nuevoasegurado'=>['Nuevo asegurado','Registra al funcionario y crea su historial clínico en un solo paso.'],'guardarasegurado'=>['Nuevo asegurado','Registra al funcionario y crea su historial clínico en un solo paso.'],'nuevobeneficiario'=>['Nuevo beneficiario','Registra a un familiar del funcionario titular y crea su historial clínico.'],'guardarbeneficiario'=>['Nuevo beneficiario','Registra a un familiar del funcionario titular y crea su historial clínico.'],'editarpersona'=>['Editar datos del paciente','Corrige la información de identificación y contacto. Los cambios quedan en la bitácora.'],'actualizarasegurado'=>['Editar datos del paciente','Corrige la información de identificación y contacto. Los cambios quedan en la bitácora.'],'actualizarbeneficiario'=>['Editar datos del paciente','Corrige la información de identificación y contacto. Los cambios quedan en la bitácora.']];
if ($controller === 'paciente' && in_array($method, ['anularhistorial','guardaranulacion'], true)) { $title = 'Anular historial'; $description = 'Anula un historial abierto por error. Queda registrado y se puede restaurar.'; }
if ($controller === 'paciente' && $method === 'anulados') { $title = 'Historiales anulados'; $description = 'Historiales abiertos por error. Puedes restaurarlos si hace falta.'; }
if ($controller === 'bitacora' && $method === 'accesos') { $title = 'Accesos al sistema'; $description = 'Consulta quién ingresó al sistema, cuándo y si hubo intentos fallidos.'; }
$isAlta = $controller === 'paciente' && (isset($altaMethods[$method]) || in_array($method, ['anularhistorial','guardaranulacion','anulados'], true));
if ($isAlta && isset($altaMethods[$method])) { list($title, $description) = $altaMethods[$method]; }
$reports=[];
if(in_array($role,['Medico General','Administrador Consultorio'],true)) { $reports['informe_med']='Medicina general'; $reports['informe_est']='Estudiantes'; }
if(in_array($role,['Pediatra','Administrador Consultorio'],true)) { $reports['informe_ped']='Pediatría'; }
if(in_array($role,['Odontologo','Administrador Consultorio'],true)) { $reports['informe_odn']='Odontología'; }
if(in_array($role,['Psicologo','Administrador Consultorio'],true)) { $reports['informe_psi']='Psicología'; }
$history = $this->session->userdata('historial');
$record = null; $patient = null;
if ($clinical_context && is_array($history) && isset($history[0],$history[1],$history[2])) {
    $CI =& get_instance();
    $CI->load->model('paciente_model');
    list($record, $patient) = $CI->paciente_model->contexto($history);
}
$nav = function($label,$path,$icon,$active=false) {
    echo '<a class="side-link'.($active?' is-active':'').'" href="'.html_escape(poli_historial_url($path)).'"'.($active?' aria-current="page"':'').'><i class="fas fa-'.$icon.'" aria-hidden="true"></i><span>'.html_escape($label).'</span>'.($active?'<span class="nav-dot" aria-hidden="true"></span>':'').'</a>';
};
$months = ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="poli-csrf-name" content="<?=html_escape($this->security->get_csrf_token_name())?>">
    <meta name="poli-csrf-token" content="<?=html_escape($this->security->get_csrf_hash())?>">
    <meta name="poli-edicion" content="<?=html_escape(poli_versiones_edicion())?>">
    <meta name="poli-historial" content="<?=html_escape(poli_contexto_historial())?>">
    <meta name="poli-session-minutes" content="<?=(int)($this->config->item('sess_expiration')/60)?>">
    <meta name="poli-base-url" content="<?=html_escape(base_url())?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#123a24">
    <meta name="color-scheme" content="light dark">
    <script src="<?=asset_url('assets/js/tema.js')?>"></script>
    <title><?=html_escape($title)?> · POLI Salud</title>
    <link rel="icon" href="<?=base_url('assets/img/polisalud.ico')?>">
    <link rel="stylesheet" href="<?=asset_url('assets/css/bootstrap.min.css')?>">
    <link rel="stylesheet" href="<?=asset_url('assets/css/all.css')?>">
    <link rel="stylesheet" href="<?=asset_url('assets/css/jquery.dataTables.min.css')?>">
    <link rel="stylesheet" href="<?=asset_url('assets/css/odonto.css')?>">
        <link rel="stylesheet" href="<?=asset_url('assets/css/tema-colores.css')?>">
<link rel="stylesheet" href="<?=asset_url('assets/css/clinico.css')?>">
    <link rel="stylesheet" href="<?=asset_url('assets/css/historial.css')?>">
<?php if(in_array($controller,array('usuarios','cuenta'),true)): ?><link rel="stylesheet" href="<?=asset_url('assets/css/usuarios.css')?>"><?php endif; ?>
<?php if($controller==='estadisticas'): ?><link rel="stylesheet" href="<?=asset_url('assets/css/estadisticas.css')?>"><?php endif; ?>
<?php if($isAlta || in_array($controller,array('impresion','ayuda'),true)): ?><link rel="stylesheet" href="<?=asset_url('assets/css/alta.css')?>"><?php endif; ?>
<link rel="stylesheet" href="<?=asset_url('assets/css/identidad.css')?>">
</head>
<body class="clinical-app" data-app-shell>
<a class="skip-link" href="#main-content">Ir al contenido</a>
<div class="nav-scrim" data-close-nav></div>
<aside class="app-sidebar" id="app-navigation" aria-label="Navegación principal">
    <button type="button" class="icon-button sidebar-close" aria-label="Cerrar menú"><i class="fas fa-times" aria-hidden="true"></i></button>
    <a href="<?=base_url('Login/principal')?>" class="app-brand" aria-label="POLI Salud, inicio">
        <span class="brand-symbol" aria-hidden="true"><img src="<?=base_url('assets/img/polisalud-escudo-sm.png')?>" alt="" width="40" height="50"></span>
        <span><strong>POLI<span class="brand-light">salud</span></strong><small>POLICONSULTORIO POLICIAL</small></span>
    </a>
    <div class="sidebar-unit"><span class="unit-dot"></span> Oruro · Bolivia</div>
    <nav>
        <div class="nav-label">ESPACIO DE TRABAJO</div>
        <?php $nav('Inicio','Login/principal','th-large',$controller==='login'); ?>
        <?php if($role==='Administrador Consultorio') { $nav('Estadísticas','Estadisticas','chart-pie',$controller==='estadisticas'); } ?>
        <?php if($role==='Administrador Consultorio') { $nav('Usuarios','Usuarios','user-shield',$controller==='usuarios'); } ?>
        <?php if($role==='Administrador Consultorio') { $nav('Respaldos','Respaldos','database',$controller==='respaldos'); } ?>
        <?php if($role==='Administrador Consultorio') { $nav('Bitácora','Bitacora','history',$controller==='bitacora'); } ?>
        <?php $nav('Mi contraseña','Cuenta','key',$controller==='cuenta'); ?>
        <?php $nav('Ayuda','Ayuda','life-ring',$controller==='ayuda'); ?>
        <div class="nav-label nav-label-spaced">PACIENTES</div>
        <?php $nav('Asegurados','Paciente/listasegurado','id-card',$controller==='paciente' && in_array($method,['listasegurado','nuevoasegurado','guardarasegurado'],true)); ?>
        <?php $nav('Beneficiarios','Paciente/listabeneficiario','users',$controller==='paciente' && in_array($method,['listabeneficiario','nuevobeneficiario','guardarbeneficiario'],true)); ?>
        <?php $nav('Particulares y estudiantes','Paciente/listaparticular','user-friends',$controller==='paciente' && $method==='listaparticular'); ?>
        <?php if($role==='Administrador Consultorio') { $nav('Historiales anulados','Paciente/anulados','archive',$controller==='paciente' && $method==='anulados'); } ?>
        <?php if($reports): ?>
        <details class="nav-group" <?=$controller==='informe'?'open':''?>>
            <summary><i class="fas fa-chart-bar" aria-hidden="true"></i><span>Informes de atención</span><i class="fas fa-chevron-down disclosure-arrow" aria-hidden="true"></i></summary>
            <div class="nav-sublist"><?php foreach($reports as $route=>$label) { $nav($label,'Informe/'.$route,'file-alt',$controller==='informe' && $method===$route); } ?></div>
        </details>
        <?php endif; ?>
        <?php if($clinical_context && $record): ?>
        <div class="nav-record-label"><span class="nav-label">HISTORIAL ABIERTO</span><span><?=html_escape($record['codigo'])?></span></div>
        <div class="nav-record">
        <?php $nav('Datos del paciente','Menu/datosPaciente/'.(int)$history[0],'address-card',$controller==='menu' || ($controller==='paciente' && in_array($method,['editarpersona','actualizarasegurado','actualizarbeneficiario','anularhistorial','guardaranulacion'],true))); ?>
        <?php $nav('Responsable','Responsable','user-shield',$controller==='responsable'); ?>
        <?php if($role!=='Recepcion') { $nav('Antecedentes','Antecedente','notes-medical',$controller==='antecedente'); } ?>
        <?php $nav('Familiares','Familiar','users',$controller==='familiar'); ?>
        <?php if(in_array($role,['Medico General','Pediatra','Administrador Consultorio'],true)): ?>
        <details class="nav-group" <?=in_array($controller,['fisico','consultam'],true)?'open':''?>>
            <summary><i class="fas fa-stethoscope" aria-hidden="true"></i><span><?=$role==='Pediatra'?'Pediatría':'Medicina general'?></span><i class="fas fa-chevron-down disclosure-arrow" aria-hidden="true"></i></summary>
            <div class="nav-sublist"><?php $nav('Examen físico','Fisico','clipboard',$controller==='fisico'); $nav('Consultas',$role==='Pediatra'?'ConsultaM/pediatria':'ConsultaM','file-medical-alt',$controller==='consultam' && ($role==='Pediatra' || $method!=='pediatria')); if($role==='Administrador Consultorio'){$nav('Consultas de pediatría','ConsultaM/pediatria','child',$controller==='consultam' && $method==='pediatria');} ?></div>
        </details>
        <?php endif; ?>
        <?php if(in_array($role,['Odontologo','Administrador Consultorio'],true)): ?>
        <details class="nav-group" <?=in_array($controller,['bucal','odontograma','consultao'],true)?'open':''?>>
            <summary><i class="fas fa-tooth" aria-hidden="true"></i><span>Odontología</span><i class="fas fa-chevron-down disclosure-arrow" aria-hidden="true"></i></summary>
            <div class="nav-sublist"><?php $nav('Examen bucal','Bucal','clipboard',$controller==='bucal'); $nav('Odontograma','Odontograma','teeth-open',$controller==='odontograma'); $nav('Consultas','ConsultaO','file-medical-alt',$controller==='consultao'); ?></div>
        </details>
        <?php endif; ?>
        <?php if($role==='Psicologo'): ?>
        <details class="nav-group" open>
            <summary><i class="fas fa-brain" aria-hidden="true"></i><span>Psicología</span><i class="fas fa-chevron-down disclosure-arrow" aria-hidden="true"></i></summary>
            <div class="nav-sublist"><?php $nav('Evaluación psicológica','Hpsicologia','clipboard',$controller==='hpsicologia'); $nav('Consultas','ConsultaP','file-medical-alt',$controller==='consultap'); ?></div>
        </details>
        <?php elseif($role!=='Recepcion'): $nav('Imprimir historial','Impresion','print',$controller==='impresion'); endif; ?>
        </div>
        <?php endif; ?>
    </nav>
    <div class="sidebar-bottom"><i class="fas fa-heartbeat" aria-hidden="true"></i><span>Cuidar empieza<br><strong>por una buena atención.</strong></span></div>
</aside>
<div class="app-body">
    <header class="app-topbar">
        <div class="topbar-location"><button class="icon-button nav-toggle" type="button" aria-label="Abrir menú" aria-controls="app-navigation" aria-expanded="false"><i class="fas fa-bars" aria-hidden="true"></i></button><span>Atención clínica <i class="fas fa-chevron-right" aria-hidden="true"></i> <strong><?=html_escape($clinical_context?'Historial clínico':($controller==='informe'?'Informes':'Espacio de trabajo'))?></strong></span></div>
        <div class="global-search" role="search">
            <label for="buscador-global" class="sr-only">Buscar paciente por nombre, CI o número de historial</label>
            <i class="fas fa-search" aria-hidden="true"></i>
            <input type="search" id="buscador-global" class="form-control" placeholder="Buscar paciente…" autocomplete="off" spellcheck="false" maxlength="100" role="combobox" aria-expanded="false" aria-controls="buscador-lista" aria-autocomplete="list" aria-describedby="buscador-ayuda">
            <kbd class="search-key" aria-hidden="true">/</kbd>
            <span id="buscador-ayuda" class="sr-only">Escribe al menos dos caracteres (nombre, CI o historial). Usa las flechas para elegir un resultado y Enter para abrir su historial. Pulsa la tecla barra diagonal para llegar a este campo.</span>
            <ul id="buscador-lista" class="search-results" role="listbox" aria-label="Resultados de la búsqueda" hidden></ul>
            <div class="sr-only" role="status" aria-live="polite" id="buscador-estado"></div>
        </div>
        <div class="topbar-user"><button type="button" class="icon-button theme-toggle" data-theme-toggle aria-pressed="false" aria-label="Cambiar a modo oscuro" title="Modo oscuro"><i class="fas fa-moon theme-moon" aria-hidden="true"></i><i class="fas fa-sun theme-sun" aria-hidden="true"></i></button><span class="avatar" aria-hidden="true"><?=html_escape(mb_strtoupper(mb_substr($firstName ?: $name,0,1)))?></span><span class="user-details"><strong><?=html_escape(trim($this->session->userdata('nombre').' '.$this->session->userdata('paterno')))?></strong><small><?=html_escape($role==='Recepcion'?'Recepción':$role)?></small></span><form method="post" action="<?=base_url('Login/salir')?>" style="display:inline;margin:0"><?=poli_csrf_field()?><button type="submit" class="icon-button sign-out" aria-label="Cerrar sesión" title="Cerrar sesión"><i class="fas fa-sign-out-alt" aria-hidden="true"></i></button></form></div>
    </header>
    <main id="main-content" class="app-main" tabindex="-1">
        <div class="page-heading"><div><p class="eyebrow"><?=$clinical_context?'ATENCIÓN DEL PACIENTE':'POLICONSULTORIO POLICIAL'?></p><h1><?=html_escape($title)?></h1><p class="page-description"><?=html_escape($description)?></p></div><div class="today-label"><i class="far fa-calendar-alt" aria-hidden="true"></i><?=date('j').' de '.$months[(int)date('n')-1].', '.date('Y')?></div></div>
        <?php if($clinical_context && $record): ?>
        <section class="patient-context" aria-label="Paciente seleccionado"><span class="context-icon"><i class="fas fa-user" aria-hidden="true"></i></span><div><span class="eyebrow">HISTORIAL <?=html_escape($record['codigo'])?></span><strong><?=html_escape(trim(($patient['nombre']??'Paciente').' '.($patient['apellido_paterno']??'').' '.($patient['apellido_materno']??'')))?></strong><small>CI: <?=html_escape($patient['ci']??'Sin registro')?> <span>·</span> <?=html_escape(ucfirst(strtolower($history[1])))?></small></div><a href="<?=base_url($history[1]==='ASEGURADO'?'Paciente/listasegurado':($history[1]==='BENEFICIARIO'?'Paciente/listabeneficiario':'Paciente/listaparticular'))?>" class="btn btn-light"><i class="fas fa-exchange-alt" aria-hidden="true"></i> Cambiar paciente</a></section>
        <?php endif; ?>
        <div class="workspace-content<?=$clinical_context?' record-view':''?>">
        <?php if($message=$this->session->flashdata('ui_success')): ?><div class="feedback-message feedback-success" role="status"><i class="fas fa-check-circle" aria-hidden="true"></i><span><?=html_escape($message)?></span><button type="button" aria-label="Cerrar aviso" data-dismiss-feedback><i class="fas fa-times" aria-hidden="true"></i></button></div><?php endif; ?>
        <?php if($message=$this->session->flashdata('ui_error')): ?><div class="feedback-message feedback-error" role="alert"><i class="fas fa-exclamation-circle" aria-hidden="true"></i><span><?=html_escape($message)?></span><button type="button" aria-label="Cerrar aviso" data-dismiss-feedback><i class="fas fa-times" aria-hidden="true"></i></button></div><?php endif; ?>
