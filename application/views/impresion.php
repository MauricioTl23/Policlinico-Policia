<div class="card record-card">
    <div class="card-body">
        <div class="record-intro"><h2 class="record-heading">Imprimir historial</h2><p class="record-hint">Elige las secciones del historial que quieres incluir en el documento.</p></div>
        <form action="<?=base_url()?>Impresion/prueba" method="post">
<?=poli_csrf_field()?>
        <div class="form-group row">
            <label for="datos" class="col-sm-4 col-form-label">DATOS DEL PACIENTE</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox"  id="antecedente" name="antecedente">
            <label class="form-check-label" for="antecedente">
                ANTECEDENTES
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox"  id="familiar" name="familiar" >
            <label class="form-check-label" for="familiar">
                FAMILIARES
            </label>
        </div>

        <div class="form-check">
            <input class="form-check-input" type="checkbox"  id="fisico" name="fisico">
            <label class="form-check-label" for="fisico">
                EXAMEN FISICO
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox"  id="bucal" name="bucal">
            <label class="form-check-label" for="bucal">
                EXAMEN BUCAL
            </label>
        </div>

    <br>

        <div class="form-group row">
            <div class="col-sm-10">

            </div>
        </div>
        <button class='btn btn-info' target="_blank" type="submit">Imprimir</button>
        </form>


    </div>
</div>
