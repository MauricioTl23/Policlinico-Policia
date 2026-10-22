<?php defined('BASEPATH') OR exit('No direct script access allowed');
$editing=isset($cuenta['id']);$self=$editing && (int)$cuenta['id']===(int)$this->session->userdata('account_id');
$value=function($key)use($cuenta){return html_escape($cuenta[$key]??'');};
$active=in_array($cuenta['alta']??true,array(true,'t','1',1),true);
?>
<div class="users-form"><a href="<?=base_url('Usuarios')?>" class="users-back">← Volver a usuarios</a>
<?php if(!$editing): ?><section class="card"><div class="card-body"><h2 class="card-title">1. Busca al funcionario por su CI</h2><p>Si ya está registrado, vincula su cuenta para conservar sus datos y evitar duplicados.</p>
<form action="<?=base_url('Usuarios/nuevo')?>" method="get" class="users-search"><label for="buscar-ci">CI del funcionario</label><input class="form-control" id="buscar-ci" name="ci" value="<?=$value('ci')?>" required maxlength="255"><button class="btn btn-light" type="submit">Buscar funcionario</button></form></div></section><?php endif; ?>
<section class="card"><div class="card-header"><h2 class="card-title"><?=$editing?'Gestionar cuenta':'2. Completa el acceso'?></h2></div><div class="card-body">
<?php if($error): ?><div class="feedback-message feedback-error" role="alert"><?=html_escape($error)?></div><?php endif; ?>
<form action="<?=base_url('Usuarios/guardar'.($editing?'/'.(int)$cuenta['id']:''))?>" method="post">
<?=poli_csrf_field()?>
<input type="hidden" name="token" value="<?=html_escape($token)?>">
<?php if($editing && !empty($cuenta['bloqueo'])): ?><div class="feedback-message feedback-error" role="status"><i class="fas fa-lock" aria-hidden="true"></i><span>Esta cuenta está bloqueada <?=max(1,(int)ceil($cuenta['bloqueo']/60))?> minuto(s) más por intentos fallidos repetidos.</span></div>
<form action="<?=base_url('Usuarios/desbloquear/'.(int)$cuenta['id'])?>" method="post" style="margin-bottom:18px"><?=poli_csrf_field()?><input type="hidden" name="token" value="<?=html_escape($token)?>"><button class="btn btn-primary" type="submit"><i class="fas fa-unlock" aria-hidden="true"></i> Desbloquear ahora</button></form><?php endif; ?>
<?php if($editing): ?><div class="users-identity"><strong><?=$value('nombre')?> <?=$value('apellido_paterno')?> <?=$value('apellido_materno')?></strong><span>CI: <?=$value('ci')?></span></div>
<?php elseif($coincidencias): ?><fieldset><legend>Funcionario encontrado</legend><input type="hidden" name="ci" value="<?=$value('ci')?>">
<?php foreach($coincidencias as $p): $has=in_array($p['tiene_cuenta'],array(true,'t','1',1),true); ?>
<label class="users-choice"><input type="radio" name="personal_id" value="<?=(int)$p['id']?>" required <?=$has?'disabled':''?> <?=!$has&&count($coincidencias)===1?'checked':''?>> <?=html_escape(trim($p['nombre'].' '.$p['apellido_paterno'].' '.$p['apellido_materno']))?> · CI <?=html_escape($p['ci'])?> <?=$has?'(Ya tiene cuenta; gestiona su acceso desde Usuarios)':''?></label>
<?php endforeach; ?></fieldset>
<?php else: ?><p class="users-note">Para personal nuevo, completa sus datos básicos. Si su CI ya existe, primero búscalo arriba.</p><div class="users-grid">
<?php foreach(array('ci'=>'CI','nombre'=>'Nombres','apellido_paterno'=>'Apellido paterno','apellido_materno'=>'Apellido materno','grado'=>'Grado o título')as $key=>$label): ?><div><label for="<?=$key?>"><?=$label?><?=in_array($key,array('ci','nombre'))?' *':''?></label><input class="form-control" id="<?=$key?>" name="<?=$key?>" value="<?=$value($key)?>" maxlength="<?=$key==='nombre'?100:(str_starts_with($key,'apellido')?50:255)?>" <?=in_array($key,array('ci','nombre'))?'required':''?>></div><?php endforeach; ?></div><?php endif; ?>
<div class="users-grid"><div><label for="email">Correo de acceso *</label><input class="form-control" id="email" name="email" type="email" value="<?=$value('email')?>" maxlength="255" autocomplete="off" required></div>
<div><label for="rol">Rol *</label><select class="form-control" id="rol" name="rol" required>
<?php foreach($roles as $r): ?><option value="<?=html_escape($r)?>" <?=($cuenta['rol']??'Medico General')===$r?'selected':''?>><?=html_escape($r==='Recepcion'?'Recepción':$r)?></option><?php endforeach; ?></select><small>El rol determina las secciones y acciones disponibles.</small></div>
<div><label for="unidad">Unidad o consultorio *</label><input class="form-control" id="unidad" name="unidad" value="<?=$value('unidad')?>" maxlength="255" required></div>
<div><label for="alta">Acceso *</label><select class="form-control" id="alta" name="alta"><option value="1" <?=$active?'selected':''?>>Activo</option><option value="0" <?=!$active?'selected':''?>>Desactivado</option></select></div></div>
<?php if($self): ?><p class="users-note">Esta es tu cuenta: conserva el rol de administrador y el acceso activo. Cambia tu contraseña desde <a href="<?=base_url('Cuenta')?>">Mi contraseña</a>.</p>
<?php else: ?><fieldset class="users-password"><legend><?=$editing?'Restablecer contraseña (opcional)':'Contraseña inicial'?></legend><p><?=$editing?'Deja ambos campos vacíos para conservar la contraseña actual.':'Comparte estas credenciales de forma privada. El usuario puede cambiar su contraseña al ingresar.'?> Al restablecerla, se cerrarán las sesiones anteriores.</p>
<div class="users-grid"><div><label for="password">Nueva contraseña<?=$editing?'':' *'?></label><input class="form-control" id="password" name="password" type="password" autocomplete="new-password" minlength="12" maxlength="72" <?=$editing?'':'required'?>><small>Entre 12 y 72 caracteres simples. Usa una frase larga y única.</small></div>
<div><label for="password_confirm">Repetir contraseña<?=$editing?'':' *'?></label><input class="form-control" id="password_confirm" name="password_confirm" type="password" autocomplete="new-password" minlength="12" maxlength="72" <?=$editing?'':'required'?>></div></div></fieldset><?php endif; ?>
<div class="users-actions"><button class="btn btn-primary" type="submit"><?=$editing?'Guardar cambios':'Crear usuario'?></button><a class="btn btn-light" href="<?=base_url('Usuarios')?>">Cancelar</a></div></form></div></section></div>
