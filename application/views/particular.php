<?php $recepcion=$this->session->userdata('rol')==='Recepcion'; ?>
<div class="list-jump"><a href="#patient-directory"><i class="fas fa-search" aria-hidden="true"></i> Ir al directorio de pacientes <i class="fas fa-arrow-down" aria-hidden="true"></i></a></div>

<?php if(!$recepcion): ?>
<div class="card">
  <div class="card-header text-white bg-success">
    Particulares y estudiantes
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
        <?php
            $query=$this->db->query("SELECT h.id_historial,p.id_paciente,h.codigo,ci,nombre,apellido_paterno,apellido_materno,h.tipo
             FROM medic.paciente p, medic.historial h, medic.consulta_signo_vital v where p.id_paciente=h.fk_id_paciente
             and h.id_historial=v.fk_id_historial and date(v.fecha)=current_date
             and (tipo='PARTICULAR' OR tipo='ESTUDIANTE') and h.anulado_at is null");
            foreach ($query->result() as $row){
            echo "<tr>
                <td>".html_escape($row->codigo)."</td>
                <td>".html_escape($row->ci)."</td>
                <td>".html_escape($row->nombre)."</td>
                <td>".html_escape($row->apellido_paterno)."</td>
                <td>".html_escape($row->apellido_materno)."</td>
                <td>".html_escape($row->tipo)."</td>
                <td>
                <a class='btn reg btn-outline-info' href='".base_url()."Menu/datosPaciente/".html_escape($row->id_historial)."'>Abrir historial</a>
                </td>
            </tr>";
            };
        ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>
<hr>
<div class="card directory-card" id="patient-directory">
  <div class="card-header ">
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
      Registrar paciente
    </button>
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Registrar nuevo paciente</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar ventana">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form method="POST" action="<?php echo base_url();?>Paciente/crearParticular">
<?=poli_csrf_field()?>
              <div class="form-row">
                <div class="form-group col-md-4">
                  <label for="ci">CI</label>
                  <input type="text" class="form-control" id="ci" name="ci" required placeholder="Cédula de identidad">
                  <span id='cierror' name='cierror' style='color:red;'></span>
                </div>
                <div class="form-group col-md-4">
                  <label for="tipo">Tipo</label>
                  <select id="tipo" name="tipo" class="form-control">
                    <option selected value='PARTICULAR'>PARTICULAR</option>
                    <option value='ESTUDIANTE'>ESTUDIANTE</option>
                  </select>
                </div>
                <div class="form-group col-md-4">
                  <label for="lugar">Lugar</label>
                  <select id="lugar" name="lugar" class="form-control">
                    <option selected value='EXTERNO'>EXTERNO</option>
                    <option value='ESBAPOL HUANUNI'>ESBAPOL HUANUNI</option>
                    <option value='ESBAPOL CARACOLLO'>ESBAPOL CARACOLLO</option>
                  </select>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-md-4">
                  <label for="paterno">Apellido paterno</label>
                  <input type="text" class="form-control" id="paterno" name="paterno" required placeholder="apellido paterno">
                </div>
                <div class="form-group col-md-4">
                  <label for="materno">Apellido materno</label>
                  <input type="text" class="form-control" id="materno" name="materno" required placeholder="apellido materno">
                </div>
                <div class="form-group col-md-4">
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
                    <input type="date" class="form-control" id="fechanac" required name="fechanac" value="" >
                </div>
                <div class="form-group col-md-4">
                    <label for="sangre">Grupo sanguíneo</label>
                    <select id="sangre" name="sangre" class="form-control">
                        <option selected value=''>Sin dato</option>
                        <option value='O+'>O+</option>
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
                    <input type="text" class="form-control" id="profesion" name="profesion" value=''>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-md-4">
                  <label for="direc">Dirección</label>
                    <input type="text" class="form-control" id="direc" name="direc" value='' placeholder='# calles'>
                </div>
                <div class="form-group col-md-4">
                  <label for="telefono">Teléfono</label>
                  <input type="number" class="form-control" id="telefono" name="telefono" min=0 value="">
                </div>
                <div class="form-group col-md-4">
                    <label for="celular">Celular</label>
                    <input type="number" class="form-control" id="celular" name="celular" min=0 value="">
                </div>
              </div>

          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary" id='crear' name='crear'>Crear historial clínico</button>
            <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
          </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <div class="card-body">
    <h5 class="card-title">Directorio de particulares y estudiantes</h5>
    <p class="section-hint">Busca por nombre, cédula de identidad o número de historial.</p>
    <table id="example2" class="display" style="width:100%">
      <thead class="thead-dark">
        <tr>
          <th scope="col">Historial</th>
          <th scope="col">CI</th>
          <th scope="col">Nombres</th>
          <th scope="col">Ap. paterno</th>
          <th scope="col">Ap. materno</th>
          <th scope="col">Tipo</th>
          <th scope="col">Acciones</th>
        </tr>
      </thead>
      <tbody>

        <?php
            $rol=$this->session->userdata('rol');
            $query=$this->db->query("SELECT h.id_historial,p.id_paciente,h.codigo,ci,nombre,apellido_paterno,apellido_materno,h.tipo
             FROM medic.paciente p, medic.historial h where p.id_paciente=h.fk_id_paciente and (tipo='PARTICULAR' OR tipo='ESTUDIANTE') and h.anulado_at is null");
            foreach ($query->result() as $row){
            echo "<tr>
                <td>".html_escape($row->codigo)."</td>
                <td>".html_escape($row->ci)."</td>
                <td>".html_escape($row->nombre)."</td>
                <td>".html_escape($row->apellido_paterno)."</td>
                <td>".html_escape($row->apellido_materno)."</td>
                <td>".html_escape($row->tipo)."</td>
                <td>";
                if(!in_array($rol,array('Psicologo','Recepcion'),true))
                echo "<a class='btn reg btn-outline-warning' data-idhistorial='".html_escape($row->id_historial)."' data-toggle='modal' data-target='#exampleconsulta'>Nueva consulta</a>";
                echo "<a class='btn reg btn-outline-info' href='".base_url()."Menu/datosPaciente/".html_escape($row->id_historial)."'>Abrir historial</a>
                </td>
            </tr>";
            };
        ?>
      </tbody>
    </table>


  </div>
</div>
<?php if(!$recepcion): ?>
<div class="modal fade" id="exampleconsulta" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Nueva consulta · Signos vitales</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar ventana">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form method="POST" action="<?php echo base_url();?>Signo/storep">
<?=poli_csrf_field()?>
              <div class="form-group ">
                <input type="hidden" class="form-control" id="idhist" name="idhist" required>
                <h4>Registro de Signos Vitales</h4>
              </div>
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="talla">Talla (cm)</label>
                  <input type="number" class="form-control" id="talla" name="talla" required placeholder="centimetros" min=0 max=400 value=0>
                </div>
                <div class="form-group col-md-6">
                  <label for="peso">Peso[Kg]</label>
                  <input type="number" class="form-control" id="peso" name="peso" required placeholder="Kilogramos" min=0.00 max=500.00 step=0.01 value=0>
                </div>
              </div>
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="tempt">Temperatura[°C]</label>
                  <input type="number" class="form-control" id="tempt" name="tempt" required placeholder="°C" min=0.0 max=100.0 step=0.1 value=0>
                </div>
                <div class="form-group col-md-6">
                  <label for="fc">Frecuencia cardíaca (lpm)</label>
                  <input type="number" class="form-control" id="fc" name="fc" required placeholder="lpm" min=0 max=200  value=0>
                </div>
              </div>
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="pa">Presion Arterial(000/000)</label>
                  <input type="text" class="form-control" id="pa" name="pa" required placeholder="mmHg"  value='000/000' pattern='[0-9]{1,3}/[0-9]{1,3}'>
                </div>
                <div class="form-group col-md-6">
                  <label for="fr">Frecuencia respiratoria (rpm)</label>
                  <input type="number" class="form-control" id="fr" name="fr" required placeholder="rpm" min=0 max=100  value=0>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary">Crear Consulta</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            </div>
          </form>
          </div>
        </div>
      </div>
    </div>

<?php endif; ?>
