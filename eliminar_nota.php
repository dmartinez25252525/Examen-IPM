<?php
include("conexion.php");

$conn->query("DELETE FROM t_notas WHERE idt_notas={$_GET['id']}");

header("Location: lista_alumnos.php");
?>