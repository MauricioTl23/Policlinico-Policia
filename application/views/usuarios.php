<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<section class="card"><div class="card-header users-toolbar"><div><h2 class="card-title">Equipo con acceso al sistema</h2><p>Las cuentas desactivadas conservan su historial de atención.</p></div><a class="btn btn-primary" href="<?=base_url('Usuarios/nuevo')?>"><i class="fas fa-user-plus" aria-hidden="true"></i> Nuevo usuario</a></div>
<div class="card-body"><div><table class="table table-striped" id="tabla-usuarios"><thead><tr><th>Funcionario</th><th>Correo</th><th>Rol</th><th>Unidad</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
<?php foreach($cuentas as $u): $active=in_array($u['alta'],array(true,'t','1',1),true); ?><tr>
<td><strong><?=html_escape(trim($u['nombre'].' '.$u['apellido_paterno'].' '.$u['apellido_materno']))?></strong><br><small>CI: <?=html_escape($u['ci'])?></small></td>
<td><?=html_escape($u['email'])?></td><td><?=html_escape($u['rol']==='Recepcion'?'Recepción':$u['rol'])?></td><td><?=html_escape($u['unidad'])?></td><td><span class="account-state <?=$active?'active':'inactive'?>"><?=$active?'Activa':'Desactivada'?></span></td>
<td><a class="btn btn-light" href="<?=base_url('Usuarios/editar/'.(int)$u['id'])?>">Gestionar<span class="sr-only"> <?=html_escape($u['email'])?></span></a></td></tr><?php endforeach; ?>
</tbody></table></div><p class="users-note">Gestionar permite cambiar el correo, el rol o la unidad, restablecer la contraseña y desactivar el acceso. Tu propia cuenta debe mantenerse activa y con rol de administrador.</p></div></section>
