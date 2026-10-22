<div class="card record-card">
    <div class="card-body">
        <div class="record-intro"><h2 class="record-heading">Consultas de odontología</h2><p class="record-hint">Registra los signos vitales de la atención y después la consulta del odontólogo.</p></div>
        <button type="button" class="btn btn-primary" data-idhistorial='<?php echo html_escape($this->session->userdata('historial')[0]);?>' data-toggle="modal" data-target="#exampleconsulta"><i class="fas fa-plus" aria-hidden="true"></i> Nueva consulta</button>
        <h3 class="record-subheading">Atenciones recientes sin consulta</h3>
        <p class="record-hint">Signos vitales de los últimos 30 días. Registra la consulta desde cada fila.</p>
        <div class="record-table"><table class="table">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Talla</th>
                <th>Peso</th>
                <th>Temperatura</th>
                <th>FC</th>
                <th>PA</th>
                <th>FR</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $rol=$this->session->userdata('rol');
        $query=$this->db->query("SELECT id_signo,sv.fecha,talla,peso,temperatura,fc,fr,pa
        FROM medic.consulta_signo_vital sv
        where date(sv.fecha) >= now() - '30 days'::interval and
          sv.fk_id_historial=".$this->session->userdata('historial')[0]." order by sv.fecha desc");
            foreach ($query->result() as $row){
            echo "<tr>
                <td>".html_escape($row->fecha)."</td>
                <td>".html_escape($row->talla)."</td>
                <td>".html_escape($row->peso)."</td>
                <td>".html_escape($row->temperatura)."</td>
                <td>".html_escape($row->fc)."</td>
                <td>".html_escape($row->pa)."</td>
                <td>".html_escape($row->fr)."</td>
                <td>";
                if($rol=='Odontologo'){
                  echo "<button type='button' class='btn btn-primary' data-toggle='modal' data-target='#exampleModal' data-idsigno='".html_escape($row->id_signo)."'>
                    Registrar Consulta
                    </button> "; }
                    echo  "</td>
            </tr>";
            };
            if(!$query->num_rows()){ echo "<tr class='record-empty'><td colspan='8'>No hay atenciones pendientes. Usa «Nueva consulta» para registrar signos vitales.</td></tr>"; }
        ?>
        </tbody>
        </table></div>

      <!-- Modal -->
      <div class="modal fade " id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Nueva Consulta en Odontologia</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar ventana">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">

            <form method="POST" action="<?php echo base_url();?>ConsultaO/storeodn">
<?=poli_csrf_field()?>
            <div class="form-row">
              <div class="form-group col-md-3">
                <label for="talla">Talla (cm)</label>
                <input type="text" class="form-control" id="talla" name="talla">
              </div>
              <div class="form-group col-md-3">
                <label for="peso">Peso (kg)</label>
                <input type="text" class="form-control" id="peso" name="peso">
              </div>
              <div class="form-group col-md-3">
                <label for="edad">Edad</label>
                <input type="text" class="form-control" id="edad" name="edad" disabled value='<?php echo html_escape($this->session->userdata('edad'));?>'>
              </div>
              <div class="form-group col-md-3">
                <label for="imc">IMC</label>
                <input type="text" class="form-control" id="imc" name="imc">
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-3">
                <label for="temp">Temperatura</label>
                <input type="text" class="form-control" id="temp" name="temp">
              </div>
              <div class="form-group col-md-3">
                <label for="fc">FC</label>
                <input type="text" class="form-control" id="fc" name="fc">
              </div>
              <div class="form-group col-md-3">
                <label for="pa">PA</label>
                <input type="text" class="form-control" id="pa" name="pa">
              </div>
              <div class="form-group col-md-3">
                <label for="fr">FR</label>
                <input type="text" class="form-control" id="fr" name="fr">
              </div>
            </div>
            <hr>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="idodonto">Pieza Dental</label>
                <select id="idodonto" name="idodonto" class="form-control" required>
                        <option selected value="">Seleccione</option>
                        <?php
                            $query=$this->db->query("SELECT * FROM medic.odontograma
                            where fk_id_historial=?",array($this->session->userdata('historial')[0]));
                             foreach ($query->result() as $row){
                         echo '<option value="'.html_escape($row->id_odonto).'">'.html_escape($row->diente).'</option>';
                             }
                             ?>

                    </select>
                <input type="hidden" id="idsigno" name="idsigno">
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
              <div class="form-group col-md-12">
                <label for="diag">Diagnóstico</label>
                <textarea class="form-control" id="diag" name="diag"></textarea>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="trata">Tratamiento</label>
                <textarea class="form-control" id="trata" name="trata" required></textarea>
              </div>
            </div>


            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="resumen">Resumen (informe)</label>
                <input type="text" class="form-control" id="resumen" name="resumen" required>
              </div>
            </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
              <button type="submit" class="btn btn-primary">Registrar</button>
          </form>
            </div>
          </div>
        </div>
      </div>

        <h3 class="record-subheading">Consultas realizadas</h3>
        <table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Pieza</th>
                <th>Diagnóstico</th>
                <th>CIE-10</th>
                <th>Tratamiento</th>
                <th>Resumen</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($odn as $row) {
                echo '<tr>';
                echo '<td>'.html_escape($row['fecha']).'</td>';
                echo '<td>'.html_escape($row['diente']).'</td>';
                echo '<td>'.html_escape($row['diagnostico']).'</td>';
                echo '<td>'.html_escape($row['codigo']).'</td>';
                echo '<td>'.html_escape($row['tratamiento']).'</td>';
                echo '<td>'.html_escape($row['resumen_t']).'</td>';
                echo '<td>';
                if($rol=='Odontologo')
                {echo '<button class="btn btn-info" data-toggle="modal" data-idodn="'.html_escape($row['id_consulta_o']).'" data-target="#exampleModal2">Actualiza-Odn</button>';
                echo '<button class="btn btn-warning" data-toggle="modal" data-idsigno="'.html_escape($row['fk_id_consulta_sv']).'" data-target="#examplesigno3"><i class="fas fa-heartbeat" aria-hidden="true"></i> Editar signos</button>';
                }
                echo '</td>';
                echo '</tr>';
            }
            ?>
        </tbody>
        </table>
        <div class="print-bar">
            <form action="<?php echo base_url();?>Impresion/consulta_odonto" method="post">
<?=poli_csrf_field()?>
                <label for="fecini">Imprimir consultas desde</label>
                <input type="date" name="fecini" id="fecini" value='<?php echo date('Y-m-d');?>' max='<?php echo date('Y-m-d');?>'>
                <button type="submit" class='btn btn-primary'><i class="fas fa-print" aria-hidden="true"></i> Imprimir</button>
            </form>
        </div>
    </div>
</div>

      <div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg " role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Modificar Consulta Odontologia</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar ventana">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">

            <form method="POST" action="<?php echo base_url();?>ConsultaO/updateo">
<?=poli_csrf_field()?>
            <div class="form-row">
              <div class="form-group col-md-3">
                <label for="talla2">Talla (cm)</label>
                <input type="text" class="form-control" id="talla2" name="talla2">
              </div>
              <div class="form-group col-md-3">
                <label for="peso2">Peso (kg)</label>
                <input type="text" class="form-control" id="peso2" name="peso2">
              </div>
              <div class="form-group col-md-3">
                <label for="edad2">Edad</label>
                <input type="text" class="form-control" id="edad2" name="edad2" disabled value='<?php echo html_escape($this->session->userdata('edad'));?>'>
              </div>
              <div class="form-group col-md-3">
                <label for="imc2">IMC</label>
                <input type="text" class="form-control" id="imc2" name="imc2">
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-3">
                <label for="temp2">Temperatura</label>
                <input type="text" class="form-control" id="temp2" name="temp2">
              </div>
              <div class="form-group col-md-3">
                <label for="fc2">FC</label>
                <input type="text" class="form-control" id="fc2" name="fc2">
              </div>
              <div class="form-group col-md-3">
                <label for="pa2">PA</label>
                <input type="text" class="form-control" id="pa2" name="pa2">
              </div>
              <div class="form-group col-md-3">
                <label for="fr2">FR</label>
                <input type="text" class="form-control" id="fr2" name="fr2">
              </div>
            </div>
            <hr>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="idodonto2">Pieza Dental</label>
                <select id="idodonto2" name="idodonto2" class="form-control" required>
                        <option selected value="">Seleccione</option>
                        <?php
                            $query=$this->db->query("SELECT * FROM medic.odontograma
                            where fk_id_historial=?",array($this->session->userdata('historial')[0]));
                             foreach ($query->result() as $row){
                         echo '<option value="'.html_escape($row->id_odonto).'">'.html_escape($row->diente).'</option>';
                             }
                             ?>

                    </select>
                <input type="hidden" id="idsigno2" name="idsigno2">
                <input type="hidden" id="idodn2" name="idodn2">

              </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-8">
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
                <div class="form-group col-md-4">
                    <label for="cod2">Código</label>
                    <input type="text" class="form-control" id="cod2" name="cod2">
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="diag2">Diagnóstico</label>
                <textarea class="form-control" id="diag2" name="diag2"></textarea>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="trata2">Tratamiento</label>
                <textarea class="form-control" id="trata2" name="trata2"></textarea>
              </div>
            </div>


            <div class="form-row">
              <div class="form-group col-md-12">
                <label for="resumen2">Resumen (informe)</label>
                <input type="text" class="form-control" id="resumen2" name="resumen2">
              </div>
            </div>            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
              <button type="submit" class="btn btn-primary">Guardar cambios</button>
          </form>
            </div>
          </div>
        </div>
      </div>

      <div class="modal fade" id="examplesigno3" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Modificar Datos de Signos Vitales</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar ventana">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form method="POST" action="<?php echo base_url();?>ConsultaO/updatesv">
<?=poli_csrf_field()?>
              <div class="form-group ">
                <input type="hidden" class="form-control" id="idsigno3" name="idsigno3">
                <p class="record-hint">Corrige los valores medidos durante la atención.</p>
              </div>
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="talla3">Talla (cm)</label>
                  <input type="number" class="form-control" id="talla3" name="talla3" required placeholder="centimetros" min=0 max=400>
                </div>
                <div class="form-group col-md-6">
                  <label for="peso3">Peso (kg)</label>
                  <input type="number" class="form-control" id="peso3" name="peso3" required placeholder="Kilogramos" min=0.00 max=300.00 step=0.01>
                </div>
              </div>
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="temp3">Temperatura (°C)</label>
                  <input type="number" class="form-control" id="temp3" name="temp3" required placeholder="°C" min=0.0 max=100.0 step=0.1>
                </div>
                <div class="form-group col-md-6">
                  <label for="fc3">Frecuencia cardíaca (lpm)</label>
                  <input type="number" class="form-control" id="fc3" name="fc3" required placeholder="lpm" min=0 max=200 >
                </div>
              </div>
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="pa3">Presión arterial (mmHg)</label>
                  <input type="text" class="form-control" id="pa3" name="pa3" required placeholder="mmHg"  pattern='[0-9]{2,3}/[0-9]{2,3}'>
                </div>
                <div class="form-group col-md-6">
                  <label for="fr3">Frecuencia respiratoria (rpm)</label>
                  <input type="number" class="form-control" id="fr3" name="fr3" required placeholder="rpm" min=0 max=100 >
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary">Modificar Signos</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
          </form>
          </div>
        </div>
      </div>
    </div>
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
            <form method="POST" action="<?php echo base_url();?>ConsultaO/storesigno">
<?=poli_csrf_field()?>
              <div class="form-group ">
                <input type="hidden" class="form-control" id="idhist" name="idhist">
                <p class="record-hint">Anota los valores medidos durante la atención.</p>
              </div>
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="fechac">Fecha</label>
                  <input type="date" class="form-control" id="fechac" name="fechac" required value='<?php echo date('Y-m-d');?>'>
                </div>
                <div class="form-group col-md-6">
                  <label for="horac">Hora</label>
                  <input type="time" class="form-control" id="horac" name="horac" required value='<?php echo date('H:i');?>'>
                </div>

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
              <button type="submit" class="btn btn-primary">Registrar signos vitales</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
          </form>
          </div>
        </div>
      </div>
    </div>
