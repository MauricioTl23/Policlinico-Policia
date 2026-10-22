<div class="card record-card">
    <div class="card-body">
        <div class="record-intro"><h2 class="record-heading">Identificación y contacto</h2><p class="record-hint">Revisa y actualiza los datos generales del paciente.</p></div>
        <?php if($this->session->userdata('rol')==='Administrador Consultorio'): ?><div class="directory-actions" style="margin:-6px 0 22px"><a class="btn btn-outline-danger" href="<?=poli_historial_url('Paciente/anularHistorial')?>"><i class="fas fa-ban" aria-hidden="true"></i> Anular historial</a></div><?php endif; ?>
        <form action="<?php echo base_url();?>Paciente/updatePart" method="post">
<?=poli_csrf_field()?>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>N.º de historial</label>
                    <label id="codigo" name="codigo" readonly></label>
                </div>
                <div class="form-group col-md-6">
                    <label>Fecha de apertura</label>
                    <label id="fecha" name="fecha" readonly></label>
                </div>
            </div>

            <div class="form-row">
            <div class="form-group col-md-4">
                <label for="ci">CI</label>
                <input type="text" class="form-control" id="ci" name="ci" required placeholder="Cédula de identidad">
                <input type="hidden" id="idpac" name="idpac" required>
            </div>
            <div class="form-group col-md-4">
      <label for="tipo">Tipo</label>
      <select id="tipo" name="tipo" class="form-control" >
        <option value='PARTICULAR'>PARTICULAR</option>
        <option value='ESTUDIANTE'>ESTUDIANTE</option>
        <?php
            if($this->session->userdata('historial')[1]=='ASEGURADO' || $this->session->userdata('historial')[1]=='BENEFICIARIO')
            {
                echo "<option value='ASEGURADO'>ASEGURADO</option>
                <option value='BENEFICIARIO'>BENEFICIARIO</option>";
            }
        ?>
      </select>
    </div>
    <div class="form-group col-md-4">
      <label for="lugar">Lugar</label>
      <select id="lugar" name="lugar" class="form-control">
        <option  value='EXTERNO'>EXTERNO</option>
        <option selected value='INTERNO'>INTERNO</option>
        <option value='ESBAPOL HUANUNI'>ESBAPOL HUANUNI</option>
        <option value='ESBAPOL CARACOLLO'>ESBAPOL CARACOLLO</option>
      </select>
    </div>
  </div>

  <div class="form-row">
  <div class="form-group col-md-3">
      <label for="grado">Grado</label>
      <input type="text" class="form-control" id="grado" name="grado" readonly >
    </div>
    <div class="form-group col-md-3">
      <label for="paterno">Apellido paterno</label>
      <input type="text" class="form-control" id="paterno" name="paterno" required placeholder="apellido paterno">
    </div>
    <div class="form-group col-md-3">
      <label for="materno">Apellido materno</label>
      <input type="text" class="form-control" id="materno" name="materno" required placeholder="apellido materno">
    </div>
    <div class="form-group col-md-3">
        <label for="nombre">Nombres</label>
        <input type="text" class="form-control" id="nombre" name="nombre" required placeholder="nombres">
    </div>
  </div>
  <div class="form-row">
    <div class="form-group col-md-4">
        <label for="lugarnac">Lugar de nacimiento</label>
        <input type="text" class="form-control" id="lugarnac" name="lugarnac" value=''>
    </div>
    <div class="form-group col-md-4">
        <label for="fechanac">Fecha de nacimiento</label>
        <input type="date" class="form-control" id="fechanac" name="fechanac" value="<?php echo date("Y-m-d");?>" >
    </div>
    <div class="form-group col-md-4">
        <label for="sangre">Grupo sanguíneo</label>
        <select id="sangre" name="sangre" class="form-control">
            <option selected value='O+'>O+</option>
            <option value='O-'>O-</option>
            <option value='A+'>A+</option>
            <option value='A-'>A-</option>
            <option value='B+'>B+</option>
            <option value='B-'>B-</option>
            <option value='AB+'>AB+</option>
            <option value='AB-'>AB-</option>
        </select>
    </div>
  </div>
  <div class="form-row">
    <div class="form-group col-md-4">
      <label for="genero">Género</label>
      <select id="genero" name="genero" class="form-control">
            <option value='MASCULINO'>MASCULINO</option>
            <option value='FEMENINO'>FEMENINO</option>
            <option selected value='SIN DEFINIR'>SIN DEFINIR</option>
        </select>
    </div>
    <div class="form-group col-md-4">
      <label for="civil">Estado civil</label>
      <select id="civil" name="civil" class="form-control">
            <option selected value='SOLTERO'>SOLTERO</option>
            <option value='CASADO'>CASADO</option>
            <option value='DIVORCIADO'>DIVORCIADO</option>
            <option value='VIUDO'>VIUDO</option>
            <option value='CONCUVINO'>CONCUVINO</option>
        </select>
    </div>
    <div class="form-group col-md-4">
        <label for="profesion">Profesión</label>
        <input type="text" class="form-control" id="profesion" name="profesion" >
    </div>
  </div>

  <div class="form-row">

    <div class="form-group col-md-4">
      <label for="telefono">Teléfono</label>
      <input type="number" class="form-control" id="telefono" name="telefono" min=0 >
    </div>
    <div class="form-group col-md-4">
        <label for="celular">Celular</label>
        <input type="number" class="form-control" id="celular" name="celular" min=0 >
    </div>

  </div>
  <div class="form-row">
    <div class="form-group col-md-12">
      <label for="direc">Dirección</label>
        <input type="text" class="form-control" id="direc" name="direc"  placeholder='# calles'>
    </div>
    </div>
            <?php
            if($this->session->userdata('historial')[1]=='PARTICULAR' || $this->session->userdata('historial')[1]=='ESTUDIANTE')
            echo "<button type='submit' class='btn btn-primary'>Guardar cambios</button>";
            ?>
        </form>
    </div>
</div>
