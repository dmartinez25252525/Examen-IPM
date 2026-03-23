<?php include("conexion.php"); ?>

<form action="guardar_alumno.php" method="POST">
    Nombre1: <input type="text" name="Nombre1"><br>
    Nombre2: <input type="text" name="Nombre2"><br>
    Apellido1: <input type="text" name="Apellido1"><br>
    Apellido2: <input type="text" name="Apellido2"><br>
    FechaNacimiento: <input type="date" name="FechaNacimiento"><br>

    Nota: <input type="number" name="Nota"><br>
    Fecha Nota: <input type="date" name="Fechaingreso"><br>

    Curso:
    <select name="curso">
        <?php
        $cursos = $conn->query("SELECT * FROM t_cursos");
        while($c = $cursos->fetch_assoc()){
            echo "<option value='{$c['id_cursos']}'>{$c['NombreC']}</option>";
        }
        ?>
    </select><br>

    <input type="submit" value="Guardar">
</form>