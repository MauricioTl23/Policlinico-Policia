<?php defined('BASEPATH') OR exit('No direct script access allowed');
$val=function($key)use($v){return html_escape($v[$key]??'');};
$error=function($key)use($errors){return isset($errors[$key])?'<span class="alta-error" id="error-'.$key.'" role="alert">'.html_escape($errors[$key]).'</span>':'';};
$state=function($key)use($errors){return isset($errors[$key])?' is-invalid" aria-invalid="true" aria-describedby="error-'.$key.'':'';};
$choice=function($key,$options,$empty)use($v){$html='<option value="">'.html_escape($empty).'</option>';foreach($options as $option){$html.='<option value="'.html_escape($option).'"'.(($v[$key]??'')===$option?' selected':'').'>'.html_escape($option).'</option>';}return $html;};
$name=function($p){return html_escape(trim(($p['grado']?$p['grado'].' ':'').$p['nombre'].' '.$p['apellido_paterno'].' '.$p['apellido_materno']));};
$edit=(($modo??'crear')==='editar');
$showForm=$edit||!empty($titulares);
?>
<div class="alta-form">
<a href="<?=$edit?base_url('Menu/datosPaciente/'.(int)$historial):base_url('Paciente/listabeneficiario')?>" class="alta-back"><i class="fas fa-arrow-left" aria-hidden="true"></i> <?=$edit?'Volver a datos del paciente':'Volver a beneficiarios'?></a>
<?php if($errors): ?><div class="feedback-message feedback-error" role="alert"><i class="fas fa-exclamation-circle" aria-hidden="true"></i><span>No se guardó el registro. Revisa los campos marcados y vuelve a intentarlo; lo que escribiste se conservó.</span></div><?php endif; ?>
<?php if(!$edit): ?>
<section class="card alta-section">
  <div class="card-body">
    <h2 class="alta-title"><span class="alta-step">1</span> Busca al titular</h2>
    <p class="alta-hint">El beneficiario siempre pertenece a un funcionario. Busca al titular por su CI o por su nombre. Si el funcionario aún no está registrado, créalo primero desde <a href="<?=base_url('Paciente/nuevoAsegurado')?>">Nuevo asegurado</a>.</p>
    <form action="<?=base_url('Paciente/nuevoBeneficiario')?>" method="get" class="alta-search" role="search">
      <label for="q" class="sr-only">CI o nombre del titular</label>
      <input class="form-control" id="q" name="q" value="<?=html_escape($q)?>" maxlength="100" minlength="3" required placeholder="CI o nombre del titular">
      <button class="btn btn-primary" type="submit"><i class="fas fa-search" aria-hidden="true"></i> Buscar titular</button>
    </form>
    <?php if(!$showForm && $q!==''): ?><p class="alta-empty" role="status"><i class="fas fa-info-circle" aria-hidden="true"></i> No encontramos un funcionario con «<?=html_escape($q)?>». Revisa el CI o el nombre, o <a href="<?=base_url('Paciente/nuevoAsegurado')?>">registra primero al titular</a>.</p><?php endif; ?>
  </div>
</section>
<?php endif; ?>
<?php if($showForm): ?>
<form action="<?=base_url($edit?'Paciente/actualizarBeneficiario':'Paciente/guardarBeneficiario')?>" method="post" autocomplete="off" novalidate>
<?=poli_csrf_field()?>
<section class="card alta-section">
  <div class="card-body">
    <h2 class="alta-title"><span class="alta-step"><?=$edit?1:2?></span> <?=$edit?'Titular':'Confirma al titular'?></h2>
<?php if($edit): ?>
    <div class="alta-choice" style="cursor:default"><span><strong><?=$titular_actual?$name($titular_actual):'Titular no disponible'?></strong><small><?=$titular_actual?'CI '.html_escape($titular_actual['ci']):''?> · El titular no se cambia desde este formulario.</small></span></div>
<?php else: ?>
    <fieldset class="alta-choices" aria-describedby="<?=isset($errors['titular'])?'error-titular':''?>">
      <legend class="sr-only">Titular</legend>
      <?php foreach($titulares as $p): ?>
      <label class="alta-choice"><input type="radio" name="titular" value="<?=(int)$p['id']?>" required <?=((string)($v['titular']??'')===(string)$p['id']||count($titulares)===1)?'checked':''?>><span><strong><?=$name($p)?></strong><small>CI <?=html_escape($p['ci'])?></small></span></label>
      <?php endforeach; ?>
    </fieldset>
    <?=$error('titular')?>
<?php endif; ?>
  </div>
</section>
<section class="card alta-section">
  <div class="card-body">
    <h2 class="alta-title"><span class="alta-step"><?=$edit?2:3?></span> Datos del beneficiario</h2>
    <p class="alta-hint">Los campos con <b>*</b> son obligatorios. <?=$edit?'Corrige lo necesario; cada cambio queda registrado en la bitácora.':'El historial clínico se crea automáticamente al guardar.'?></p>
    <div class="alta-grid">
      <div><label for="parentesco">Parentesco con el titular</label><select class="form-control<?=$state('parentesco')?>" id="parentesco" name="parentesco" required><?=$choice('parentesco',array('CÓNYUGE','HIJO(A)','PADRE','MADRE','HERMANO(A)','OTRO'),'Selecciona…')?></select><?=$error('parentesco')?></div>
      <div><label for="ci">Cédula de identidad (CI)</label><input class="form-control<?=$state('ci')?>" id="ci" name="ci" value="<?=$val('ci')?>" maxlength="20" inputmode="numeric" placeholder="Ej. 1234567"><?=$error('ci')?><small>Déjalo vacío si es menor y aún no tiene CI.</small></div>
      <div><label for="genero">Género</label><select class="form-control<?=$state('genero')?>" id="genero" name="genero" required><?=$choice('genero',array('MASCULINO','FEMENINO','SIN DEFINIR'),'Selecciona…')?></select><?=$error('genero')?></div>
      <div><label for="nombre">Nombres</label><input class="form-control<?=$state('nombre')?>" id="nombre" name="nombre" value="<?=$val('nombre')?>" maxlength="50" required><?=$error('nombre')?></div>
      <div><label for="paterno">Apellido paterno</label><input class="form-control<?=$state('paterno')?>" id="paterno" name="paterno" value="<?=$val('paterno')?>" maxlength="50"><?=$error('paterno')?></div>
      <div><label for="materno">Apellido materno</label><input class="form-control<?=$state('materno')?>" id="materno" name="materno" value="<?=$val('materno')?>" maxlength="50"><?=$error('materno')?></div>
      <div><label for="fechanac">Fecha de nacimiento</label><input class="form-control<?=$state('fechanac')?>" id="fechanac" name="fechanac" type="date" value="<?=$val('fechanac')?>" max="<?=date('Y-m-d')?>" required><?=$error('fechanac')?></div>
      <div><label for="lugarnac">Lugar de nacimiento</label><input class="form-control<?=$state('lugarnac')?>" id="lugarnac" name="lugarnac" value="<?=$val('lugarnac')?>" maxlength="255"><?=$error('lugarnac')?></div>
      <div><label for="sangre">Grupo sanguíneo</label><select class="form-control<?=$state('sangre')?>" id="sangre" name="sangre"><?=$choice('sangre',array('O+','O-','A+','A-','B+','B-','AB+','AB-'),'No se conoce')?></select><?=$error('sangre')?></div>
      <div><label for="instruccion">Grado de instrucción</label><input class="form-control<?=$state('instruccion')?>" id="instruccion" name="instruccion" value="<?=$val('instruccion')?>" maxlength="100" placeholder="Ej. Secundaria"><?=$error('instruccion')?></div>
      <div><label for="ocupacion">Ocupación</label><input class="form-control<?=$state('ocupacion')?>" id="ocupacion" name="ocupacion" value="<?=$val('ocupacion')?>" maxlength="100"><?=$error('ocupacion')?></div>
      <div><label for="telefono">Teléfono o celular</label><input class="form-control<?=$state('telefono')?>" id="telefono" name="telefono" value="<?=$val('telefono')?>" maxlength="30" inputmode="tel"><?=$error('telefono')?></div>
      <div class="alta-wide"><label for="direc">Domicilio</label><input class="form-control<?=$state('direc')?>" id="direc" name="direc" value="<?=$val('direc')?>" maxlength="255" placeholder="Calle, número y zona"><?=$error('direc')?></div>
    </div>
  </div>
</section>
<div class="alta-actions"><button class="btn btn-primary" type="submit"><i class="fas <?=$edit?'fa-save':'fa-user-plus'?>" aria-hidden="true"></i> <?=$edit?'Guardar cambios':'Registrar beneficiario'?></button><a class="btn btn-light" href="<?=$edit?base_url('Menu/datosPaciente/'.(int)$historial):base_url('Paciente/listabeneficiario')?>">Cancelar</a></div>
</form>
<?php endif; ?>
</div>
