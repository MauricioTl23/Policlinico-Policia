<div class="card record-card">
    <div class="card-body">
        <div class="record-intro"><h2 class="record-heading">Imprimir historial</h2><p class="record-hint">Elige las secciones del historial que quieres incluir en el documento.</p></div>
        <form action="<?=base_url()?>Impresion/prueba" method="post">
<?=poli_csrf_field()?>
        <div class="form-group row">
            <label for="datos" class="col-sm-4 col-form-label">DATOS DEL PACIENTE</label>
        </div>
        <p class="record-hint">Los datos personales y del responsable siempre se incluyen. Marca lo demás que necesites:</p>
        <div class="print-options">
<?php foreach(array('antecedente'=>array('Antecedentes','Personales y familiares'),'familiar'=>array('Grupo familiar','Familiares registrados'),'fisico'=>array('Examen físico','Hallazgos por región'),'bucal'=>array('Examen bucal','Boca, prótesis y signos dentales'),'odontograma'=>array('Odontograma','Estado de cada pieza dental')) as $id=>$o): ?>
            <label class="alta-choice" for="<?=$id?>"><input type="checkbox" id="<?=$id?>" name="<?=$id?>"><span><strong><?=$o[0]?></strong><small><?=$o[1]?></small></span></label>
<?php endforeach; ?>
        </div>
        <div class="directory-actions" style="margin-top:20px"><button class="btn btn-primary" type="submit"><i class="fas fa-file-pdf" aria-hidden="true"></i> Descargar historial en PDF</button></div>
        </form>


    </div>
</div>
