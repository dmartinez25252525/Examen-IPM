<?php
include("conexion.php");
$id = $_GET['id'];

$nota = $conn->query("SELECT * FROM t_notas WHERE idt_notas=$id")->fetch_assoc();
?>

<form action="actualizar_nota.php" method="POST">
<input type="hidden" name="id" value="<?php echo $id; ?>">

Nota: <input type="number" name="Nota" value="<?php echo $nota['Nota']; ?>"><br>
Fecha: <input type="date" name="Fechaingreso" value="<?php echo $nota['Fechaingreso']; ?>"><br>

<input type="submit" value="Actualizar">
</form>