<div class="card record-card">
    <div class="card-body">
        <div class="record-intro"><h2 class="record-heading">Persona responsable</h2><p class="record-hint">Contacto a quien avisar sobre la atención del paciente.</p></div>
        <form method="POST" action="<?php echo base_url();?>Responsable/update">
<?=poli_csrf_field()?>
            <input type="hidden" id="idres" name="idres" required value='<?php echo html_escape($respon['id_responsable']);?>'>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="nombre">Nombre Completo</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required value='<?php echo html_escape($respon['nombre_completo']);?>'>
                </div>
            </div>

  <div class="form-row">
    <div class="form-group col-md-12">
      <label for="domicilio">Dirección</label>
      <input type="text" class="form-control" id="domicilio" name="domicilio" value='<?php echo html_escape($respon['domicilio']);?>'>
    </div>

  </div>
  <div class="form-row">
    <div class="form-group col-md-6">
        <label for="celular">Celular</label>
        <input type="text" class="form-control" id="celular" name="celular" value='<?php echo html_escape($respon['celular']);?>' >
    </div>
    <div class="form-group col-md-6">
        <label for="telefono">Teléfono</label>
        <input type="text" class="form-control" id="telefono" name="telefono" value='<?php echo html_escape($respon['telefono']);?>'>
    </div>
    </div>
            <?php
            if($this->session->userdata('historial')[1]=='PARTICULAR' || $this->session->userdata('historial')[1]=='ESTUDIANTE' || $this->session->userdata('historial')[1]=='BENEFICIARIO')
            echo "<button type='submit' class='btn btn-primary'>Guardar cambios</button>";
            ?>
        </form>
        <?php if($this->session->userdata('historial')[1]=='ASEGURADO'): ?>
        <p class="record-hint">El contacto del asegurado forma parte de sus datos personales.<?php if(in_array($this->session->userdata('rol'),array('Administrador Consultorio','Recepcion'),true)): ?> <a class="btn btn-primary" href="<?=poli_historial_url('Paciente/editarPersona')?>#contacto-seccion"><i class="fas fa-pen" aria-hidden="true"></i> Editar contacto de emergencia</a><?php endif; ?></p>
        <?php endif; ?>
    </div>
</div>
