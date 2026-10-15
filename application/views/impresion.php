<hr>
<div class="card">
    <div class="card-header bg-success">
        IMPRESION DEL HISTORIAL CLINICO
    </div>
    <div class="card-body">
        <h3 style='text-align:center;'><p>Impresion</p></h3>
        <form action="<?=base_url()?>Impresion/prueba" method="post">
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