<hr>
<div class="card">
  <div class="card-header text-white bg-success">
    Pacientes Particular 
  </div>
  <div class="card-body">
    <h5 class="card-title">En Consulta <?php echo date("d/m/Y");?></h5>
    <table id="example" class="display" style="width:100%">
      <thead class="thead-dark">
        <tr>
          <th scope="col">NHC</th>
          <th scope="col">CI</th>
          <th scope="col">Nombre</th>
          <th scope="col">Paterno</th>
          <th scope="col">Materno</th>
          <th scope="col">Tipo</th>
          <th scope="col">Opcion</th>

        </tr>
      </thead>
      <tbody>
        <?php
            $query=$this->db->query("SELECT h.id_historial,p.id_paciente,h.codigo,ci,nombre,apellido_paterno,apellido_materno,h.tipo
             FROM medic.paciente p, medic.historial h, medic.consulta_signo_vital v where p.id_paciente=h.fk_id_paciente 
             and h.id_historial=v.fk_id_historial and date(v.fecha)=current_date
             and (tipo='PARTICULAR' OR tipo='ESTUDIANTE')");
            foreach ($query->result() as $row){
            echo "<tr>
                <td>$row->codigo</td>
                <td>$row->ci</td>
                <td>$row->nombre</td>
                <td>$row->apellido_paterno</td>
                <td>$row->apellido_materno</td>
                <td>$row->tipo</td>
                <td>
                <a class='btn reg btn-outline-info' href='".base_url()."Menu/datosPaciente/$row->id_historial'>VER</a>
                </td>
            </tr>";
            };
        ?>
      </tbody>
    </table>
  </div>
</div>
<hr>
<div class="card">
  <div class="card-header ">
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
      Registrar Nuevo
    </button>
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Registro de Paciente </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form method="POST" action="<?php echo base_url();?>Paciente/crearParticular">
              <div class="form-row">
                <div class="form-group col-md-4">
                  <label for="ci">CI:</label>
                  <input type="text" class="form-control" id="ci" name="ci" required placeholder="Cedula de Identidad">
                  <span id='cierror' name='cierror' style='color:red;'></span>
                </div>
                <div class="form-group col-md-4">
                  <label for="tipo">Tipo:</label>
                  <select id="tipo" name="tipo" class="form-control">
                    <option selected value='PARTICULAR'>PARTICULAR</option>
                    <option value='ESTUDIANTE'>ESTUDIANTE</option>
                  </select>
                </div>
                <div class="form-group col-md-4">
                  <label for="lugar">Lugar:</label>
                  <select id="lugar" name="lugar" class="form-control">
                    <option selected value='EXTERNO'>EXTERNO</option>
                    <option value='ESBAPOL HUANUNI'>ESBAPOL HUANUNI</option>
                    <option value='ESBAPOL CARACOLLO'>ESBAPOL CARACOLLO</option>
                  </select>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-md-4">
                  <label for="paterno">Paterno:</label>
                  <input type="text" class="form-control" id="paterno" name="paterno" required placeholder="apellido paterno" pattern="[A-Z]+" min='1'>
                </div>
                <div class="form-group col-md-4">
                  <label for="materno">Materno:</label>
                  <input type="text" class="form-control" id="materno" name="materno" required placeholder="apellido materno">
                </div>
                <div class="form-group col-md-4">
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
                    <input type="date" class="form-control" id="fechanac" required name="fechanac" value="<?php echo date("Y-m-d");?>" >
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
                    <input type="text" class="form-control" id="profesion" name="profesion" value=''>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group col-md-4">
                  <label for="direc">Direccion:</label>
                    <input type="text" class="form-control" id="direc" name="direc" value='' placeholder='# calles'>
                </div>
                <div class="form-group col-md-4">
                  <label for="telefono">Telefono:</label>
                  <input type="number" class="form-control" id="telefono" name="telefono" min=0 value=0>
                </div>
                <div class="form-group col-md-4">
                    <label for="celular">Celular:</label>
                    <input type="number" class="form-control" id="celular" name="celular" min=0 value=0>
                </div>
              </div>

          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary" id='crear' name='crear'>Crear Historia Clinica</button>
            <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
          </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <div class="card-body">
    <h5 class="card-title">Listado de Pacientes Asegurados</h5>
    <table id="example2" class="display" style="width:100%">
      <thead class="thead-dark">
        <tr>
          <th scope="col">NHC</th>
          <th scope="col">CI</th>
          <th scope="col">Nombres</th>
          <th scope="col">Paterno</th>
          <th scope="col">Materno</th>
          <th scope="col">Tipo</th>
          <th scope="col">Opcion</th>
        </tr>
      </thead>
      <tbody>

        <?php
            $rol=$this->session->userdata('rol');
            $query=$this->db->query("SELECT h.id_historial,p.id_paciente,h.codigo,ci,nombre,apellido_paterno,apellido_materno,h.tipo
             FROM medic.paciente p, medic.historial h where p.id_paciente=h.fk_id_paciente and (tipo='PARTICULAR' OR tipo='ESTUDIANTE')");
            foreach ($query->result() as $row){
            echo "<tr>
                <td>$row->codigo</td>
                <td>$row->ci</td>
                <td>$row->nombre</td>
                <td>$row->apellido_paterno</td>
                <td>$row->apellido_materno</td>
                <td>$row->tipo</td>
                <td>";
                if($rol!='Psicologo')
                echo "<a class='btn reg btn-outline-warning' data-idhistorial='$row->id_historial' data-toggle='modal' data-target='#exampleconsulta'>Consulta</a>";
                echo "<a class='btn reg btn-outline-info' href='".base_url()."Menu/datosPaciente/$row->id_historial'>VER</a>
                </td>
            </tr>";
            };
        ?>
      </tbody>
    </table>

    
  </div>
</div>
<div class="modal fade" id="exampleconsulta" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Registrar Datos de Consulta</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form method="POST" action="<?php echo base_url();?>Signo/storep">
              <div class="form-group ">
                <input type="hidden" class="form-control" id="idhist" name="idhist" required>
                <h4>Registro de Signos Vitales</h4>
              </div>
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="talla">Talla[cm]:</label>
                  <input type="number" class="form-control" id="talla" name="talla" required placeholder="centimetros" min=0 max=400 value=0>
                </div>
                <div class="form-group col-md-6">
                  <label for="peso">Peso[Kg]:</label>
                  <input type="number" class="form-control" id="peso" name="peso" required placeholder="Kilogramos" min=0.00 max=500.00 step=0.01 value=0>
                </div>
              </div>
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="tempt">Temperatura[°C]:</label>
                  <input type="number" class="form-control" id="tempt" name="tempt" required placeholder="°C" min=0.0 max=100.0 step=0.1 value=0>
                </div>
                <div class="form-group col-md-6">
                  <label for="fc">Frecuencia Cardiaca:</label>
                  <input type="number" class="form-control" id="fc" name="fc" required placeholder="lpm" min=0 max=200  value=0>
                </div>
              </div>
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="pa">Presion Arterial(000/000):</label>
                  <input type="text" class="form-control" id="pa" name="pa" required placeholder="mmHg"  value='000/000' pattern='[0-9]{1,3}/[0-9]{1,3}'>
                </div>
                <div class="form-group col-md-6">
                  <label for="fr">Frecuencia Respiratoria:</label>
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