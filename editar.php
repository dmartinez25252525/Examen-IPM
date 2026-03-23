<?php
include("conexion.php");
$id = $_GET['id'];

$alumno = $conn->query("SELECT * FROM t_alumnos WHERE id_alumnos=$id")->fetch_assoc();
?>

<form action="actualizar.php" method="POST">
<input type="hidden" name="id" value="<?php echo $id; ?>">

Nombre1: <input type="text" name="Nombre1" value="<?php echo $alumno['Nombre1']; ?>"><br>
Apellido1: <input type="text" name="Apellido1" value="<?php echo $alumno['Apellido1']; ?>"><br>

<input type="submit" value="Actualizar">
</form>