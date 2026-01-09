<?php
session_start();
if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
    header("Location: login.php");
    exit;
}
require 'db.php';
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT estado FROM reparaciones WHERE id = ?");
$stmt->execute([$id]);
$actual = $stmt->fetchColumn();

$estados = ['Pendiente', 'En reparación', 'Listo para entregar', 'Entregado'];
$indice = array_search($actual, $estados);
$nuevo = $estados[($indice + 1) % 4];

$pdo->prepare("UPDATE reparaciones SET estado = ? WHERE id = ?")->execute([$nuevo, $id]);
header("Location: index.php");