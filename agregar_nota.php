<?php include("conexion.php"); $id=$_GET['id']; ?>

<form action="guardar_nota.php" method="POST">
<input type="hidden" name="id" value="<?php echo $id; ?>">

Nota: <input type="number" name="Nota"><br>
Fecha: <input type="date" name="Fechaingreso"><br>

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