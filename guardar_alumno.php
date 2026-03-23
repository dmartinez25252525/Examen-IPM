<?php
include("conexion.php");

$conn->query("INSERT INTO t_alumnos 
(Nombre1,Nombre2,Apellido1,Apellido2,FechaNacimiento)
VALUES 
('{$_POST['Nombre1']}','{$_POST['Nombre2']}','{$_POST['Apellido1']}','{$_POST['Apellido2']}','{$_POST['FechaNacimiento']}')");

$id_alumno = $conn->insert_id;

$conn->query("INSERT INTO t_notas 
(t_alumnos_id_alumnos,t_cursos_id_cursos,Nota,Fechaingreso)
VALUES 
('$id_alumno','{$_POST['curso']}','{$_POST['Nota']}','{$_POST['Fechaingreso']}')");

header("Location: lista_alumnos.php");
?>