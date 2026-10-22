<div class="card record-card">
    <div class="card-body">
        <div class="record-intro"><h2 class="record-heading">Evaluaciones psicológicas</h2><p class="record-hint">Crea la hoja de evaluación del paciente y consulta las anteriores.</p></div>
        <br>
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
        Nueva hoja de psicología
      </button>

      <!-- Modal -->
      <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModal-title" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModal-title">Nueva hoja de psicología</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar ventana">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">

            <form method="POST" action="<?php echo base_url();?>Hpsicologia/store">
<?=poli_csrf_field()?>
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="resumen">Resumen Clínico Psicológico</label>
                <input type="text" class="form-control" id="resumen" name="resumen" required>
              </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="valorado">Aspectos Valorados</label>
                    <textarea type="text" class="form-control" id="valorado" name="valorado" ></textarea>
                </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="iq">Coeficiente Intelectual</label>
                <input type="text" class="form-control" id="iq" name="iq">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="depre">Depresión</label>
                <input type="text" class="form-control" id="depre" name="depre">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="ansie">Ansiedad</label>
                <input type="text" class="form-control" id="ansie" name="ansie">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="person">Personalidad</label>
                <input type="text" class="form-control" id="person" name="person">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="hsocial">Habilidad Social</label>
                <input type="text" class="form-control" id="hsocial" name="hsocial">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="conducta">Conducta</label>
                <textarea type="text" class="form-control" id="conducta" name="conducta"></textarea>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="prelim">Diagnostico Preliminar</label>
                <textarea type="text" class="form-control" id="prelim" name="prelim"></textarea>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="recomen">Recomendaciones</label>
                <textarea type="text" class="form-control" id="recomen" name="recomen"></textarea>
              </div>
            </div>

            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
              <button type="submit" class="btn btn-primary">Crear</button>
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
                <th>Resumen</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($hpsi as $row) {
                echo '<tr>';
                echo '<td>'.html_escape($row['fecha']).'</td>';
                echo '<td>'.html_escape($row['resumen']).'</td>';
                echo '<td>';
                echo '<button class="btn btn-warning" data-toggle="modal" data-idhpsi="'.html_escape($row['id_psicologia']).'" data-target="#exampleModal2"><i class="fas fa-pen" aria-hidden="true"></i> Editar</button>';
                echo "<a class='btn btn-info' href='".html_escape(poli_historial_url("Impresion/hojapsi/".(int)$row['id_psicologia']))."'><i class='fas fa-print' aria-hidden='true'></i> Imprimir</a>";
                echo '</td>';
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
              <h5 class="modal-title" id="exampleModal2-title">Editar hoja de psicología</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar ventana">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">

            <form method="POST" action="<?php echo base_url();?>Hpsicologia/update">
<?=poli_csrf_field()?>
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="resumen2">Resumen Clínico Psicológico</label>
                <input type="hidden" id="idhpsi" name="idhpsi" required>
                <input type="text" class="form-control" id="resumen2" name="resumen2" required>
              </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="valorado2">Aspectos Valorados</label>
                    <textarea type="text" class="form-control" id="valorado2" name="valorado2" ></textarea>
                </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="iq2">Coeficiente Intelectual</label>
                <input type="text" class="form-control" id="iq2" name="iq2">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="depre2">Depresión</label>
                <input type="text" class="form-control" id="depre2" name="depre2">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="ansie2">Ansiedad</label>
                <input type="text" class="form-control" id="ansie2" name="ansie2">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="person2">Personalidad</label>
                <input type="text" class="form-control" id="person2" name="person2">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="hsocial2">Habilidad Social</label>
                <input type="text" class="form-control" id="hsocial2" name="hsocial2">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="conducta2">Conducta</label>
                <textarea type="text" class="form-control" id="conducta2" name="conducta2"></textarea>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="prelim2">Diagnostico Preliminar</label>
                <textarea type="text" class="form-control" id="prelim2" name="prelim2"></textarea>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="recomen2">Recomendaciones</label>
                <textarea type="text" class="form-control" id="recomen2" name="recomen2"></textarea>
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
