<?php
include("conexion.php");

$conn->query("UPDATE t_alumnos SET 
Nombre1='{$_POST['Nombre1']}',
Apellido1='{$_POST['Apellido1']}'
WHERE id_alumnos={$_POST['id']}");

header("Location: lista_alumnos.php");
?>