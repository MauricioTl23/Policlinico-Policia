<?php $date=function($v){return $v?date('d/m/Y H:i',strtotime($v)):'Todavía no disponible';}; ?>
<section class="card"><div class="card-header"><h2 class="card-title">Copias de seguridad</h2></div><div class="card-body">
<div class="alert alert-<?=html_escape($backup['level'])?>" role="status"><?=html_escape($backup['message'])?></div>
<dl><dt>Última copia automática en esta PC</dt><dd><?=html_escape($date($backup['local_at']))?></dd><dt>Última restauración comprobada</dt><dd><?=html_escape($date($backup['restore_at']))?></dd></dl>
<?php if($backup['error']): ?><div class="alert alert-danger" role="alert"><?=html_escape($backup['error'])?></div><?php endif; ?>
<p>El sistema guarda automáticamente una copia cifrada en la computadora principal, inicialmente cada cuatro horas mientras el servicio esté activo. Comprueba su recuperación en una base temporal.</p>
<hr><h3>Copia manual al USB</h3>
<p>El administrador o el encargado de mantenimiento se encarga de guardar una copia fuera de la computadora principal. No necesitas configurar ni vincular el USB con el sistema.</p>
<ol><li>Conecta el USB a la computadora desde la que estás usando el sistema.</li><li>Pulsa <strong>Descargar última copia</strong>.</li><li>Guarda el archivo en el USB, o muévelo desde Descargas cuando termine.</li><li>Comprueba que el archivo esté en el USB y expulsa el dispositivo de forma segura.</li></ol>
<?php if($backup['downloadable']): ?>
<form method="post" action="<?=html_escape(base_url('Respaldos/descargar'))?>">
<?=poli_csrf_field()?>
<button class="btn btn-primary" type="submit"><i class="fas fa-download" aria-hidden="true"></i> Descargar última copia</button>
</form>
<?php else: ?><p class="text-muted">La descarga estará disponible después de completar el primer respaldo verificado.</p><?php endif; ?>
<p class="mt-3"><small>La descarga contiene el respaldo cifrado, no la clave de recuperación. El sistema no puede confirmar que guardaste el archivo en el USB.</small></p>
<p>El ingeniero debe guardar la clave de recuperación por separado, en un lugar seguro. La necesitará para recuperar la información si falla la computadora principal.</p>
</div></section>
