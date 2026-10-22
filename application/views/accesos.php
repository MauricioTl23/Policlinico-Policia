<?php
$labels=array('correcto'=>array('Ingreso correcto','success'),'fallido'=>array('Intento fallido','danger'),'bloqueado'=>array('Bloqueado temporalmente','warning'),'salida'=>array('Cierre de sesión','secondary'),'desbloqueado'=>array('Desbloqueo por administrador','info'));
$link=function($page)use($filtros){$query=$filtros;$query['pagina']=$page;return base_url('Bitacora/accesos').'?'.http_build_query($query);};
?>
<div class="directory-actions" style="margin-bottom:18px"><a class="btn <?=false?'btn-primary':'btn-light'?>" href="<?=base_url('Bitacora')?>"><i class="fas fa-edit" aria-hidden="true"></i> Cambios de datos</a><a class="btn <?=true?'btn-primary':'btn-light'?>" href="<?=base_url('Bitacora/accesos')?>"><i class="fas fa-key" aria-hidden="true"></i> Accesos al sistema</a></div>
<section class="card"><div class="card-header"><h2 class="card-title">Accesos al sistema</h2><p>Quién ingresó, cuándo y desde qué equipo. Los intentos fallidos repetidos bloquean el acceso durante 15 minutos. Los horarios corresponden a Bolivia.</p></div><div class="card-body">
<form method="get" action="<?=html_escape(base_url('Bitacora/accesos'))?>">
<div class="form-row">
<div class="form-group col-md-3"><label for="desde">Desde</label><input type="date" id="desde" name="desde" class="form-control" value="<?=html_escape($filtros['desde'])?>" required></div>
<div class="form-group col-md-3"><label for="hasta">Hasta</label><input type="date" id="hasta" name="hasta" class="form-control" value="<?=html_escape($filtros['hasta'])?>" max="<?=date('Y-m-d')?>" required></div>
<div class="form-group col-md-3"><label for="resultado">Resultado</label><select id="resultado" name="resultado" class="form-control"><option value="">Todos</option><?php foreach($labels as $value=>$label): ?><option value="<?=$value?>" <?=$filtros['resultado']===$value?'selected':''?>><?=html_escape($label[0])?></option><?php endforeach; ?></select></div>
<div class="form-group col-md-3"><label for="cuenta">Cuenta</label><input type="text" id="cuenta" name="cuenta" class="form-control" maxlength="255" value="<?=html_escape($filtros['cuenta'])?>" placeholder="Parte del correo"></div>
</div><div class="form-row"><div class="form-group col-md-12"><button class="btn btn-primary" type="submit">Consultar accesos</button> <a class="btn btn-light" href="<?=base_url('Bitacora/accesos')?>">Limpiar filtros</a></div></div></form>
<p role="status"><strong><?=number_format($total,0,',','.')?></strong> eventos · Página <?=$pagina?> de <?=$paginas?> · Hasta 50 eventos por página.</p>
<div class="table-responsive"><table class="table table-striped"><thead><tr><th>Fecha</th><th>Cuenta</th><th>Resultado</th><th>Equipo</th></tr></thead><tbody>
<?php foreach($eventos as $event): $label=$labels[$event['resultado']]??array($event['resultado'],'secondary'); ?>
<tr><td><?=html_escape($event['fecha_local'])?></td><td><?=html_escape($event['cuenta_texto']!==''?$event['cuenta_texto']:'(sin cuenta)')?><?php if($event['cuenta_id']): ?><br><small>Cuenta #<?=html_escape($event['cuenta_id'])?></small><?php endif; ?><?php if(!empty($event['detalle'])): ?><br><small><?=html_escape($event['detalle'])?></small><?php endif; ?></td>
<td><span class="badge badge-<?=html_escape($label[1])?>"><?=html_escape($label[0])?></span></td><td><?=html_escape($event['ip'])?><?php if($event['navegador']): ?><br><small title="<?=html_escape($event['navegador'])?>"><?=html_escape(mb_strimwidth($event['navegador'],0,60,'…','UTF-8'))?></small><?php endif; ?></td></tr>
<?php endforeach; ?>
<?php if(!$eventos): ?><tr class="record-empty"><td colspan="4">No hay accesos registrados para estos filtros.</td></tr><?php endif; ?>
</tbody></table></div>
<nav aria-label="Páginas de accesos"><?php if($pagina>1): ?><a class="btn btn-light" href="<?=html_escape($link($pagina-1))?>">Anterior</a><?php endif; ?> <?php if($pagina<$paginas): ?><a class="btn btn-light" href="<?=html_escape($link($pagina+1))?>">Siguiente</a><?php endif; ?></nav>
<p class="text-muted mt-3">Nunca se guardan contraseñas. Los registros de accesos se conservan 400 días.</p>
</div></section>
