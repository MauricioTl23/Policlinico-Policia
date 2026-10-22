<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<section class="card record-card help-card"><div class="card-body">
  <div class="record-intro"><h2 class="record-heading">¿En qué te ayudamos?</h2><p class="record-hint">Pasos cortos para las tareas de cada día. Busca una tarea o descarga la guía para tenerla impresa.</p></div>
  <div class="help-tools">
    <div class="help-find"><label for="ayuda-filtro" class="sr-only">Buscar en la ayuda</label><i class="fas fa-search" aria-hidden="true"></i><input type="search" id="ayuda-filtro" class="form-control" placeholder="Buscar una tarea: registrar, consulta, contraseña…" autocomplete="off"></div>
    <form method="post" action="<?=base_url('Ayuda/guia')?>"><?=poli_csrf_field()?><button class="btn btn-primary" type="submit"><i class="fas fa-file-pdf" aria-hidden="true"></i> Descargar la guía en PDF</button></form>
  </div>
  <p id="ayuda-vacio" class="alta-empty" role="status" hidden><i class="fas fa-info-circle" aria-hidden="true"></i> No encontramos tareas con ese texto. Prueba con otra palabra.</p>
</div></section>
<?php foreach($secciones as $seccion): ?>
<section class="card alta-section help-section"><div class="card-body">
  <h2 class="alta-title"><span class="alta-step"><i class="fas fa-life-ring" aria-hidden="true"></i></span> <?=html_escape($seccion['titulo'])?></h2>
  <p class="alta-hint"><?=html_escape($seccion['resumen'])?></p>
  <?php foreach($seccion['tareas'] as $tarea): ?>
  <details class="help-task"><summary><?=html_escape($tarea['titulo'])?></summary>
    <ol><?php foreach($tarea['pasos'] as $paso): ?><li><?=html_escape($paso)?></li><?php endforeach; ?></ol>
    <?php if(!empty($tarea['enlace'])): ?><a class="btn btn-light" href="<?=html_escape(base_url($tarea['enlace'][0]))?>"><i class="fas fa-arrow-right" aria-hidden="true"></i> <?=html_escape($tarea['enlace'][1])?></a><?php endif; ?>
  </details>
  <?php endforeach; ?>
</div></section>
<?php endforeach; ?>
<section class="card alta-section help-section"><div class="card-body">
  <h2 class="alta-title"><span class="alta-step"><i class="fas fa-question" aria-hidden="true"></i></span> Preguntas frecuentes</h2>
  <?php foreach($faq as $item): ?>
  <details class="help-task"><summary><?=html_escape($item['p'])?></summary><p><?=html_escape($item['r'])?></p></details>
  <?php endforeach; ?>
</div></section>
