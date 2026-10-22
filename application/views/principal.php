<?php
$counts = $this->db->query("SELECT COUNT(*) AS total, COUNT(*) FILTER (WHERE tipo='ASEGURADO') AS asegurados, COUNT(*) FILTER (WHERE tipo='BENEFICIARIO') AS beneficiarios, COUNT(*) FILTER (WHERE tipo IN ('PARTICULAR','ESTUDIANTE')) AS particulares FROM medic.historial WHERE anulado_at IS NULL")->row_array();
$today = $this->db->query("SELECT COUNT(DISTINCT fk_id_historial) AS total FROM medic.consulta_signo_vital WHERE fecha::date=CURRENT_DATE")->row_array();
$visits=$this->db->query("SELECT d.day::date AS fecha, COUNT(DISTINCT v.fk_id_historial) AS total FROM generate_series(CURRENT_DATE-6,CURRENT_DATE,'1 day'::interval) d(day) LEFT JOIN medic.consulta_signo_vital v ON v.fecha::date=d.day::date GROUP BY d.day ORDER BY d.day")->result_array();
$maximum=max(1,...array_map(function($day){return (int)$day['total'];},$visits));
$role=(string)$this->session->userdata('rol');
$name=trim((string)$this->session->userdata('nombre'));
$hour=(int)date('G'); $greeting=$hour<12?'Buenos días':($hour<19?'Buenas tardes':'Buenas noches');
$days=['dom','lun','mar','mié','jue','vie','sáb'];
$totalWeek=array_sum(array_column($visits,'total'));
?>
<?php if($role==='Administrador Consultorio'): $this->load->helper('respaldos');$backup=poli_backup_status();if($backup['level']!=='success'): ?>
<div class="alert alert-<?=html_escape($backup['level'])?>" role="alert"><?=html_escape($backup['message'])?> <a href="<?=html_escape(base_url('Respaldos'))?>">Ver respaldos</a></div>
<?php endif;endif; ?>
<?php if($role==='Administrador Consultorio' && ENVIRONMENT==='production' && parse_url(base_url(),PHP_URL_SCHEME)!=='https'): ?>
<div class="alert alert-warning" role="alert"><strong>Conexión sin cifrar.</strong> Este sistema se abre con http://, por lo que las contraseñas y los datos clínicos viajan sin protección por la red. Configura HTTPS y actualiza APP_BASE_URL antes del uso real.</div>
<?php endif; ?>
<section class="welcome-banner">
    <div class="welcome-copy"><span class="hero-kicker"><span class="unit-dot"></span> LISTOS PARA CUIDAR</span><h2><?=html_escape($greeting)?><?= $name ? ', '.html_escape(mb_convert_case(mb_strtolower($name),MB_CASE_TITLE)) : ''?>.</h2><p>Cada atención cuenta.<br>Encuentra un paciente y continúa con su historia de salud.</p><a class="btn hero-action" href="<?=base_url('Paciente/listaparticular')?>"><i class="fas fa-search" aria-hidden="true"></i> Buscar un paciente <i class="fas fa-arrow-right" aria-hidden="true"></i></a></div>
    <div class="hero-emblem" aria-hidden="true"><span class="emblem-orbit"></span><span class="emblem-orbit second"></span><span class="hero-shield"><img src="<?=base_url('assets/img/polisalud-escudo-sm.png')?>" alt="" width="86" height="107"></span><span class="emblem-caption">SALUD Y BIENESTAR</span></div>
</section>
<section class="stats-grid" aria-label="Resumen de actividad">
    <article class="stat-card"><div class="stat-top"><span>Pacientes atendidos hoy</span><span class="stat-icon teal"><i class="fas fa-stethoscope" aria-hidden="true"></i></span></div><strong><?=number_format((int)$today['total'],0,',','.')?></strong><small>Con signos vitales registrados</small></article>
    <article class="stat-card"><div class="stat-top"><span>Historiales clínicos</span><span class="stat-icon blue"><i class="fas fa-folder-open" aria-hidden="true"></i></span></div><strong><?=number_format((int)$counts['total'],0,',','.')?></strong><small>Registrados en el policonsultorio</small></article>
    <article class="stat-card"><div class="stat-top"><span>Asegurados</span><span class="stat-icon lavender"><i class="fas fa-id-card" aria-hidden="true"></i></span></div><strong><?=number_format((int)$counts['asegurados'],0,',','.')?></strong><small>Con historial clínico abierto</small></article>
    <article class="stat-card"><div class="stat-top"><span>Beneficiarios</span><span class="stat-icon peach"><i class="fas fa-users" aria-hidden="true"></i></span></div><strong><?=number_format((int)$counts['beneficiarios'],0,',','.')?></strong><small>Familia policial que acompañamos</small></article>
</section>
<div class="dashboard-grid">
    <section class="dashboard-panel quick-panel"><div class="section-heading"><div><p class="eyebrow">CONTINÚA TU JORNADA</p><h2>¿Qué necesitas hacer?</h2></div><span class="section-icon"><i class="fas fa-arrow-right" aria-hidden="true"></i></span></div>
        <a class="quick-action" href="<?=base_url('Paciente/listasegurado')?>"><span class="action-icon teal"><i class="fas fa-id-card" aria-hidden="true"></i></span><span><strong>Atender a un asegurado</strong><small>Busca al personal policial y abre su historial.</small></span><i class="fas fa-chevron-right" aria-hidden="true"></i></a>
        <a class="quick-action" href="<?=base_url('Paciente/listabeneficiario')?>"><span class="action-icon peach"><i class="fas fa-users" aria-hidden="true"></i></span><span><strong>Atender a un beneficiario</strong><small>Accede a la información del grupo familiar.</small></span><i class="fas fa-chevron-right" aria-hidden="true"></i></a>
        <a class="quick-action" href="<?=base_url('Paciente/listaparticular')?>"><span class="action-icon blue"><i class="fas fa-user-plus" aria-hidden="true"></i></span><span><strong>Registrar a un nuevo paciente</strong><small>Crea un historial para particulares o estudiantes.</small></span><i class="fas fa-chevron-right" aria-hidden="true"></i></a>
    </section>
    <section class="dashboard-panel activity-panel"><div class="section-heading"><div><p class="eyebrow">ÚLTIMOS 7 DÍAS</p><h2>Atención en el policonsultorio</h2></div></div><div class="activity-total"><strong><?=$totalWeek?></strong><span>atenciones diarias<br>con signos vitales</span></div>
        <div class="activity-chart" role="img" aria-label="Atenciones por día de los últimos siete días: <?=html_escape(implode(', ',array_map(function($d){return date('d/m',strtotime($d['fecha'])).': '.$d['total'];},$visits)))?>">
        <?php foreach($visits as $day): $isToday=$day['fecha']===date('Y-m-d'); ?><div class="chart-column <?=$isToday?'is-today':''?>"><span class="chart-value"><?=$day['total']?></span><div class="chart-track"><span style="height:<?=max(3,((int)$day['total']/$maximum)*100)?>%"></span></div><small><?=$isToday?'Hoy':$days[(int)date('w',strtotime($day['fecha']))]?></small></div><?php endforeach; ?>
        </div><p class="chart-footnote"><span class="legend-dot"></span> Pacientes distintos por día. Una persona puede atenderse en varios días.</p>
    </section>
</div>
<section class="journey-tip"><span class="tip-icon"><i class="far fa-lightbulb" aria-hidden="true"></i></span><div><strong>Un recorrido simple para cada atención</strong><p>Busca al paciente, abre su historial y selecciona la sección que necesitas en el menú. Registra una nueva atención desde el botón «Nueva consulta».</p></div></section>
