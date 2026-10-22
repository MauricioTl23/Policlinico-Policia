<?php
$ops=array('INSERT'=>'Creación','UPDATE'=>'Modificación','DELETE'=>'Eliminación');
$link=function($page)use($filtros){$query=$filtros;$query['pagina']=$page;return base_url('Bitacora').'?'.http_build_query($query);};
?>
<div class="directory-actions" style="margin-bottom:18px"><a class="btn <?=true?'btn-primary':'btn-light'?>" href="<?=base_url('Bitacora')?>"><i class="fas fa-edit" aria-hidden="true"></i> Cambios de datos</a><a class="btn <?=false?'btn-primary':'btn-light'?>" href="<?=base_url('Bitacora/accesos')?>"><i class="fas fa-key" aria-hidden="true"></i> Accesos al sistema</a></div>
<section class="card"><div class="card-header"><h2 class="card-title">Actividad del sistema</h2><p>Revisa la autoría y los campos afectados por cada cambio. Los horarios corresponden a Bolivia.</p></div><div class="card-body">
<form method="get" action="<?=html_escape(base_url('Bitacora'))?>">
<div class="form-row">
<div class="form-group col-md-3"><label for="desde">Desde</label><input type="date" id="desde" name="desde" class="form-control" value="<?=html_escape($filtros['desde'])?>" required></div>
<div class="form-group col-md-3"><label for="hasta">Hasta</label><input type="date" id="hasta" name="hasta" class="form-control" value="<?=html_escape($filtros['hasta'])?>" max="<?=date('Y-m-d')?>" required></div>
<div class="form-group col-md-3"><label for="operacion">Acción</label><select id="operacion" name="operacion" class="form-control"><option value="">Todas</option><?php foreach($ops as $value=>$label): ?><option value="<?=$value?>" <?=$filtros['operacion']===$value?'selected':''?>><?=$label?></option><?php endforeach; ?></select></div>
<div class="form-group col-md-3"><label for="tabla">Apartado</label><select id="tabla" name="tabla" class="form-control"><option value="">Todos</option><?php foreach($tablas as $value=>$label): ?><option value="<?=html_escape($value)?>" <?=$filtros['tabla']===$value?'selected':''?>><?=html_escape($label)?></option><?php endforeach; ?></select></div>
</div><div class="form-row">
<div class="form-group col-md-3"><label for="cuenta">N.º de cuenta</label><input type="text" inputmode="numeric" pattern="[1-9][0-9]{0,18}" maxlength="19" id="cuenta" name="cuenta" class="form-control" value="<?=html_escape($filtros['cuenta'])?>" placeholder="Todas las cuentas"></div>
<div class="form-group col-md-3"><label for="historial">N.º interno de historial</label><input type="text" inputmode="numeric" pattern="[1-9][0-9]{0,18}" maxlength="19" id="historial" name="historial" class="form-control" value="<?=html_escape($filtros['historial'])?>" placeholder="Todos los historiales"></div>
<div class="form-group col-md-6 align-self-end"><button class="btn btn-primary" type="submit">Consultar actividad</button> <a class="btn btn-light" href="<?=base_url('Bitacora')?>">Limpiar filtros</a></div>
</div></form>
<p role="status"><strong><?=number_format($total,0,',','.')?></strong> eventos · Página <?=$pagina?> de <?=$paginas?> · Hasta 50 eventos por página.</p>
<div class="table-responsive"><table class="table table-striped"><thead><tr><th>Fecha y evento</th><th>Responsable</th><th>Acción y registro</th><th>Campos afectados</th></tr></thead><tbody>
<?php foreach($eventos as $event): $actor=$event['actor']; ?>
<tr><td><?=html_escape($event['fecha_local'])?><br><small>Evento #<?=html_escape($event['evento'])?></small></td>
<td><?php if($actor): ?><strong><?=html_escape($actor['nombre']??'Cuenta identificada')?></strong><br><?=html_escape($actor['correo']??'')?><br><small><?=html_escape(($actor['rol']??'')==='Recepcion'?'Recepción':($actor['rol']??''))?> · Cuenta #<?=html_escape($actor['cuenta']??'')?></small><?php else: ?><strong>Operación técnica</strong><br><small>Conexión directa a la base de datos, sin una cuenta de la aplicación.</small><?php endif; ?></td>
<td><strong><?=html_escape($ops[$event['operacion']]??$event['operacion'])?></strong><br><?=html_escape($tablas[$event['tabla']]??$event['tabla'])?> #<?=html_escape($event['registro'])?><?php if($event['historial_referencia']): ?><br><small>Historial interno #<?=html_escape($event['historial_referencia'])?></small><?php endif; ?><br><small><?=html_escape($event['ruta']?:'Mantenimiento de base de datos')?></small></td>
<td><?=html_escape(implode(', ',array_map(function($field){return str_replace('_',' ',$field);},$event['campos'])))?></td></tr>
<?php endforeach; ?>
<?php if(!$eventos): ?><tr><td colspan="4">No hay cambios registrados para estos filtros.</td></tr><?php endif; ?>
</tbody></table></div>
<nav aria-label="Páginas de la bitácora"><?php if($pagina>1): ?><a class="btn btn-light" href="<?=html_escape($link($pagina-1))?>">Anterior</a><?php endif; ?> <?php if($pagina<$paginas): ?><a class="btn btn-light" href="<?=html_escape($link($pagina+1))?>">Siguiente</a><?php endif; ?></nav>
<p class="text-muted mt-3">La bitácora conserva los cambios desde su activación. Una operación puede generar varios eventos relacionados. Se registran los nombres de los campos afectados; las contraseñas y el contenido de las consultas se mantienen fuera de esta pantalla. Las correcciones se realizan desde el formulario correspondiente y generan un nuevo evento.</p>
</div></section>
