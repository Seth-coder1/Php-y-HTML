<?php
session_start();
if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
    header("Location: login.php");
    exit;
}
require 'db.php';

$q = trim($_GET['q'] ?? '');
$estado_filtro = $_GET['estado'] ?? '';

// Si no hay término de búsqueda, redirigir al index
if ($q === '') {
    header("Location: index.php");
    exit;
}

// Construcción segura de la consulta
$where = [];
$params = [];

// Búsqueda por cliente o modelo
$where[] = "(nombre_cliente LIKE ? OR marca_modelo LIKE ?)";
$params[] = "%$q%";
$params[] = "%$q%";

// Filtro opcional por estado
if ($estado_filtro !== '' && in_array($estado_filtro, ['Pendiente', 'En reparación', 'Listo para entregar', 'Entregado'])) {
    $where[] = "estado = ?";
    $params[] = $estado_filtro;
}

$where_sql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$sql = "SELECT * FROM reparaciones $where_sql ORDER BY fecha_actualizacion DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$resultados = $stmt->fetchAll();

// Contadores solo de los resultados encontrados
$total_encontrados = count($resultados);
$pendientes = array_filter($resultados, fn($r) => $r['estado'] == 'Pendiente');
$en_reparacion = array_filter($resultados, fn($r) => $r['estado'] == 'En reparación');
$listos = array_filter($resultados, fn($r) => $r['estado'] == 'Listo para entregar');
$entregados = array_filter($resultados, fn($r) => $r['estado'] == 'Entregado');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resultados de búsqueda: "<?= htmlspecialchars($q) ?>"</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">

    <style>
        .highlight {
            background-color: #fff3cd;
            font-weight: 500;
        }
    </style>
</head>

<body class="bg-light">
    <?php include 'navbar.php'; ?>
    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">
                Resultados para: <strong class="text-primary">"<?= htmlspecialchars($q) ?>"</strong>
            </h2>
            <a href="index.php" class="btn btn-outline-secondary">
                ← Volver al listado completo
            </a>
        </div>

        <!-- Contadores de resultados -->
        <?php if ($total_encontrados > 0): ?>
            <div class="row mb-4 g-3">
                <div class="col-auto">
                    <div class="card bg-primary text-white">
                        <div class="card-body py-2 px-3"><strong><?= $total_encontrados ?></strong> encontrados</div>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="card bg-warning text-white">
                        <div class="card-body py-2 px-3"><strong><?= count($pendientes) ?></strong> Pendientes</div>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="card bg-info text-white">
                        <div class="card-body py-2 px-3"><strong><?= count($en_reparacion) ?></strong> En Reparación</div>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="card bg-success text-white">
                        <div class="card-body py-2 px-3"><strong><?= count($listos) ?></strong> Listos</div>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="card bg-secondary text-white">
                        <div class="card-body py-2 px-3"><strong><?= count($entregados) ?></strong> Entregados</div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Filtro por estado en resultados -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <span class="me-2 fw-bold">Filtrar por estado:</span>
                    <a href="buscar.php?q=<?= urlencode($q) ?>"
                        class="btn btn-sm <?= $estado_filtro === '' ? 'btn-primary' : 'btn-outline-secondary' ?>">Todos</a>
                    <a href="buscar.php?q=<?= urlencode($q) ?>&estado=Pendiente"
                        class="btn btn-sm <?= $estado_filtro === 'Pendiente' ? 'btn-warning text-white' : 'btn-outline-warning' ?>">Pendiente</a>
                    <a href="buscar.php?q=<?= urlencode($q) ?>&estado=En reparación"
                        class="btn btn-sm <?= $estado_filtro === 'En reparación' ? 'btn-info text-white' : 'btn-outline-info' ?>">En Reparación</a>
                    <a href="buscar.php?q=<?= urlencode($q) ?>&estado=Listo para entregar"
                        class="btn btn-sm <?= $estado_filtro === 'Listo para entregar' ? 'btn-success text-white' : 'btn-outline-success' ?>">Listo</a>
                    <a href="buscar.php?q=<?= urlencode($q) ?>&estado=Entregado"
                        class="btn btn-sm <?= $estado_filtro === 'Entregado' ? 'btn-secondary text-white' : 'btn-outline-secondary' ?>">Entregado</a>
                </div>
            </div>
        </div>

        <?php if ($total_encontrados === 0): ?>
            <div class="alert alert-info text-center py-5">
                <h4>No se encontraron reparaciones</h4>
                <p>No hay resultados para "<strong><?= htmlspecialchars($q) ?></strong>".</p>
                <a href="index.php" class="btn btn-primary">Volver al listado</a>
            </div>
        <?php else: ?>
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
                            <th>Fecha Ingreso</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resultados as $r): ?>
                            <tr>
                                <td><strong>#<?= $r['id'] ?></strong></td>
                                <td>
                                    <?php
                                    // Resaltar coincidencia en nombre
                                    echo preg_replace(
                                        '/(' . preg_quote($q, '/') . ')/i',
                                        '<span class="highlight">$1</span>',
                                        htmlspecialchars($r['nombre_cliente'])
                                    );
                                    ?>
                                </td>
                                <td><?= htmlspecialchars($r['telefono']) ?></td>
                                <td>
                                    <?php
                                    // Resaltar coincidencia en marca/modelo
                                    echo htmlspecialchars($r['tipo']) . ' ' .
                                        preg_replace(
                                            '/(' . preg_quote($q, '/') . ')/i',
                                            '<span class="highlight">$1</span>',
                                            htmlspecialchars($r['marca_modelo'])
                                        );
                                    ?>
                                </td>
                                <td><?= htmlspecialchars($r['problema']) ?></td>
                                <td><?= $r['costo'] ? '$' . number_format($r['costo'], 0, ',', '.') : '<em class="text-muted">Sin definir</em>' ?></td>
                                <td>
                                    <span class="badge bg-<?=
                                                            $r['estado'] == 'Pendiente' ? 'warning' : ($r['estado'] == 'En reparación' ? 'info' : ($r['estado'] == 'Listo para entregar' ? 'success' : 'secondary'))
                                                            ?>"><?= $r['estado'] ?></span>
                                </td>
                                <td><?= date('d/m/Y', strtotime($r['fecha_ingreso'])) ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="cambiar_estado.php?id=<?= $r['id'] ?>"
                                            class="btn btn-sm btn-outline-primary" title="Cambiar estado">
                                            Cambiar estado
                                        </a>
                                        <a href="editar.php?id=<?= $r['id'] ?>"
                                            class="btn btn-sm btn-outline-secondary" title="Editar">
                                            Editar
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous"></script>
</body>

</html>