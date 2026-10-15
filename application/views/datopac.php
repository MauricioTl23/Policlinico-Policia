<hr>
<div class="card">
    <div class="card-header bg-success">
        Datos del Paciente
    </div>
    <div class="card-body">
        <h3 style='text-align:center;'><p>HISTORIA CLINICA</p></h3>
        <form action="<?php echo base_url();?>Paciente/updatePart" method="post">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>NHC: </label>
                    <label id="codigo" name="codigo" readonly></label>
                </div>
                <div class="form-group col-md-6">
                    <label>Fecha Creacion:</label>
                    <label id="fecha" name="fecha" readonly></label>
                </div>
            </div>

            <div class="form-row">
            <div class="form-group col-md-4">
                <label for="ci">CI:</label>
                <input type="text" class="form-control" id="ci" name="ci" required placeholder="Cedula de Identidad">
                <input type="hidden" id="idpac" name="idpac" required>
            </div>
            <div class="form-group col-md-4">
      <label for="tipo">Tipo:</label>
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
      <label for="lugar">Lugar:</label>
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
      <label for="grado">grado:</label>
      <input type="text" class="form-control" id="grado" name="grado" readonly >
    </div>    
    <div class="form-group col-md-3">
      <label for="paterno">Paterno:</label>
      <input type="text" class="form-control" id="paterno" name="paterno" required placeholder="apellido paterno">
    </div>
    <div class="form-group col-md-3">
      <label for="materno">Materno:</label>
      <input type="text" class="form-control" id="materno" name="materno" required placeholder="apellido materno">
    </div>
    <div class="form-group col-md-3">
        <label for="nombre">Nombres:</label>
        <input type="text" class="form-control" id="nombre" name="nombre" required placeholder="nombres">
    </div>
  </div>
  <div class="form-row">
    <div class="form-group col-md-4">
        <label for="lugarnac">Lugar Nacimiento:</label>
        <input type="text" class="form-control" id="lugarnac" name="lugarnac" value=''>
    </div>
    <div class="form-group col-md-4">
        <label for="fechanac">Fecha Nacimiento:</label>
        <input type="date" class="form-control" id="fechanac" name="fechanac" value="<?php echo date("Y-m-d");?>" >
    </div>
    <div class="form-group col-md-4">
        <label for="sangre">Grupo Sanguinea:</label>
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
      <label for="genero">Genero:</label>
      <select id="genero" name="genero" class="form-control">
            <option value='MASCULINO'>MASCULINO</option>
            <option value='FEMENINO'>FEMENINO</option>
            <option selected value='SIN DEFINIR'>SIN DEFINIR</option>
        </select>
    </div>
    <div class="form-group col-md-4">
      <label for="civil">Estado Civil:</label>
      <select id="civil" name="civil" class="form-control">
            <option selected value='SOLTERO'>SOLTERO</option>
            <option value='CASADO'>CASADO</option>
            <option value='DIVORCIADO'>DIVORCIADO</option>
            <option value='VIUDO'>VIUDO</option>
            <option value='CONCUVINO'>CONCUVINO</option>
        </select>
    </div>
    <div class="form-group col-md-4">
        <label for="profesion">Profesion:</label>
        <input type="text" class="form-control" id="profesion" name="profesion" >
    </div>
  </div>

  <div class="form-row">

    <div class="form-group col-md-4">
      <label for="telefono">Telefono:</label>
      <input type="number" class="form-control" id="telefono" name="telefono" min=0 >
    </div>
    <div class="form-group col-md-4">
        <label for="celular">Celular:</label>
        <input type="number" class="form-control" id="celular" name="celular" min=0 >
    </div>

  </div>
  <div class="form-row">
    <div class="form-group col-md-12">
      <label for="direc">Direccion:</label>
        <input type="text" class="form-control" id="direc" name="direc"  placeholder='# calles'>
    </div>
    </div>
            <?php
            if($this->session->userdata('historial')[1]=='PARTICULAR' || $this->session->userdata('historial')[1]=='ESTUDIANTE')
            echo "<button type='submit' class='btn btn-primary'>Actualizar</button>";
            ?>
        </form>
    </div>
</div>