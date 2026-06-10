<?php

include("conexion.php");

$id = $_GET['id'];

$query = "SELECT * FROM lecturas WHERE id='$id'";
$resultado = mysqli_query($conexion, $query);

$fila = mysqli_fetch_assoc($resultado);

if(isset($_POST['actualizar'])){

$distancia = $_POST['distancia'];
$fecha = $_POST['fecha'];
$puerta = $_POST['puerta'];
$hora = $_POST['hora'];
$entradas = $_POST['entradas'];
$salidas = $_POST['salidas'];

$update = "UPDATE lecturas SET
distancia='$distancia',
fecha='$fecha',
puerta='$puerta',
hora='$hora',
entradas='$entradas',
salidas='$salidas'
WHERE id='$id'";

mysqli_query($conexion, $update);

header("Location:dashboard.php");

}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar</title>

<style>

body{
    margin:0;
    padding:0;
    font-family:Arial;
    background:linear-gradient(135deg,#0f4c75,#00b894);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    width:500px;
    background:white;
    padding:40px;
    border-radius:20px;
}

input{
    width:100%;
    padding:12px;
    margin-top:12px;
    border:none;
    border-radius:10px;
    background:#dfe6e9;
}

button{
    width:100%;
    padding:15px;
    margin-top:20px;
    border:none;
    border-radius:10px;
    background:#00b894;
    color:white;
}

</style>

</head>
<body>

<div class="box">

<h1>Editar Lectura</h1>

<form method="POST">

<input type="number" step="0.1" name="distancia" value="<?php echo $fila['distancia']; ?>" required>

<input type="date" name="fecha" value="<?php echo $fila['fecha']; ?>" required>

<input type="text" name="puerta" value="<?php echo $fila['puerta']; ?>" required>

<input type="time" name="hora" value="<?php echo $fila['hora']; ?>" required>

<input type="number" name="entradas" value="<?php echo $fila['entradas']; ?>" required>

<input type="number" name="salidas" value="<?php echo $fila['salidas']; ?>" required>

<button name="actualizar">Actualizar</button>

</form>

</div>

</body>
</html>