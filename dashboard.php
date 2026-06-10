<?php

session_start();
include("conexion.php");

if(!isset($_SESSION['usuario'])){
    header("Location:index.php");
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>

<style>

body{
    margin:0;
    padding:20px;
    font-family:Arial;
    background:linear-gradient(135deg,#0f4c75,#00b894);
}

.container{
    width:95%;
    margin:auto;
    background:white;
    padding:25px;
    border-radius:25px;
}

.logout{
    float:right;
    background:red;
    color:white;
    padding:12px;
    border-radius:10px;
    text-decoration:none;
}

input{
    width:100%;
    padding:12px;
    margin-top:10px;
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
    font-size:18px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:30px;
}

table th{
    background:#0f4c75;
    color:white;
    padding:15px;
}

table td{
    padding:12px;
    border-bottom:1px solid #ccc;
    text-align:center;
}

.editar{
    background:#0984e3;
    color:white;
    padding:8px 12px;
    border-radius:8px;
    text-decoration:none;
}

.eliminar{
    background:#d63031;
    color:white;
    padding:8px 12px;
    border-radius:8px;
    text-decoration:none;
}

</style>

</head>
<body>

<div class="container">

<a href="logout.php" class="logout">Cerrar Sesión</a>

<h1>Bienvenido <?php echo $_SESSION['usuario']; ?></h1>

<form action="guardar.php" method="POST">

<input type="number" step="0.1" name="distancia" placeholder="Distancia" required>

<input type="date" name="fecha" required>

<input type="text" name="puerta" placeholder="Puerta" required>

<input type="time" name="hora" required>

<input type="number" name="entradas" placeholder="Entradas" required>

<input type="number" name="salidas" placeholder="Salidas" required>

<button type="submit">Guardar Lectura</button>

</form>

<table>

<tr>
<th>ID</th>
<th>Distancia</th>
<th>Fecha</th>
<th>Puerta</th>
<th>Hora</th>
<th>Entradas</th>
<th>Salidas</th>
<th>Acciones</th>
</tr>

<?php

$query = "SELECT * FROM lecturas ORDER BY id DESC";
$resultado = mysqli_query($conexion, $query);

while($fila = mysqli_fetch_assoc($resultado)){

?>

<tr>

<td><?php echo $fila['id']; ?></td>
<td><?php echo $fila['distancia']; ?></td>
<td><?php echo $fila['fecha']; ?></td>
<td><?php echo $fila['puerta']; ?></td>
<td><?php echo $fila['hora']; ?></td>
<td><?php echo $fila['entradas']; ?></td>
<td><?php echo $fila['salidas']; ?></td>

<td>

<a class="editar" href="editar.php?id=<?php echo $fila['id']; ?>">Editar</a>

<a class="eliminar" href="eliminar.php?id=<?php echo $fila['id']; ?>">Eliminar</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>