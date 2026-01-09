<?php
session_start();
if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
    header("Location: login.php");
    exit;
}
require 'db.php';

// Contadores
$stmt = $pdo->query("SELECT 
    COUNT(*) as total,
    SUM(estado='Pendiente') as pendientes,
    SUM(estado='En reparación') as en_reparacion,
    SUM(estado='Listo para entregar') as listos,
    SUM(estado='Entregado') as entregados
    FROM reparaciones");
$contadores = $stmt->fetch();

// Filtro por estado
$estado_filtro = $_GET['estado'] ?? '';
$where = $estado_filtro ? "WHERE estado = ?" : "";
$params = $estado_filtro ? [$estado_filtro] : [];

$sql = "SELECT * FROM reparaciones $where ORDER BY fecha_actualizacion DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reparaciones = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reparaciones Electrónica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">

</head>

<body class="bg-light">
    <?php include 'navbar.php'; ?>
    <div class="container py-4">
        <h1 class="mb-4">Sistema de Reparaciones</h1>

        <!-- Contadores -->
        <div class="row mb-4">
            <div class="col-md-2">
                <div class="card text-center bg-primary text-white">
                    <div class="card-body">
                        <h5><?= $contadores['total'] ?></h5>Total
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card text-center bg-warning text-white">
                    <div class="card-body">
                        <h5><?= $contadores['pendientes'] ?></h5>Pendientes
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card text-center bg-info text-white">
                    <div class="card-body">
                        <h5><?= $contadores['en_reparacion'] ?></h5>En Reparación
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card text-center bg-success text-white">
                    <div class="card-body">
                        <h5><?= $contadores['listos'] ?></h5>Listos
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card text-center bg-secondary text-white">
                    <div class="card-body">
                        <h5><?= $contadores['entregados'] ?></h5>Entregados
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <div>
                    <a href="nuevo.php" class="btn btn-success">+ Nueva Reparación</a>
                </div>
                <form class="d-flex" action="buscar.php">
                    <input class="form-control me-2" type="search" name="q" placeholder="Buscar cliente o modelo..." required>
                    <button class="btn btn-outline-primary" type="submit">Buscar</button>
                </form>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label>Filtrar por estado:</label>
                    <a href="index.php" class="btn btn-sm <?= !$estado_filtro ? 'btn-primary' : 'btn-outline-secondary' ?>">Todos</a>
                    <a href="index.php?estado=Pendiente" class="btn btn-sm <?= $estado_filtro == 'Pendiente' ? 'btn-warning' : 'btn-outline-warning' ?>">Pendiente</a>
                    <a href="index.php?estado=En reparación" class="btn btn-sm <?= $estado_filtro == 'En reparación' ? 'btn-info' : 'btn-outline-info' ?>">En Reparación</a>
                    <a href="index.php?estado=Listo para entregar" class="btn btn-sm <?= $estado_filtro == 'Listo para entregar' ? 'btn-success' : 'btn-outline-success' ?>">Listo</a>
                    <a href="index.php?estado=Entregado" class="btn btn-sm <?= $estado_filtro == 'Entregado' ? 'btn-secondary' : 'btn-outline-secondary' ?>">Entregado</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Teléfono</th>
                                <th>Dispositivo</th>
                                <th>Problema</th>
                                <th>Costo</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reparaciones as $r): ?>
                                <tr>
                                    <td><?= $r['id'] ?></td>
                                    <td><?= htmlspecialchars($r['nombre_cliente']) ?></td>
                                    <td><?= htmlspecialchars($r['telefono']) ?></td>
                                    <td><?= htmlspecialchars($r['tipo'] . ' ' . $r['marca_modelo']) ?></td>
                                    <td><?= htmlspecialchars($r['problema']) ?></td>
                                    <td><?= $r['costo'] ? '$' . number_format($r['costo'], 0, ',', '.') : '-' ?></td>
                                    <td>
                                        <span class="badge bg-<?=
                                                                $r['estado'] == 'Pendiente' ? 'warning' : ($r['estado'] == 'En reparación' ? 'info' : ($r['estado'] == 'Listo para entregar' ? 'success' : 'secondary'))
                                                                ?>"><?= $r['estado'] ?></span>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($r['fecha_ingreso'])) ?></td>
                                    <td>
                                        <a href="cambiar_estado.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-outline-primary">Cambiar Estado</a>
                                        <a href="editar.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-outline-secondary">Editar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous"></script>

</body>

</html>