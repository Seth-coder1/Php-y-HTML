<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Inventario</title>
</head>
<body>
    <h2>Bienvenido, <?php echo $_SESSION['usuario']; ?> </h2>
    <p>Rol: <?php echo $_SESSION['rol']; ?></p>
    <a href="productos.php"> Gestión de productos</a> | 
    <a href="movimientos.php"> Movimientos</a> | 
    <a href="logout.php"> Cerrar sesión</a>
</body>
</html>
