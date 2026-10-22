<?php $recepcion=$this->session->userdata('rol')==='Recepcion'; ?>
<div class="list-jump"><a href="#patient-directory"><i class="fas fa-search" aria-hidden="true"></i> Ir al directorio de pacientes <i class="fas fa-arrow-down" aria-hidden="true"></i></a></div>

<?php if(!$recepcion): ?>
<div class="card">
  <div class="card-header text-white bg-success">
    Asegurados
  </div>
  <div class="card-body">
    <h5 class="card-title"><span class="live-dot" aria-hidden="true"></span> Atenciones de hoy <span class="card-date"><?php echo date("d/m/Y");?></span></h5>
    <p class="section-hint">Pacientes con una atención registrada hoy. Para abrir otro historial, vuelve a la pestaña «Directorio de pacientes».</p>
    <table id="example" class="display" style="width:100%">
  <thead class="thead-dark">
        <tr>
          <th scope="col">Historial</th>
          <th scope="col">CI</th>
          <th scope="col">Nombre</th>
          <th scope="col">Ap. paterno</th>
          <th scope="col">Ap. materno</th>
          <th scope="col">Tipo</th>
          <th scope="col">Acciones</th>

        </tr>
      </thead>
      <tbody>
        <?php foreach ($hoy as $row): ?>
        <tr>
            <td><?=html_escape($row['codigo'])?></td>
            <td><?=html_escape($row['ci'])?></td>
            <td><?=html_escape($row['nombre'])?></td>
            <td><?=html_escape($row['apellido_paterno'])?></td>
            <td><?=html_escape($row['apellido_materno'])?></td>
            <td><?=html_escape($row['tipo'])?></td>
            <td><a class="btn btn-outline-info" href="<?=base_url('Menu/datosPaciente/'.(int)$row['id_historial'])?>">Abrir historial</a></td>
        </tr>
        <?php endforeach; ?>
  </tbody>
</table>
  </div>
</div>
<?php endif; ?>
<hr>
<div class="card directory-card" id="patient-directory">
  <div class="card-header  ">
    <div class="directory-actions"><a class="btn btn-primary" href="<?=base_url('Paciente/nuevoAsegurado')?>"><i class="fas fa-user-plus" aria-hidden="true"></i> Registrar nuevo asegurado</a>
    <button type="button" class="btn btn-light" data-toggle="modal" data-target="#exampleModal">Abrir historial de personal ya registrado</button></div>
  <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModal-title" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModal-title">Abrir historial de un asegurado</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar ventana">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <table id="example3" data-tabla="pendientes_asegurados" class="display" style="width:100%">
            <thead>
              <tr>
                <th>CI</th>
                <th>Grado</th>
                <th>Nombre</th>
                <th>Paterno</th>
                <th>Materno</th>
                <th>Opcion</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
</div>
  <div class="card-body">
    <h5 class="card-title">Directorio de asegurados</h5>
    <p class="section-hint">Busca por nombre, cédula de identidad o número de historial.</p>
    <table id="example2" data-tabla="asegurados" class="display" style="width:100%">
  <thead class="thead-dark">
    <tr>
      <th scope="col">Historial</th>
      <th scope="col">CI</th>
      <th scope="col">Grado</th>
      <th scope="col">Nombres</th>
      <th scope="col">Ap. paterno</th>
      <th scope="col">Ap. materno</th>
      <th scope="col">Acciones</th>
    </tr>
  </thead>
  <tbody></tbody>
</table>
  </div>
</div>
<?php if(!$recepcion): ?>
<div class="modal fade" id="exampleconsulta" tabindex="-1" role="dialog" aria-labelledby="exampleconsulta-title" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleconsulta-title">Nueva consulta · Signos vitales</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar ventana">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form method="POST" action="<?php echo base_url();?>Signo/storea">
<?=poli_csrf_field()?>
              <div class="form-group ">
                <input type="hidden" class="form-control" id="idhist" name="idhist">
                <h4>Registro de Signos Vitales</h4>
              </div>
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="talla">Talla (cm)</label>
                  <input type="number" class="form-control" id="talla" name="talla" required placeholder="centimetros" min=0 max=400 value=0>
                </div>
                <div class="form-group col-md-6">
                  <label for="peso">Peso (kg)</label>
                  <input type="number" class="form-control" id="peso" name="peso" required placeholder="Kilogramos" min=0.00 max=300.00 step=0.01 value=0>
                </div>
              </div>
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="tempt">Temperatura (°C)</label>
                  <input type="number" class="form-control" id="tempt" name="tempt" required placeholder="°C" min=0.0 max=100.0 step=0.1 value=0>
                </div>
                <div class="form-group col-md-6">
                  <label for="fc">Frecuencia cardíaca (lpm)</label>
                  <input type="number" class="form-control" id="fc" name="fc" required placeholder="lpm" min=0 max=200  value=0>
                </div>
              </div>
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="pa">Presión arterial (mmHg)</label>
                  <input type="text" class="form-control" id="pa" name="pa" required placeholder="00/00 mmHg"  value='00/00' pattern='[0-9]{2,3}/[0-9]{2,3}'>
                </div>
                <div class="form-group col-md-6">
                  <label for="fr">Frecuencia respiratoria (rpm)</label>
                  <input type="number" class="form-control" id="fr" name="fr" required placeholder="rpm" min=0 max=100  value=0>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary">Crear Consulta</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
          </form>
          </div>
        </div>
      </div>
    </div>

<?php endif; ?>
