<?php
session_start();

if(isset($_SESSION['usuario'])){
    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sensor DB</title>

<style>

body{
    margin:0;
    padding:0;
    font-family:Arial;
    background:linear-gradient(135deg,#0f4c75,#00b894);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.login-box{
    width:400px;
    background:white;
    padding:40px;
    border-radius:25px;
    text-align:center;
    box-shadow:0px 0px 25px rgba(0,0,0,0.3);
}

h1{
    color:#0f4c75;
    margin-bottom:30px;
}

input{
    width:100%;
    padding:15px;
    margin-top:15px;
    border:none;
    border-radius:12px;
    background:#dfe6e9;
    font-size:16px;
}

button{
    width:100%;
    padding:15px;
    margin-top:25px;
    border:none;
    border-radius:12px;
    background:#00b894;
    color:white;
    font-size:18px;
    cursor:pointer;
}

</style>

</head>
<body>

<div class="login-box">

<h1>Sensor DB</h1>

<form action="login.php" method="POST">

<input type="text" name="usuario" placeholder="Usuario" required>

<input type="password" name="password" placeholder="Contraseña" required>

<button type="submit">Iniciar Sesión</button>

</form>

</div>

</body>
</html>