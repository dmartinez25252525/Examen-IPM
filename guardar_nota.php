<?php
include("conexion.php");

$conn->query("INSERT INTO t_notas 
(t_alumnos_id_alumnos,t_cursos_id_cursos,Nota,Fechaingreso)
VALUES 
('{$_POST['id']}','{$_POST['curso']}','{$_POST['Nota']}','{$_POST['Fechaingreso']}')");

header("Location: lista_alumnos.php");
?>