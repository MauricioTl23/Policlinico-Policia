<hr>
<div class="card">
    <div class="card-header bg-success">
        Informe de Atencion en Pediatria
    </div>
    <div class="card-body">
        <h3 style='text-align:center;'><p>Pacientes Atendidos en Pediatria</p></h3>
        <br>
        <form action="<?php echo base_url();?>Informe/informe_ped" method="post">
<?=poli_csrf_field()?>
            <input type="date" id='fec' name='fec' aria-label='Fecha del informe' max='<?=date('Y-m-d')?>' value='<?php echo html_escape($fec);?>'>
            <button type="submit" class='btn btn-info'>Consultar informe</button>
        </form>
        <form action="<?php echo base_url();?>Informe/imp_inf_ped" method="post">
<?=poli_csrf_field()?>
            <input type="date" id='fec1' name='fec1' aria-label='Fecha del informe' aria-hidden='true' max='<?=date('Y-m-d')?>' value='<?php echo html_escape($fec);?>' hidden>

            <button type="submit" class='btn btn-info'>Imprimir informe</button>
        </form>
        <hr>
        <table class="table" style="width:100%">
        <thead>
            <tr>
                <th>Nº </th>
                <th>GRADO</th>
                <th>TIPO PACIENTE</th>
                <th>CI</th>
                <th>PATERNO</th>
                <th>MATERNO</th>
                <th>NOMBRES</th>
                <th>EDAD</th>
                <th>LUGAR TRAB</th>
                <th>SEXO</th>
                <th>DIAGNOSTICO CIE-10 </th>
                <th>TRATAMIENTO</th>
                <th>MEDICO</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i=1;
            $contmas=0;
            $contotro=0;
            $contfem=0;
            $conta=0;
            $contb=0;
            $contp=0;
            foreach ($inf as $row) {
                echo '<tr>';
                echo '<td>'.html_escape($i++).'</td>';
                echo '<td>'.html_escape($row['grado']).'</td>';
                if($row['tipo']=='ASEGURADO')
                    {echo '<td>A</td>'; $conta++;}
                elseif($row['tipo']=='BENEFICIARIO')
                {echo '<td>B</td>'; $contb++;}
                else
                {echo '<td>P</td>'; $contp++;}

                echo '<td>'.html_escape($row['ci']).'</td>';
                echo '<td>'.html_escape($row['apellido_paterno']).'</td>';
                echo '<td>'.html_escape($row['apellido_materno']).'</td>';
                echo '<td>'.html_escape($row['nombre']).'</td>';
                if($row['edad']==0)
                    $edd=$row['semanas'].' sem';
                else $edd=$row['edad'].' años';
                echo '<td>'.html_escape($edd).'</td>';
                echo '<td>'.html_escape($row['unidad']).'</td>';
                if ($row['genero'] =='MASCULINO')
                {echo '<td>M</td>'; $contmas++;}
                elseif($row['genero'] =='FEMENINO')
                {echo '<td>F</td>'; $contfem++;}
                else
                {echo '<td>O</td>'; $contotro++;}
                echo '<td>'.html_escape($row['codigo']).'</td>';

                echo '<td>'.html_escape($row['resumen']).'</td>';
                echo '<td>'.html_escape($row['medico']).'</td>';
                echo '</tr>';
            }
            ?>
        </tbody>
        </table>

        <hr>
        <div>
        <div class='row'><label for=""><p>Total Masculino    =<?php echo html_escape($contmas);?></p></label></div>
        <div class='row'><label for=""><p>Total Femenino     =<?php echo html_escape($contfem);?></p></label></div>
        <div class='row'><label for=""><p>Total Otro         =<?php echo html_escape($contotro);?></p></label></div>
        <div class='row'><label for=""><p>Total Asegurado    =<?php echo html_escape($conta);?></p></label></div>
        <div class='row'><label for=""><p>Total Beneficiario =<?php echo html_escape($contb);?></p></label></div>
        <div class='row'><label for=""><p>Total Particular   =<?php echo html_escape($contp);?></p></label></div>
        </div>
    </div>

</div>

