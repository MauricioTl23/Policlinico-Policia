<?php $date=function($v){return $v?date('d/m/Y H:i',strtotime($v)):'Todavía no disponible';}; ?>
<section class="card"><div class="card-header"><h2 class="card-title">Protección de la información</h2></div><div class="card-body">
<div class="alert alert-<?=html_escape($backup['level'])?>" role="status"><?=html_escape($backup['message'])?></div>
<dl><dt>Última copia local verificada</dt><dd><?=html_escape($date($backup['local_at']))?></dd><dt>Última restauración comprobada</dt><dd><?=html_escape($date($backup['restore_at']))?></dd><dt>Última copia en el USB</dt><dd><?=html_escape($date($backup['usb_at']))?></dd></dl>
<?php if($backup['error']): ?><div class="alert alert-danger" role="alert"><?=html_escape($backup['error'])?></div><?php endif; ?>
<?php if($backup['usb_error']): ?><div class="alert alert-warning"><?=html_escape($backup['usb_error'])?></div><?php endif; ?>
<p>Se preparan copias con la frecuencia configurada, inicialmente cada cuatro horas, mientras el servicio de respaldos está activo. Cada nueva copia se cifra y se restaura en una base temporal para comprobar su recuperación.</p>
<p>Conecta el USB de respaldos para completar la copia externa. Espera a que la copia haya terminado y expulsa el dispositivo de forma segura antes de retirarlo.</p>
<p>El ingeniero debe conservar una copia de la clave de recuperación en un lugar seguro separado del equipo y del USB. Sin esa clave no se pueden recuperar los respaldos cifrados.</p>
<small>La frecuencia y la conservación pueden ajustarse con el ingeniero. Esta pantalla no permite descargar datos clínicos ni sobrescribir la base de trabajo.</small>
</div></section>
