<?php defined('BASEPATH') OR exit('No direct script access allowed');
$edit=(($modo??'crear')==='editar');
$val=function($key)use($v){return html_escape($v[$key]??'');};
$error=function($key)use($errors){return isset($errors[$key])?'<span class="alta-error" id="error-'.$key.'" role="alert">'.html_escape($errors[$key]).'</span>':'';};
$state=function($key)use($errors){return isset($errors[$key])?' is-invalid" aria-invalid="true" aria-describedby="error-'.$key.'':'';};
$choice=function($key,$options,$empty)use($v){$html='<option value="">'.html_escape($empty).'</option>';foreach($options as $option){$html.='<option value="'.html_escape($option).'"'.(($v[$key]??'')===$option?' selected':'').'>'.html_escape($option).'</option>';}return $html;};
?>
<div class="alta-form">
<a href="<?=$edit?base_url('Menu/datosPaciente/'.(int)$historial):base_url('Paciente/listasegurado')?>" class="alta-back"><i class="fas fa-arrow-left" aria-hidden="true"></i> <?=$edit?'Volver a datos del paciente':'Volver a asegurados'?></a>
<?php if($errors): ?><div class="feedback-message feedback-error" role="alert"><i class="fas fa-exclamation-circle" aria-hidden="true"></i><span>No se guardó el registro. Revisa los campos marcados y vuelve a intentarlo; lo que escribiste se conservó.</span></div><?php endif; ?>
<form action="<?=base_url($edit?'Paciente/actualizarAsegurado':'Paciente/guardarAsegurado')?>" method="post" autocomplete="off" novalidate>
<?=poli_csrf_field()?>
<section class="card alta-section">
  <div class="card-body">
    <h2 class="alta-title"><span class="alta-step">1</span> Datos personales</h2>
    <p class="alta-hint">Los campos con <b>*</b> son obligatorios. <?=$edit?'Corrige lo necesario; cada cambio queda registrado en la bitácora.':'El historial clínico se crea automáticamente al guardar.'?></p>
    <div class="alta-grid">
      <div><label for="ci">Cédula de identidad (CI)</label><input class="form-control<?=$state('ci')?>" id="ci" name="ci" value="<?=$val('ci')?>" maxlength="255" inputmode="numeric" required placeholder="Ej. 1234567 o 1234567-1A"><?=$error('ci')?></div>
      <div><label for="grado">Grado</label><select class="form-control<?=$state('grado')?>" id="grado" name="grado"><?=$choice('grado',$grados,'Sin grado / no corresponde')?></select><?=$error('grado')?></div>
      <div><label for="genero">Género</label><select class="form-control<?=$state('genero')?>" id="genero" name="genero" required><?=$choice('genero',array('MASCULINO','FEMENINO','SIN DEFINIR'),'Selecciona…')?></select><?=$error('genero')?></div>
      <div><label for="nombre">Nombres</label><input class="form-control<?=$state('nombre')?>" id="nombre" name="nombre" value="<?=$val('nombre')?>" maxlength="100" required autocomplete="off"><?=$error('nombre')?></div>
      <div><label for="paterno">Apellido paterno</label><input class="form-control<?=$state('paterno')?>" id="paterno" name="paterno" value="<?=$val('paterno')?>" maxlength="50"><?=$error('paterno')?><small>Escribe al menos un apellido.</small></div>
      <div><label for="materno">Apellido materno</label><input class="form-control<?=$state('materno')?>" id="materno" name="materno" value="<?=$val('materno')?>" maxlength="50"><?=$error('materno')?></div>
      <div><label for="fechanac">Fecha de nacimiento</label><input class="form-control<?=$state('fechanac')?>" id="fechanac" name="fechanac" type="date" value="<?=$val('fechanac')?>" max="<?=date('Y-m-d')?>" required><?=$error('fechanac')?></div>
      <div><label for="lugarnac">Lugar de nacimiento</label><input class="form-control<?=$state('lugarnac')?>" id="lugarnac" name="lugarnac" value="<?=$val('lugarnac')?>" maxlength="255" placeholder="Ciudad o departamento"><?=$error('lugarnac')?></div>
      <div><label for="civil">Estado civil</label><select class="form-control<?=$state('civil')?>" id="civil" name="civil" required><?=$choice('civil',array('SOLTERO','CASADO','DIVORCIADO','VIUDO','CONCUBINO'),'Selecciona…')?></select><?=$error('civil')?></div>
      <div><label for="sangre">Grupo sanguíneo</label><select class="form-control<?=$state('sangre')?>" id="sangre" name="sangre"><?=$choice('sangre',array('O+','O-','A+','A-','B+','B-','AB+','AB-'),'No se conoce')?></select><?=$error('sangre')?></div>
      <div><label for="profesion">Profesión u ocupación</label><input class="form-control<?=$state('profesion')?>" id="profesion" name="profesion" value="<?=$val('profesion')?>" maxlength="150"><?=$error('profesion')?></div>
    </div>
  </div>
</section>
<section class="card alta-section">
  <div class="card-body">
    <h2 class="alta-title"><span class="alta-step">2</span> Contacto y domicilio</h2>
    <p class="alta-hint">Opcional, pero ayuda a ubicar al paciente cuando sea necesario.</p>
    <div class="alta-grid">
      <div><label for="celular">Celular</label><input class="form-control<?=$state('celular')?>" id="celular" name="celular" value="<?=$val('celular')?>" maxlength="30" inputmode="tel" placeholder="Ej. 71234567"><?=$error('celular')?></div>
      <div><label for="telefono">Teléfono fijo</label><input class="form-control<?=$state('telefono')?>" id="telefono" name="telefono" value="<?=$val('telefono')?>" maxlength="30" inputmode="tel"><?=$error('telefono')?></div>
      <div class="alta-wide"><label for="direc">Domicilio</label><input class="form-control<?=$state('direc')?>" id="direc" name="direc" value="<?=$val('direc')?>" maxlength="500" placeholder="Calle, número y zona"><?=$error('direc')?></div>
    </div>
  </div>
</section>
<section class="card alta-section" id="contacto-seccion">
  <div class="card-body">
    <h2 class="alta-title"><span class="alta-step">3</span> Contacto de emergencia <span class="alta-optional">Opcional</span></h2>
    <p class="alta-hint">Persona a quien avisar si ocurre algo durante la atención. <?=$edit?'Para quitar este contacto, borra el nombre y guarda.':'Si no lo tienes ahora, puedes dejarlo vacío.'?></p>
    <div class="alta-grid">
      <div><label for="contacto">Nombre completo</label><input class="form-control<?=$state('contacto')?>" id="contacto" name="contacto" value="<?=$val('contacto')?>" maxlength="150"><?=$error('contacto')?></div>
      <div><label for="contacto_parentesco">Parentesco</label><input class="form-control<?=$state('contacto_parentesco')?>" id="contacto_parentesco" name="contacto_parentesco" value="<?=$val('contacto_parentesco')?>" maxlength="100" placeholder="Ej. Esposa, hermano"><?=$error('contacto_parentesco')?></div>
      <div><label for="contacto_celular">Celular</label><input class="form-control<?=$state('contacto_celular')?>" id="contacto_celular" name="contacto_celular" value="<?=$val('contacto_celular')?>" maxlength="30" inputmode="tel"><?=$error('contacto_celular')?></div>
      <div class="alta-wide"><label for="contacto_domicilio">Domicilio del contacto</label><input class="form-control<?=$state('contacto_domicilio')?>" id="contacto_domicilio" name="contacto_domicilio" value="<?=$val('contacto_domicilio')?>" maxlength="255"><?=$error('contacto_domicilio')?></div>
    </div>
  </div>
</section>
<div class="alta-actions"><button class="btn btn-primary" type="submit"><i class="fas <?=$edit?'fa-save':'fa-user-plus'?>" aria-hidden="true"></i> <?=$edit?'Guardar cambios':'Registrar asegurado'?></button><a class="btn btn-light" href="<?=$edit?base_url('Menu/datosPaciente/'.(int)$historial):base_url('Paciente/listasegurado')?>">Cancelar</a></div>
</form>
</div>
