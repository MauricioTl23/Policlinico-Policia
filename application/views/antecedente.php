<div class="card record-card">
    <div class="card-body">
        <div class="record-intro"><h2 class="record-heading">Antecedentes personales y familiares</h2><p class="record-hint">Completa lo que el paciente refiera. Los cambios se guardan al presionar «Guardar cambios».</p></div>
        <form method="POST" action="<?php echo base_url();?>Antecedente/update" class="record-form record-form-3">
<?=poli_csrf_field()?>
            <input type="hidden" id="idant" name="idant" required value='<?php echo html_escape($ante['id_antecedente'])?>'>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="alergia">Alergia</label>
                    <input type="text" class="form-control" id="alergia" name="alergia" value='<?php echo html_escape($ante['alergia'])?>'>
                </div>
                <div class="form-group col-md-4">
                    <label for="asma">Asma</label>
                    <input type="text" class="form-control" id="asma" name="asma" value='<?php echo html_escape($ante['asma'])?>' >
                </div>
                <div class="form-group col-md-4">
                    <label for="diabete">Diabetes</label>
                    <input type="text" class="form-control" id="diabete" name="diabete" value='<?php echo html_escape($ante['diabete'])?>'>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="tuber">Tuberculosis</label>
                    <input type="text" class="form-control" id="tuber" name="tuber" value='<?php echo html_escape($ante['tuberc'])?>'>
                </div>
                <div class="form-group col-md-4">
                    <label for="hipert">Hipertensión</label>
                    <input type="text" class="form-control" id="hipert" name="hipert" value='<?php echo html_escape($ante['hiperten'])?>'>
                </div>
                <div class="form-group col-md-4">
                    <label for="hepat">Hepatitis</label>
                    <input type="text" class="form-control" id="hepat" name="hepat" value='<?php echo html_escape($ante['hepatitis'])?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="enfgast">Enf Gástrica</label>
                    <input type="text" class="form-control" id="enfgast" name="enfgast" value='<?php echo html_escape($ante['enf_gastrica'])?>'>
                </div>
                <div class="form-group col-md-4">
                    <label for="chagas">Chagas</label>
                    <input type="text" class="form-control" id="chagas" name="chagas" value='<?php echo html_escape($ante['chagas'])?>'>
                </div>
                <div class="form-group col-md-4">
                    <label for="enfrenal">Enf Renal</label>
                    <input type="text" class="form-control" id="enfrenal" name="enfrenal" value='<?php echo html_escape($ante['enf_renal'])?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="hemorra">Hemorragias</label>
                    <input type="text" class="form-control" id="hemorra" name="hemorra" value='<?php echo html_escape($ante['hemorragia'])?>'>
                </div>
                <div class="form-group col-md-4">
                    <label for="epilep">Epilepsia</label>
                    <input type="text" class="form-control" id="epilep" name="epilep" value='<?php echo html_escape($ante['epilepsia'])?>'>
                </div>
                <div class="form-group col-md-4">
                    <label for="cardio">Cardiopatía</label>
                    <input type="text" class="form-control" id="cardio" name="cardio" value='<?php echo html_escape($ante['cardiopatia'])?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="cancer">Cáncer</label>
                    <input type="text" class="form-control" id="cancer" name="cancer" value='<?php echo html_escape($ante['cancer'])?>'>
                </div>
                <div class="form-group col-md-4">
                    <label for="its">ITS</label>
                    <input type="text" class="form-control" id="its" name="its"  value='<?php echo html_escape($ante['its'])?>'>
                </div>
                <div class="form-group col-md-4">
                    <label for="vih">VIH</label>
                    <input type="text" class="form-control" id="vih" name="vih"  value='<?php echo html_escape($ante['vih'])?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="transpsi">Trastorno Psicológico</label>
                    <input type="text" class="form-control" id="transpsi" name="transpsi"  value='<?php echo html_escape($ante['transt_psi'])?>'>
                </div>
                <div class="form-group col-md-6">
                    <label for="itu">ITU</label>
                    <input type="text" class="form-control" id="itu" name="itu"  value='<?php echo html_escape($ante['itu'])?>'>
                </div>

            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="otro">Otro</label>
                    <textarea class="form-control" id="otro" name="otro"  ><?php echo html_escape($ante['otro'])?></textarea>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="nopat">No Patológicas</label>
                    <textarea class="form-control" id="nopat" name="nopat" value=''><?php echo html_escape($ante['no_pat'])?></textarea>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="fampat">Familiar Patológicas</label>
                    <textarea class="form-control" id="fampat" name="fampat" value=''><?php echo html_escape($ante['fam_pat'])?></textarea>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="famnopat">Familiar No Patológicas</label>
                    <textarea class="form-control" id="famnopat" name="famnopat" value=''><?php echo html_escape($ante['fam_no_pat'])?></textarea>
                </div>
            </div>
            <?php
            $rol=$this->session->userdata('rol');
            if($rol!='Psicologo')
            echo "<button type='submit' class='btn btn-primary'>Guardar cambios</button>";
            ?>
        </form>
    </div>
</div>
