<div class="card record-card">
    <div class="card-body">
        <div class="record-intro"><h2 class="record-heading">Grupo familiar</h2><p class="record-hint">Registra a los familiares del paciente y mantén sus datos de contacto al día.</p></div>
        <br>
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
        Agregar Familiar
      </button>

      <!-- Modal -->
      <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModal-title" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModal-title">Agregar Familiar</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar ventana">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">

            <form method="POST" action="<?php echo base_url();?>Familiar/store">
<?=poli_csrf_field()?>
            <div class="form-row">
              <div class="form-group col-md-4">
                <label for="nombre">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre" required>
              </div>
              <div class="form-group col-md-4">
                <label for="paterno">Apellido Paterno</label>
                <input type="text" class="form-control" id="paterno" name="paterno" required>
              </div>
              <div class="form-group col-md-4">
                <label for="materno">Apellido Materno</label>
                <input type="text" class="form-control" id="materno" name="materno" required>
              </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="parentesco">Parentesco</label>
                    <input type="text" class="form-control" id="parentesco" name="parentesco" >
                </div>
                <div class="form-group col-md-4">
                    <label for="fechanac">Fecha Nacimiento</label>
                    <input type="date" class="form-control" id="fechanac" name="fechanac" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="civil">Estado Civil</label>
                    <select id="civil" name="civil" class="form-control">
                        <option selected value="SOLTERO">SOLTERO</option>
                        <option value="CASADO">CASADO</option>
                        <option value="DIVORCIADO">DIVORCIADO</option>
                        <option value="VIUDO">VIUDO</option>
                        <option value="CONCUVINO">CONCUVINO</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="ocupacion">Ocupación</label>
                <input type="text" class="form-control" id="ocupacion" name="ocupacion">
              </div>
              <div class="form-group col-md-6">
                <label for="telefono">Teléfono</label>
                <input type="number" class="form-control" id="telefono" name="telefono">

              </div>

            </div>
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="direccion">Dirección</label>
                <input type="text" class="form-control" id="direccion" name="direccion">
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
                <th>Nombre </th>
                <th>Paterno</th>
                <th>Materno</th>
                <th>Parentesco</th>
                <th>Fecha Nac</th>
                <th>Ocupacion</th>
                <th>Telefono</th>
                <th>Direccion</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($fam as $row) {
                echo '<tr>';
                echo '<td>'.html_escape($row['nombre']).'</td>';
                echo '<td>'.html_escape($row['apellido_paterno']).'</td>';
                echo '<td>'.html_escape($row['apellido_materno']).'</td>';
                echo '<td>'.html_escape($row['parentesco']).'</td>';
                echo '<td>'.html_escape($row['fecha_nacimiento']).'</td>';
                echo '<td>'.html_escape($row['ocupacion']).'</td>';
                echo '<td>'.html_escape($row['telefono']).'</td>';
                echo '<td>'.html_escape($row['direccion']).'</td>';
                echo '<td><button class="btn btn-warning" data-toggle="modal" data-idfam="'.html_escape($row['id_familiar']).'" data-target="#exampleModal2"><i class="fas fa-pen" aria-hidden="true"></i> Editar</button></td>';
                echo '</tr>';
            }
            ?>
        </tbody>
        </table>
    </div>
</div>

      <div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModal2-title" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModal2-title">Editar familiar</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar ventana">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">

            <form method="POST" action="<?php echo base_url();?>Familiar/update">
<?=poli_csrf_field()?>
            <div class="form-row">
              <div class="form-group col-md-4">
                <label for="nombre2">Nombre</label>
                <input type="hidden"  id="idfam" name="idfam" required>
                <input type="text" class="form-control" id="nombre2" name="nombre2" required>
              </div>
              <div class="form-group col-md-4">
                <label for="paterno2">Apellido Paterno</label>
                <input type="text" class="form-control" id="paterno2" name="paterno2" required>
              </div>
              <div class="form-group col-md-4">
                <label for="materno2">Apellido Materno</label>
                <input type="text" class="form-control" id="materno2" name="materno2" required>
              </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="parentesco2">Parentesco</label>
                    <input type="text" class="form-control" id="parentesco2" name="parentesco2" >
                </div>
                <div class="form-group col-md-4">
                    <label for="fechanac2">Fecha Nacimiento</label>
                    <input type="date" class="form-control" id="fechanac2" name="fechanac2" required>
                </div>
                <div class="form-group col-md-4">
                    <label for="civil2">Estado Civil</label>
                    <select id="civil2" name="civil2" class="form-control">
                        <option value="SOLTERO">SOLTERO</option>
                        <option value="CASADO">CASADO</option>
                        <option value="DIVORCIADO">DIVORCIADO</option>
                        <option value="VIUDO">VIUDO</option>
                        <option value="CONCUVINO">CONCUVINO</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="ocupacion2">Ocupación</label>
                <input type="text" class="form-control" id="ocupacion2" name="ocupacion2">
              </div>
              <div class="form-group col-md-6">
                <label for="telefono2">Teléfono</label>
                <input type="number" class="form-control" id="telefono2" name="telefono2">

              </div>

            </div>
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="direccion2">Dirección</label>
                <input type="text" class="form-control" id="direccion2" name="direccion2">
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
