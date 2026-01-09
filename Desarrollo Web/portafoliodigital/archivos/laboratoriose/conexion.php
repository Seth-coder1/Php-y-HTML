<?php
$host = "localhost";
$user = "root";       // Usuario 
$pass = "";           // Contraseña 
$db   = "lab de se"; // Nombre de tu base de datos

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");

// Verifica la conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
