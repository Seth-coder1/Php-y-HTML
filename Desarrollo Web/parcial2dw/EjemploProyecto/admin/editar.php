<?php
session_start();
if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
    header("Location: login.php");
    exit;
}
require 'db.php';

$id = $_GET['id'] ?? 0;
if (!is_numeric($id) || $id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM reparaciones WHERE id = ?");
$stmt->execute([$id]);
$reparacion = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reparacion) {
    header("Location: index.php?error=notfound");
    exit;
}

if ($_POST) {
    $nombre_cliente = trim($_POST['nombre_cliente']);
    $telefono       = trim($_POST['telefono']);
    $tipo           = $_POST['tipo'];
    $marca_modelo   = trim($_POST['marca_modelo']);
    $problema       = trim($_POST['problema']);
    $costo          = $_POST['costo'] !== '' ? (float)$_POST['costo'] : null;
    $fecha_ingreso  = $_POST['fecha_ingreso'];

    $sql = "UPDATE reparaciones SET 
            nombre_cliente = ?, 
            telefono = ?, 
            tipo = ?, 
            marca_modelo = ?, 

            problema = ?, 
            costo = ?, 
            fecha_ingreso = ? 
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre_cliente, $telefono, $tipo, $marca_modelo, $problema, $costo, $fecha_ingreso, $id]);

    header("Location: index.php?editado=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Reparación #<?= $reparacion['id'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">

    <style>
        body {
            background-color: #f8f9fa;
        }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            Editar Reparación ID #<?= $reparacion['id'] ?>
                            <span class="badge bg-light text-dark float-end">
                                <?= htmlspecialchars($reparacion['estado']) ?>
                            </span>
                        </h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="formEditar">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Nombre del Cliente *</label>
                                    <input type="text" name="nombre_cliente" class="form-control"
                                        value="<?= htmlspecialchars($reparacion['nombre_cliente']) ?>"
                                        required minlength="3" maxlength="100">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Teléfono *</label>
                                    <input type="text" name="telefono" class="form-control"
                                        value="<?= htmlspecialchars($reparacion['telefono']) ?>"
                                        required pattern="[0-9+\-\s\(\)]{8,20}">
                                </div>
                            </div>

                            <div class="row g-3 mt-2">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Tipo de dispositivo *</label>
                                    <select name="tipo" class="form-select" required>
                                        <option value="">Seleccionar tipo...</option>
                                        <option <?= $reparacion['tipo'] == 'Celular' ? 'selected' : '' ?>>Celular</option>
                                        <option <?= $reparacion['tipo'] == 'Notebook' ? 'selected' : '' ?>>Notebook</option>
                                        <option <?= $reparacion['tipo'] == 'Tablet' ? 'selected' : '' ?>>Tablet</option>
                                        <option <?= $reparacion['tipo'] == 'PC de escritorio' ? 'selected' : '' ?>>PC de escritorio</option>
                                        <option <?= $reparacion['tipo'] == 'Otros' ? 'selected' : '' ?>>Otros</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Marca / Modelo *</label>
                                    <input type="text" name="marca_modelo" class="form-control"
                                        value="<?= htmlspecialchars($reparacion['marca_modelo']) ?>"
                                        required maxlength="100">
                                </div>
                            </div>

                            <div class="mt-3">
                                <label class="form-label fw-bold">Problema reportado *</label>
                                <textarea name="problema" class="form-control" rows="4" required
                                    maxlength="1000"><?= htmlspecialchars($reparacion['problema']) ?></textarea>
                            </div>

                            <div class=" Rp row g-3 mt-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Costo estimado/reparación (opcional)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" name="costo" class="form-control"
                                            value="<?= $reparacion['costo'] !== null ? $reparacion['costo'] : '' ?>"
                                            min="0" step="100" placeholder="Ej: 25000">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Fecha de ingreso *</label>
                                    <input type="date" name="fecha_ingreso" class="form-control"
                                        value="<?= $reparacion['fecha_ingreso'] ?>" required>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="d-flex justify-content-end gap-2">
                                <a href="index.php" class="btn btn-secondary btn-lg">Cancelar</a>
                                <button type="submit" class="btn btn-primary btn-lg px-5">
                                    Guardar Cambios
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="../js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous"></script>

</body>

</html>