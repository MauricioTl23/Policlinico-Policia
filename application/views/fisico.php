<div class="card record-card">
    <div class="card-body">
        <div class="record-intro"><h2 class="record-heading">Examen físico</h2><p class="record-hint">Describe los hallazgos por región. Los cambios se guardan al presionar «Guardar cambios».</p></div>
        <form method="POST" action="<?php echo base_url();?>Fisico/update" class="record-form">
<?=poli_csrf_field()?>
            <input type="hidden" id="idfis" name="idfis" required value='<?php echo html_escape($fisico['id_fisico'])?>'>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="general">Estado General</label>
                    <input type="text" class="form-control" id="general" name="general" value='<?php echo html_escape($fisico['general'])?>'>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="piel">Piel y Anexos</label>
                    <input type="text" class="form-control" id="piel" name="piel" value='<?php echo html_escape($fisico['piel_anexo'])?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="cabeza">Cabeza y Cuello</label>
                    <input type="text" class="form-control" id="cabeza" name="cabeza" value='<?php echo html_escape($fisico['cabeza_cuello'])?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="torax">Tórax</label>
                    <input type="text" class="form-control" id="torax" name="torax" value='<?php echo html_escape($fisico['torax'])?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="pulmon">Pulmones</label>
                    <input type="text" class="form-control" id="pulmon" name="pulmon" value='<?php echo html_escape($fisico['pulmon'])?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="cardio">Cardíaco</label>
                    <input type="text" class="form-control" id="cardio" name="cardio" value='<?php echo html_escape($fisico['cardio'])?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="abdomen">Abdomen</label>
                    <input type="text" class="form-control" id="abdomen" name="abdomen" value='<?php echo html_escape($fisico['abdomen'])?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="genito">Genitourinario</label>
                    <input type="text" class="form-control" id="genito" name="genito" value='<?php echo html_escape($fisico['genitour'])?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="extrem">Extremidades</label>
                    <input type="text" class="form-control" id="extrem" name="extrem" value='<?php echo html_escape($fisico['extremidad'])?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="conciencia">Estado de Conciencia</label>
                    <input type="text" class="form-control" id="conciencia" name="conciencia" value='<?php echo html_escape($fisico['conciencia'])?>'>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-12">
                    <label for="otro">Otros (especificar)</label>
                    <input type="text" class="form-control" id="otro" name="otro" value='<?php echo html_escape($fisico['otro'])?>'>
                </div>
            </div>
            <button type='submit' class='btn btn-primary'>Guardar cambios</button>

        </form>
    </div>
</div>
