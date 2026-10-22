<div class="card record-card">
    <div class="card-body">
        <div class="record-intro"><h2 class="record-heading">Identificación y contacto</h2><p class="record-hint">Estos datos provienen del registro del asegurado o beneficiario.</p></div>
        <?php if(in_array($this->session->userdata('rol'),array('Administrador Consultorio','Recepcion'),true)): ?>
        <div class="directory-actions" style="margin:-6px 0 22px"><a class="btn btn-primary" href="<?=poli_historial_url('Paciente/editarPersona')?>"><i class="fas fa-pen" aria-hidden="true"></i> Editar datos</a><?php if($this->session->userdata('rol')==='Administrador Consultorio'): ?><a class="btn btn-outline-danger" href="<?=poli_historial_url('Paciente/anularHistorial')?>"><i class="fas fa-ban" aria-hidden="true"></i> Anular historial</a><?php endif; ?><span class="record-hint" style="margin:0">¿Hay un error de tipeo? Corrígelo aquí; queda registrado en la bitácora.</span></div>
        <?php endif; ?>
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
            </div>
            <div class="form-group col-md-4">
                <label for="tipo">Tipo</label>
                <input type="text" class="form-control" id="tipo" name="tipo" >
            </div>
            <div class="form-group col-md-4">
                <label for="lugar">Lugar</label>
                <input type="text" class="form-control" id="lugar" name="lugar" >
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
        <input type="text" class="form-control" id="lugarnac" name="lugarnac" >
    </div>
    <div class="form-group col-md-4">
        <label for="fechanac">Fecha de nacimiento</label>
        <input type="date" class="form-control" id="fechanac" name="fechanac" >
    </div>
    <div class="form-group col-md-4">
        <label for="sangre">Grupo sanguíneo</label>
        <input type="text" class="form-control" id="sangre" name="sangre" >
    </div>
  </div>
  <div class="form-row">
    <div class="form-group col-md-4">
      <label for="genero">Género</label>
        <input type="text" class="form-control" id="genero" name="genero" >
    </div>
    <div class="form-group col-md-4">
      <label for="civil">Estado civil</label>
        <input type="text" class="form-control" id="civil" name="civil" >
    </div>
    <div class="form-group col-md-4">
        <label for="profesion">Profesión</label>
        <input type="text" class="form-control" id="profesion" name="profesion" value=''>
    </div>
  </div>

  <div class="form-row">

    <div class="form-group col-md-4">
      <label for="telefono">Teléfono</label>
      <input type="number" class="form-control" id="telefono" name="telefono" min=0 value=0>
    </div>
    <div class="form-group col-md-4">
        <label for="celular">Celular</label>
        <input type="number" class="form-control" id="celular" name="celular" min=0 value=0>
    </div>

  </div>
  <div class="form-row">
    <div class="form-group col-md-12">
      <label for="direc">Dirección</label>
        <input type="text" class="form-control" id="direc" name="direc" value='' placeholder='# calles'>
    </div>
    </div>

    </div>
</div>