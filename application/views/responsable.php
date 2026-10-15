<hr>
<div class="card">
    <div class="card-header bg-success">
        Datos del Responsable (Emergencia)
    </div>
    <div class="card-body">
        <h3 style='text-align:center;'><p>RESPONSABLE</p></h3>
        <form method="POST" action="<?php echo base_url();?>Responsable/update">
            <input type="hidden" id="idres" name="idres" required value='<?php echo $respon['id_responsable'];?>'>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="nombre">Nombre Completo:</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required value='<?php echo $respon['nombre_completo'];?>'>
                </div>
            </div>

  <div class="form-row">
    <div class="form-group col-md-12">
      <label for="domicilio">Dirección:</label>
      <input type="text" class="form-control" id="domicilio" name="domicilio" value='<?php echo $respon['domicilio'];?>'>
    </div>
    
  </div>
  <div class="form-row">
    <div class="form-group col-md-6">
        <label for="celular">Celular:</label>
        <input type="text" class="form-control" id="celular" name="celular" value='<?php echo $respon['celular'];?>' >
    </div>
    <div class="form-group col-md-6">
        <label for="telefono">Teléfono:</label>
        <input type="text" class="form-control" id="telefono" name="telefono" value='<?php echo $respon['telefono'];?>'>
    </div>
    </div>
            <?php
            if($this->session->userdata('historial')[1]=='PARTICULAR' || $this->session->userdata('historial')[1]=='ESTUDIANTE' || $this->session->userdata('historial')[1]=='BENEFICIARIO')
            echo "<button type='submit' class='btn btn-primary'>Guardar cambios</button>";
            ?>
        </form>
    </div>
</div>