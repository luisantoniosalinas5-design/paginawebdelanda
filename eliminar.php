<?php

include("conexion.php");

$id = $_GET['id'];

$query = "DELETE FROM lecturas WHERE id='$id'";

mysqli_query($conexion, $query);

header("Location:dashboard.php");

?>