<?php
include("conexion.php");

$conn->query("UPDATE t_notas SET 
Nota='{$_POST['Nota']}',
Fechaingreso='{$_POST['Fechaingreso']}'
WHERE idt_notas={$_POST['id']}");

header("Location: lista_alumnos.php");
?>