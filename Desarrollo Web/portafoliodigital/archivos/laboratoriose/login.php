<?php
session_start();
if (isset($_SESSION['usuario'])) {
    header("Location: dashboard.php"); 
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Inventario</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<div class="text-center mt-3">
    <p class="text-muted">¿No tienes cuenta?</p>
    <a href="registro.php" class="btn btn-outline-primary">Crear nueva cuenta</a>
</div>
</body>
</html>
