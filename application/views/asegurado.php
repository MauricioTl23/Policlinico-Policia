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
        <?php
            $query=$this->db->query("SELECT
             h.id_historial,p.id,h.codigo,ci,nombre,apellido_paterno,apellido_materno,h.tipo
             FROM public.personal p, medic.historial h, medic.consulta_signo_vital v
             where p.id=h.fk_id_paciente
             and h.id_historial=v.fk_id_historial
             and date(v.fecha)=current_date
             and tipo='ASEGURADO' and h.anulado_at is null");
            foreach ($query->result() as $row){
            echo "<tr>
                <td>".html_escape($row->codigo)."</td>
                <td>".html_escape($row->ci)."</td>
                <td>".html_escape($row->nombre)."</td>
                <td>".html_escape($row->apellido_paterno)."</td>
                <td>".html_escape($row->apellido_materno)."</td>
                <td>".html_escape($row->tipo)."</td>
                <td>
                <a class='btn btn-outline-info' href='".base_url()."Menu/datosPaciente/".html_escape($row->id_historial)."'>Abrir historial</a>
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
  <div class="card-header  ">
    <div class="directory-actions"><a class="btn btn-primary" href="<?=base_url('Paciente/nuevoAsegurado')?>"><i class="fas fa-user-plus" aria-hidden="true"></i> Registrar nuevo asegurado</a>
    <button type="button" class="btn btn-light" data-toggle="modal" data-target="#exampleModal">Abrir historial de personal ya registrado</button></div>
  <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Abrir historial de un asegurado</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar ventana">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <table id="example3" class="display" style="width:100%">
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
            <tbody>
              <?php
            $query=$this->db->query("SELECT p.id as id,ci,grado,nombre,apellido_paterno,apellido_materno
             FROM public.personal p where p.id not in (select h1.fk_id_paciente from medic.historial h1 where h1.tipo='ASEGURADO')");
            foreach ($query->result() as $row){
            echo "<tr>
                <td>".html_escape($row->ci)."</td>
                <td>".html_escape($row->grado)."</td>
                <td>".html_escape($row->nombre)."</td>
                <td>".html_escape($row->apellido_paterno)."</td>
                <td>".html_escape($row->apellido_materno)."</td>
                <td><form method='post' action='".base_url()."Paciente/crearAsegurado/".html_escape($row->id)."'>".poli_csrf_field()."<button type='submit' class='btn reg btn-outline-warning'>Registrar</button></form></td>
            </tr>";
            };
              ?>
            </tbody>
          </table>
          <script>
                var reg=document.getElementsByClassName('reg');
                for(var i=0;i<reg.length;i++){
                    reg[i].addEventListener('click',function(e){
                        if(!confirm('¿Crear el historial clínico de este paciente?')){
                            e.preventDefault();
                        }
                    });
                }

          </script>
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
    <table id="example2" class="display" style="width:100%">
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
  <tbody>

    <?php
     $rol=$this->session->userdata('rol');
            $query=$this->db->query("SELECT h.id_historial, p.id as id,h.codigo,ci,grado,nombre,apellido_paterno,apellido_materno
             FROM public.personal p, medic.historial h where p.id=h.fk_id_paciente and tipo='ASEGURADO' and h.anulado_at is null");
            foreach ($query->result() as $row){
            echo "<tr>
                <td>".html_escape($row->codigo)."</td>
                <td>".html_escape($row->ci)."</td>
                <td>".html_escape($row->grado)."</td>
                <td>".html_escape($row->nombre)."</td>
                <td>".html_escape($row->apellido_paterno)."</td>
                <td>".html_escape($row->apellido_materno)."</td>
                <td>";
                if(!in_array($rol,array('Psicologo','Recepcion'),true))
                echo "<a class='btn btn-outline-warning' data-idhistorial='".html_escape($row->id_historial)."' data-toggle='modal' data-target='#exampleconsulta'>Nueva consulta</a>";
                echo "<a class='btn btn-outline-info' href='".base_url()."Menu/datosPaciente/".html_escape($row->id_historial)."'>Abrir historial</a>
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
