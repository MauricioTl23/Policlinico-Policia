<hr>
<div class="card">
    <div class="card-header bg-success">
        Informe de Atencion en Medicina General Esbapol
    </div>
    <div class="card-body">
        <h3 style='text-align:center;'><p>Pacientes Esbapol Atendidos en Medicina General</p></h3>
        <br>
        <form action="<?php echo base_url();?>Informe/imp_med_est" method="post">
<?=poli_csrf_field()?>
            <input type="date" id='fec' name='fec' aria-label='Fecha del informe' max='<?=date('Y-m-d')?>' value='<?php echo date('Y-m-d');?>'>
            <select name="esbapol" id="esbapol">
                <option value="">Seleccione</option>
                <option value="ESBAPOL HUANUNI">ESBAPOL HUANUNI</option>
                <option value="ESBAPOL CARACOLLO">ESBAPOL CARACOLLO</option>
            </select>
            <button type='submit' class='btn btn-info'>Imprimir informe</button>
            </form>
            <button class='btn btn-info' id='generar'>Consultar informe</button>
        <hr>
        <table class="table" style="width:100%">
        <thead>
            <tr>
                <th>Nº </th>
                <th>FECHA</th>
                <th>PATERNO</th>
                <th>MATERNO</th>
                <th>NOMBRES</th>
                <th>EDAD</th>
                <th>SEXO</th>
                <th>N/R</th>
                <th>DIAGNOSTICO</th>
                <th>CIE-10 </th>
                <th>TRATAMIENTO</th>
                <th>MEDICO</th>
            </tr>
        </thead>
        <tbody id='cuerpo'>

        </tbody>
        </table>

        <hr>

    </div>

</div>

