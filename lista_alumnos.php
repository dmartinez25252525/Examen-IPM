<?php include("conexion.php"); ?>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nombre1</th>
    <th>Nombre2</th>
    <th>Apellido1</th>
    <th>Apellido2</th>
    <th>Fecha Nacimiento</th>
    <th>Acciones</th>
</tr>

<?php
$resultado = $conn->query("SELECT * FROM t_alumnos");

while($fila = $resultado->fetch_assoc()){
    echo "<tr>
        <td>{$fila['id_alumnos']}</td>
        <td>{$fila['Nombre1']}</td>
        <td>{$fila['Nombre2']}</td>
        <td>{$fila['Apellido1']}</td>
        <td>{$fila['Apellido2']}</td>
        <td>{$fila['FechaNacimiento']}</td>
        <td>
            <a href='editar.php?id={$fila['id_alumnos']}'>Editar</a>
            <a href='eliminar.php?id={$fila['id_alumnos']}'>Eliminar</a>
            <a href='notas.php?id={$fila['id_alumnos']}'>Ir a notas</a>
        </td>
    </tr>";
}
?>
</table>

<a href="formulario_alumnos.php">Agregar alumno</a>