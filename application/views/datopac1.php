<hr>
<div class="card">
    <div class="card-header bg-success">
        Información del paciente
    </div>
    <div class="card-body">
        <h3 style='text-align:center;'><p>Identificación y contacto</p></h3>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>N.º de historial: </label>
                    <label id="codigo" name="codigo" readonly></label>
                </div>
                <div class="form-group col-md-6">
                    <label>Fecha de apertura:</label>
                    <label id="fecha" name="fecha" readonly></label>
                </div>
            </div>

            <div class="form-row">
            <div class="form-group col-md-4">
                <label for="ci">CI:</label>
                <input type="text" class="form-control" id="ci" name="ci" required placeholder="Cédula de identidad">
            </div>
            <div class="form-group col-md-4">
                <label for="tipo">Tipo:</label>
                <input type="text" class="form-control" id="tipo" name="tipo" >
            </div>
            <div class="form-group col-md-4">
                <label for="lugar">Lugar:</label>
                <input type="text" class="form-control" id="lugar" name="lugar" >
            </div>
        </div>

    <div class="form-row">
  <div class="form-group col-md-3">
      <label for="grado">Grado:</label>
      <input type="text" class="form-control" id="grado" name="grado" readonly >
    </div>    
    <div class="form-group col-md-3">
      <label for="paterno">Apellido paterno:</label>
      <input type="text" class="form-control" id="paterno" name="paterno" required placeholder="apellido paterno">
    </div>
    <div class="form-group col-md-3">
      <label for="materno">Apellido materno:</label>
      <input type="text" class="form-control" id="materno" name="materno" required placeholder="apellido materno">
    </div>
    <div class="form-group col-md-3">
        <label for="nombre">Nombres:</label>
        <input type="text" class="form-control" id="nombre" name="nombre" required placeholder="nombres">
    </div>
  </div>
  <div class="form-row">
    <div class="form-group col-md-4">
        <label for="lugarnac">Lugar de nacimiento:</label>
        <input type="text" class="form-control" id="lugarnac" name="lugarnac" >
    </div>
    <div class="form-group col-md-4">
        <label for="fechanac">Fecha de nacimiento:</label>
        <input type="date" class="form-control" id="fechanac" name="fechanac" >
    </div>
    <div class="form-group col-md-4">
        <label for="sangre">Grupo sanguíneo:</label>
        <input type="text" class="form-control" id="sangre" name="sangre" >
    </div>
  </div>
  <div class="form-row">
    <div class="form-group col-md-4">
      <label for="genero">Género:</label>
        <input type="text" class="form-control" id="genero" name="genero" >
    </div>
    <div class="form-group col-md-4">
      <label for="civil">Estado civil:</label>
        <input type="text" class="form-control" id="civil" name="civil" >
    </div>
    <div class="form-group col-md-4">
        <label for="profesion">Profesión:</label>
        <input type="text" class="form-control" id="profesion" name="profesion" value=''>
    </div>
  </div>

  <div class="form-row">

    <div class="form-group col-md-4">
      <label for="telefono">Teléfono:</label>
      <input type="number" class="form-control" id="telefono" name="telefono" min=0 value=0>
    </div>
    <div class="form-group col-md-4">
        <label for="celular">Celular:</label>
        <input type="number" class="form-control" id="celular" name="celular" min=0 value=0>
    </div>

  </div>
  <div class="form-row">
    <div class="form-group col-md-12">
      <label for="direc">Dirección:</label>
        <input type="text" class="form-control" id="direc" name="direc" value='' placeholder='# calles'>
    </div>
    </div>

    </div>
</div>