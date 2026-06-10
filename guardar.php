<?php

include("conexion.php");

$distancia = $_POST['distancia'];
$fecha = $_POST['fecha'];
$puerta = $_POST['puerta'];
$hora = $_POST['hora'];
$entradas = $_POST['entradas'];
$salidas = $_POST['salidas'];

$query = "INSERT INTO lecturas(distancia,fecha,puerta,hora,entradas,salidas)
VALUES('$distancia','$fecha','$puerta','$hora','$entradas','$salidas')";

mysqli_query($conexion, $query);

header("Location:dashboard.php");

?>