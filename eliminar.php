<?php
include("conexion.php");

$conn->query("DELETE FROM t_alumnos WHERE id_alumnos={$_GET['id']}");

header("Location: lista_alumnos.php");
?>