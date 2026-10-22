<?php
$role='Recepcion';
$name=trim((string)$this->session->userdata('nombre'));
?>
<section class="welcome-banner">
    <div class="welcome-copy"><span class="hero-kicker"><span class="unit-dot"></span> RECEPCIÓN</span><h2>Bienvenido<?= $name ? ', '.html_escape($name) : ''?>.</h2><p>Prepara el registro de cada paciente.<br>Busca su ficha o registra a un particular o estudiante.</p><a class="btn hero-action" href="<?=base_url('Paciente/listaparticular')?>"><i class="fas fa-search" aria-hidden="true"></i> Buscar o registrar paciente <i class="fas fa-arrow-right" aria-hidden="true"></i></a></div>
    <div class="hero-emblem" aria-hidden="true"><span class="emblem-orbit"></span><span class="emblem-orbit second"></span><span class="hero-shield"><img src="<?=base_url('assets/img/polisalud-escudo-sm.png')?>" alt="" width="86" height="107"></span><span class="emblem-caption">REGISTRO DE PACIENTES</span></div>
</section>
<section class="dashboard-panel quick-panel"><div class="section-heading"><div><p class="eyebrow">REGISTRO Y CONTACTO</p><h2>¿Qué necesitas hacer?</h2></div></div>
    <a class="quick-action" href="<?=base_url('Paciente/listasegurado')?>"><span class="action-icon teal"><i class="fas fa-id-card" aria-hidden="true"></i></span><span><strong>Buscar un asegurado</strong><small>Abre su ficha a partir del padrón de personal existente.</small></span><i class="fas fa-chevron-right" aria-hidden="true"></i></a>
    <a class="quick-action" href="<?=base_url('Paciente/listabeneficiario')?>"><span class="action-icon peach"><i class="fas fa-users" aria-hidden="true"></i></span><span><strong>Buscar un beneficiario</strong><small>Abre su ficha a partir del grupo familiar registrado.</small></span><i class="fas fa-chevron-right" aria-hidden="true"></i></a>
    <a class="quick-action" href="<?=base_url('Paciente/listaparticular')?>"><span class="action-icon blue"><i class="fas fa-user-plus" aria-hidden="true"></i></span><span><strong>Particulares y estudiantes</strong><small>Registra pacientes y actualiza sus datos generales y contactos.</small></span><i class="fas fa-chevron-right" aria-hidden="true"></i></a>
</section>
<section class="journey-tip"><span class="tip-icon"><i class="far fa-lightbulb" aria-hidden="true"></i></span><div><strong>Una ficha completa facilita la atención</strong><p>Comprueba el CI antes de registrar una persona. En su ficha encontrarás los datos generales, familiares y la persona responsable. La información del padrón policial se consulta sin modificarla.</p></div></section>
