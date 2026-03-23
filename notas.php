<?php
include("conexion.php");
$id = $_GET['id'];

$resultado = $conn->query("
SELECT 
t_notas.idt_notas,
t_notas.Nota,
t_notas.Fechaingreso,
t_cursos.NombreC,
t_alumnos.Nombre1,
t_alumnos.Apellido1
FROM t_notas
INNER JOIN t_cursos 
ON t_notas.t_cursos_id_cursos = t_cursos.id_cursos
INNER JOIN t_alumnos
ON t_notas.t_alumnos_id_alumnos = t_alumnos.id_alumnos
WHERE t_notas.t_alumnos_id_alumnos = $id
");

$alumno = $conn->query("SELECT * FROM t_alumnos WHERE id_alumnos=$id")->fetch_assoc();
?>

<h3>Notas de: <?php echo $alumno['Nombre1']." ".$alumno['Apellido1']; ?></h3>

<table border="1">
<tr>
    <th>ID Nota</th>
    <th>Alumno</th>
    <th>Curso</th>
    <th>Nota</th>
    <th>Fecha ingreso</th>
    <th>Acciones</th>
</tr>

<?php
while($fila = $resultado->fetch_assoc()){
    echo "<tr>
        <td>{$fila['idt_notas']}</td>
        <td>{$fila['Nombre1']} {$fila['Apellido1']}</td>
        <td>{$fila['NombreC']}</td>
        <td>{$fila['Nota']}</td>
        <td>{$fila['Fechaingreso']}</td>
        <td>
            <a href='editar_nota.php?id={$fila['idt_notas']}'>Editar</a>
            <a href='eliminar_nota.php?id={$fila['idt_notas']}'>Eliminar</a>
        </td>
    </tr>";
}
?>
</table>

<a href="agregar_nota.php?id=<?php echo $id; ?>">Agregar nota</a>