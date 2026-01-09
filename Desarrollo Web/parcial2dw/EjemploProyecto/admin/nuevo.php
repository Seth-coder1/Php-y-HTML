<?php
session_start();
if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
    header("Location: login.php");
    exit;
}
require 'db.php';
if ($_POST) {
    $nombre = trim($_POST['nombre_cliente']);
    $telefono = trim($_POST['telefono']);
    $tipo = $_POST['tipo'];
    $marca_modelo = trim($_POST['marca_modelo']);
    $problema = trim($_POST['problema']);
    $costo = !empty($_POST['costo']) ? $_POST['costo'] : null;
    $fecha = $_POST['fecha_ingreso'];

    $sql = "INSERT INTO reparaciones (nombre_cliente, telefono, tipo, marca_modelo, problema, costo, fecha_ingreso) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $telefono, $tipo, $marca_modelo, $problema, $costo, $fecha]);
    header("Location: index.php?exito=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nueva Reparación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
</head>

<body class="bg-light">
    <?php include 'navbar.php'; ?>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Nueva Reparación</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="formReparacion">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nombre del Cliente *</label>
                                    <input type="text" name="nombre_cliente" class="form-control" required minlength="3">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Teléfono *</label>
                                    <input type="text" name="telefono" class="form-control" required pattern="[0-9+\-\s]{8,20}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tipo de dispositivo *</label>
                                    <select name="tipo" class="form-select" required>
                                        <option value="">Seleccionar...</option>
                                        <option>Celular</option>
                                        <option>Notebook</option>
                                        <option>Tablet</option>
                                        <option>PC de escritorio</option>
                                        <option>Otros</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Marca / Modelo *</label>
                                    <input type="text" name="marca_modelo" class="form-control" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Problema reportado *</label>
                                <textarea name="problema" class="form-control" rows="3" required></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Costo estimado (opcional)</label>
                                    <input type="number" name="costo" class="form-control" min="0" step="100">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Fecha de ingreso *</label>
                                    <input type="date" name="fecha_ingreso" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                </div>
                            </div>

                            <div class="d-grid d-md-flex justify-content-md-end gap-2">
                                <a href="index.php" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Guardar Reparación</button>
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