<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<section class="card users-form"><div class="card-header"><h2 class="card-title">Cambiar mi contraseña</h2></div><div class="card-body"><p>Usa una frase larga y única, de entre 12 y 72 caracteres simples. Al guardar, deberás iniciar sesión con la nueva contraseña.</p>
<?php if($error): ?><div class="feedback-message feedback-error" role="alert"><?=html_escape($error)?></div><?php endif; ?>
<form method="post" action="<?=base_url('Cuenta')?>"><input type="hidden" name="token" value="<?=html_escape($token)?>">
<?=poli_csrf_field()?>
<div class="form-group"><label for="actual">Contraseña actual</label><input class="form-control" id="actual" type="password" name="actual" autocomplete="current-password" required></div>
<div class="users-grid"><div><label for="password">Nueva contraseña</label><input class="form-control" id="password" name="password" type="password" autocomplete="new-password" minlength="12" maxlength="72" required></div><div><label for="password_confirm">Repetir nueva contraseña</label><input class="form-control" id="password_confirm" name="password_confirm" type="password" autocomplete="new-password" minlength="12" maxlength="72" required></div></div><div class="users-actions"><button class="btn btn-primary" type="submit">Guardar contraseña</button></div></form></div></section>
