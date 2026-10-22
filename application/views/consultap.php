<div class="card record-card">
    <div class="card-body">
        <div class="record-intro"><h2 class="record-heading">Consultas de psicología</h2><p class="record-hint">Registra cada sesión y revisa las consultas anteriores del paciente.</p></div>
        <br>
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
        Nueva Consulta
      </button>

      <!-- Modal -->
      <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Nueva Consulta en Psicologia</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar ventana">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">

            <form method="POST" action="<?php echo base_url();?>ConsultaP/store">
<?=poli_csrf_field()?>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="fecha">Fecha</label>
                <input type="date" class="form-control" id="fecha" name="fecha" value='<?php echo date('Y-m-d');?>' required>
              </div>
              <div class="form-group col-md-6">
                <label for="hora">Hora</label>
                <input type="time" class="form-control" id="hora" name="hora" value='<?php echo date('H:i');?>' required>
              </div>

            </div>
            <div class="form-row">
                <div class="form-group col-md-8">
                    <label for="cie10">Diagnóstico CIE-10</label>
                    <select id="cie10" name="cie10" class="form-control" required>
                        <option selected value="">Seleccione</option>
                        <?php
                            $query=$this->db->query("SELECT * FROM medic.cie10");
                             foreach ($query->result() as $row){
                         echo '<option value="'.html_escape($row->id_cie10).'">'.html_escape($row->descripcion).'</option>';
                             }
                             ?>

                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label for="cod">Código</label>
                    <input type="text" class="form-control" id="cod" name="cod">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="nivel">Nivel de Intervención</label>
                <select id="nivel" name="nivel" class="form-control" required>
                        <option selected value="INDIVIDUAL">INDIVIDUAL</option>
                        <option value="PAREJA">PAREJA</option>
                        <option value="FAMILIAR">FAMILIAR</option>
                </select>
              </div>
              <div class="form-group col-md-6">
                <label for="actividad">Actividad</label>
                <select id="actividad" name="actividad" class="form-control" required>
                        <option selected value="EVALUACION">EVALUACION</option>
                        <option value="PREVENCION">PREVENCION</option>
                        <option value="INTERVENCION">INTERVENCION</option>
                        <option value="ASESORAMIENTO">ASESORAMIENTO</option>
                </select>
              </div>

            </div>
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="obser">Observación</label>
                <input type="text" class="form-control" id="obser" name="obser">
              </div>
            </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
              <button type="submit" class="btn btn-primary">Agregar</button>
          </form>
            </div>
          </div>
        </div>
      </div>
        <hr>
        <table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Codigo_cie10</th>
                <th>Diagnóstico</th>
                <th>Nivel Int</th>
                <th>Actividad</th>
                <th>Observacion</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($psi as $row) {
                echo '<tr>';
                echo '<td>'.html_escape($row['fecha']).'</td>';
                echo '<td>'.html_escape($row['codigo']).'</td>';
                echo '<td>'.html_escape($row['descripcion']).'</td>';
                echo '<td>'.html_escape($row['nivel_int']).'</td>';
                echo '<td>'.html_escape($row['actividad']).'</td>';
                echo '<td>'.html_escape($row['observacion']).'</td>';
                echo '<td><button class="btn btn-warning" data-toggle="modal" data-idpsi="'.html_escape($row['id_cons_psi']).'" data-target="#exampleModal2"><i class="fas fa-pen" aria-hidden="true"></i> Editar</button></td>';
                echo '</tr>';
            }
            ?>
        </tbody>
        </table>
    </div>
</div>

      <div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Modificar Consulta</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar ventana">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">

            <form method="POST" action="<?php echo base_url();?>ConsultaP/update">
<?=poli_csrf_field()?>
            <div class="form-row">
            <div class="form-group col-md-6">
                <label for="fecha2">Fecha</label>
                <input type="hidden" class="form-control" id="idpsi" name="idpsi"  required>
                <input type="text" class="form-control" id="fecha2" name="fecha2"  disabled>
              </div>

            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="cie102">Diagnóstico CIE-10</label>
                    <select id="cie102" name="cie102" class="form-control" required>
                        <option selected value="">Seleccione</option>
                        <?php
                            $query=$this->db->query("SELECT * FROM medic.cie10");
                             foreach ($query->result() as $row){
                         echo '<option value="'.html_escape($row->id_cie10).'">'.html_escape($row->descripcion).'</option>';
                             }
                             ?>

                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="cod2">Código</label>
                    <input type="text" class="form-control" id="cod2" name="cod2"  required>
                </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="nivel2">Nivel de Intervención</label>
                <select id="nivel2" name="nivel2" class="form-control" required>
                        <option value="INDIVIDUAL">INDIVIDUAL</option>
                        <option value="PAREJA">PAREJA</option>
                        <option value="FAMILIAR">FAMILIAR</option>
                </select>
              </div>
              <div class="form-group col-md-6">
                <label for="actividad2">Actividad</label>
                <select id="actividad2" name="actividad2" class="form-control" required>
                        <option value="EVALUACION">EVALUACION</option>
                        <option value="PREVENCION">PREVENCION</option>
                        <option value="INTERVENCION">INTERVENCION</option>
                        <option value="ASESORAMIENTO">ASESORAMIENTO</option>
                </select>
              </div>

            </div>
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="obser2">Observación</label>
                <input type="text" class="form-control" id="obser2" name="obser2">
              </div>
            </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
              <button type="submit" class="btn btn-primary">Guardar cambios</button>
          </form>
            </div>
          </div>
        </div>
      </div>
