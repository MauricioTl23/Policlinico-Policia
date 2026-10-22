<?php defined('BASEPATH') OR exit('No direct script access allowed');
$nombre=trim($r['nombre'].' '.$r['paterno'].' '.$r['materno']);
$tipos=array('ASEGURADO'=>'Asegurado','BENEFICIARIO'=>'Beneficiario','PARTICULAR'=>'Particular','ESTUDIANTE'=>'Estudiante');
$puede=((int)$atenciones===0);
?>
<div class="alta-form">
<a href="<?=base_url('Menu/datosPaciente/'.(int)$r['id_historial'])?>" class="alta-back"><i class="fas fa-arrow-left" aria-hidden="true"></i> Volver a datos del paciente</a>
<?php if($errors): ?><div class="feedback-message feedback-error" role="alert"><i class="fas fa-exclamation-circle" aria-hidden="true"></i><span>No se anuló el historial. Revisa el mensaje marcado.</span></div><?php endif; ?>
<section class="card alta-section"><div class="card-body">
  <h2 class="alta-title"><span class="alta-step">1</span> Historial a anular</h2>
  <div class="alta-choice" style="cursor:default"><span><strong><?=html_escape($nombre)?></strong><small>Historial <?=html_escape($r['codigo'])?> · <?=html_escape($tipos[$r['tipo']]??$r['tipo'])?> · CI <?=html_escape($r['ci']?:'sin registro')?> · Abierto el <?=html_escape($r['fecha_apertura'])?></small></span></div>
  <?php if($puede): ?>
  <p class="alta-hint" style="margin-top:16px">Anula un historial abierto por error. Deja de aparecer en los directorios y en los conteos, pero no se borra: el administrador puede restaurarlo desde «Historiales anulados».</p>
  <?php else: ?>
  <p class="alta-empty" role="alert"><i class="fas fa-ban" aria-hidden="true"></i> Este historial tiene <?=(int)$atenciones?> registro(s) de atención (signos vitales, consultas o evaluaciones). Por seguridad clínica solo se pueden anular historiales sin atenciones.</p>
  <?php endif; ?>
</div></section>
<?php if($puede): ?>
<form action="<?=base_url('Paciente/guardarAnulacion')?>" method="post" autocomplete="off" novalidate>
<?=poli_csrf_field()?>
<section class="card alta-section"><div class="card-body">
  <h2 class="alta-title"><span class="alta-step">2</span> Motivo</h2>
  <p class="alta-hint">Queda guardado junto con tu nombre y la fecha. Explica con claridad qué ocurrió (mínimo 10 caracteres).</p>
  <div><label for="motivo">Motivo de la anulación</label>
  <textarea class="form-control<?=isset($errors['motivo'])?' is-invalid':''?>" id="motivo" name="motivo" rows="3" maxlength="500" required placeholder="Ej. Se abrió el historial de otra persona por equivocación."><?=html_escape($v['motivo']??'')?></textarea>
  <?=isset($errors['motivo'])?'<span class="alta-error" role="alert">'.html_escape($errors['motivo']).'</span>':''?></div>
  <label class="alta-choice" style="margin-top:18px"><input type="checkbox" name="confirmar" value="SI" required <?=($v['confirmar']??'')==='SI'?'checked':''?>><span><strong>Confirmo que este historial se abrió por error</strong><small>Podrás restaurarlo si hace falta.</small></span></label>
  <?=isset($errors['confirmar'])?'<span class="alta-error" role="alert">'.html_escape($errors['confirmar']).'</span>':''?>
</div></section>
<div class="alta-actions"><button class="btn btn-danger" type="submit"><i class="fas fa-ban" aria-hidden="true"></i> Anular historial</button><a class="btn btn-light" href="<?=base_url('Menu/datosPaciente/'.(int)$r['id_historial'])?>">Cancelar</a></div>
</form>
<?php else: ?>
<div class="alta-actions"><a class="btn btn-light" href="<?=base_url('Menu/datosPaciente/'.(int)$r['id_historial'])?>">Volver</a></div>
<?php endif; ?>
</div>
