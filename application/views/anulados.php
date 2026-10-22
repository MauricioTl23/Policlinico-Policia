<?php defined('BASEPATH') OR exit('No direct script access allowed');
$tipos=array('ASEGURADO'=>'Asegurado','BENEFICIARIO'=>'Beneficiario','PARTICULAR'=>'Particular','ESTUDIANTE'=>'Estudiante');
?>
<section class="card"><div class="card-header"><h2 class="card-title">Historiales anulados</h2><p>Historiales abiertos por error. No aparecen en los directorios ni en los conteos y se pueden restaurar.</p></div><div class="card-body">
<div class="table-responsive"><table class="table table-striped"><thead><tr><th>Historial</th><th>Paciente</th><th>Anulación</th><th>Motivo</th><th>Acciones</th></tr></thead><tbody>
<?php foreach($lista as $r): ?>
<tr><td><strong><?=html_escape($r['codigo'])?></strong><br><small><?=html_escape($tipos[$r['tipo']]??$r['tipo'])?></small></td>
<td><?=html_escape(trim($r['nombre'].' '.$r['paterno'].' '.$r['materno']))?><br><small>CI <?=html_escape($r['ci']?:'sin registro')?></small></td>
<td><?=html_escape($r['anulado_local'])?><br><small><?=html_escape($r['anulado_por_nombre']?:'Cuenta ya no disponible')?></small></td>
<td><?=html_escape($r['anulado_motivo'])?></td>
<td><form method="post" action="<?=base_url('Paciente/restaurarHistorial/'.(int)$r['id_historial'])?>"><?=poli_csrf_field()?><button class="btn btn-light" type="submit" onclick="return confirm('¿Restaurar el historial <?=html_escape($r['codigo'])?>?')"><i class="fas fa-undo" aria-hidden="true"></i> Restaurar</button></form></td></tr>
<?php endforeach; ?>
<?php if(!$lista): ?><tr class="record-empty"><td colspan="5">No hay historiales anulados.</td></tr><?php endif; ?>
</tbody></table></div></div></section>
