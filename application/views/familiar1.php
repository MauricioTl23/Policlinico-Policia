<hr>
<div class="card">
    <div class="card-header bg-success">
        Datos de Familiares
    </div>
    <div class="card-body">
        <h3 style='text-align:center;'><p>Lista de Familiares</p></h3>

        <hr>
        <table id="example" class="display" style="width:100%">
        <thead>
            <tr>
                <th>Nombre </th>
                <th>Paterno</th>
                <th>Materno</th>
                <th>Parentesco</th>
                <th>Fecha Nac</th>
                <th>Ocupacion</th>
                <th>Telefono</th>
                <th>Direccion</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($fam as $row) {
                echo '<tr>';
                echo '<td>'.html_escape($row['nombre']).'</td>';
                echo '<td>'.html_escape($row['apellido_paterno']).'</td>';
                echo '<td>'.html_escape($row['apellido_materno']).'</td>';
                echo '<td>'.html_escape($row['parentesco']).'</td>';
                echo '<td>'.html_escape($row['fecha_nacimiento']).'</td>';
                echo '<td>'.html_escape($row['ocupacion']).'</td>';
                echo '<td>'.html_escape($row['telefono']).'</td>';
                echo '<td>'.html_escape($row['direccion']).'</td>';
                echo '</tr>';
            }
            ?>
        </tbody>
        </table>
    </div>
</div>
