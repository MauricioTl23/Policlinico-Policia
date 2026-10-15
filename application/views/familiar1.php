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
                echo '<td>'.$row['nombre'].'</td>';
                echo '<td>'.$row['apellido_paterno'].'</td>';
                echo '<td>'.$row['apellido_materno'].'</td>';
                echo '<td>'.$row['parentesco'].'</td>';
                echo '<td>'.$row['fecha_nacimiento'].'</td>';
                echo '<td>'.$row['ocupacion'].'</td>';
                echo '<td>'.$row['telefono'].'</td>';
                echo '<td>'.$row['direccion'].'</td>';
                echo '</tr>';
            }
            ?>
        </tbody>
        </table>
    </div>
</div>