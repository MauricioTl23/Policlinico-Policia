<hr>
<div class="card">
    <div class="card-header bg-success">
        Examen Bucal
    </div>
    <div class="card-body">
        <h3 style='text-align:center;'><p>Examen Bucal del Paciente</p></h3>
        <form method="POST" action="<?php echo base_url();?>Bucal/update">
<?=poli_csrf_field()?>
            <input type="hidden" id="idbucal" name="idbucal" required value='<?php echo html_escape($bucal['id_bucal']);?>'>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="higiene">Grado de Higiene:</label>
                    <select id="higiene" name="higiene" class="form-control" >
                        <option value='BUENO' <?php if($bucal['higuiene']=='BUENO') echo 'selected';?>>BUENO</option>
                        <option value='REGULAR' <?php if($bucal['higuiene']=='REGULAR') echo 'selected';?>>REGULAR</option>
                        <option value='MALO' <?php if($bucal['higuiene']=='MALO') echo 'selected';?>>MALO</option>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="protesis">Protesis:</label>
                    <select id="protesis" name="protesis" class="form-control" >
                        <option value='NO' <?php if($bucal['protesis']=='NO') echo 'selected';?>>NO</option>
                        <option value='FIJA' <?php if($bucal['protesis']=='FIJA') echo 'selected';?>>FIJA</option>
                        <option value='REMOVIBLE' <?php if($bucal['protesis']=='REMOVIBLE') echo 'selected';?>>REMOVIBLE</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="estpro">Estado de la Protesis:</label>
                    <input type="text" class="form-control" id="estpro" name="estpro" value='<?php echo html_escape($bucal['estado_prot']);?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="patprot">Patologia Asociada a la protesis:</label>
                    <input type="text" class="form-control" id="patprot" name="patprot" value='<?php echo html_escape($bucal['pat_protesis']);?>'>
                </div>
            </div>
            <br>
            <h4>DESCRIPCION DE SIGNOS Y SINTOMAS DENTALES MAS INPORTANTES</h4>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="dentario">Dentarios:</label>
                    <input type="text" class="form-control" id="dentario" name="dentario" value='<?php echo html_escape($bucal['dentario']);?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="mucosa">Mucosa Bucal:</label>
                    <input type="text" class="form-control" id="mucosa" name="mucosa" value='<?php echo html_escape($bucal['mucosa']);?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="glandula">Glandulas Salivales:</label>
                    <input type="text" class="form-control" id="glandula" name="glandula" value='<?php echo html_escape($bucal['glandula']);?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="lengua">Lengua:</label>
                    <input type="text" class="form-control" id="lengua" name="lengua" value='<?php echo html_escape($bucal['lengua']);?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="oclusion">Oclusion:</label>
                    <input type="text" class="form-control" id="oclusion" name="oclusion" value='<?php echo html_escape($bucal['oclusion']);?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="labio">Labios:</label>
                    <input type="text" class="form-control" id="labio" name="labio" value='<?php echo html_escape($bucal['labio']);?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="atm">ATM:</label>
                    <input type="text" class="form-control" id="atm" name="atm" value='<?php echo html_escape($bucal['atm']);?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="otro">Otros:</label>
                    <input type="text" class="form-control" id="otro" name="otro" value='<?php echo html_escape($bucal['otro']);?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="obser">Observaciones:</label>
                    <input type="text" class="form-control" id="obser" name="obser" value='<?php echo html_escape($bucal['observacion']);?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="tartaro">Presencia de Tartaro:</label>
                    <textarea class="form-control" id="tartaro" name="tartaro"  ><?php echo html_escape($bucal['tartaro']);?></textarea>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="mov">Movilidad Dentaria:</label>
                    <textarea class="form-control" id="mov" name="mov" ><?php echo html_escape($bucal['movilidad']);?></textarea>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="period">Bolsas Periodontales:</label>
                    <textarea class="form-control" id="period" name="period" ><?php echo html_escape($bucal['periodontal']);?></textarea>
                </div>
            </div>
            <button type='submit' class='btn btn-primary'>Guardar cambios</button>

        </form>
    </div>
</div>
