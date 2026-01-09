<?php
$resultado = null;

if (isset($_GET['celsius']) && $_GET['celsius'] !== '') {
    $c = floatval($_GET['celsius']);
    $f = ($c * 9 / 5) + 32;
    $k = $c + 273.15;

    $resultado = [
        'c' => number_format($c, 2),
        'f' => number_format($f, 2),
        'k' => number_format($k, 2),
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Parcial 3</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
          <strong>Conversión de Temperatura F y C</strong>
        </div>
        <div class="card-body">
          <p>Ingresa una temperatura en Celsius y veras el resultado en Fahrenheit y Kelvin.</p>
          <form id="formTemp" action="" method="GET" novalidate>
            <div class="mb-3">
              <label for="celsius" class="form-label">Temperatura en Celsius (°C):</label>
              <input type="number" step="any" class="form-control" id="celsius" name="celsius" placeholder="Ej: 25" value="<?php echo isset($_GET['celsius']) ? htmlspecialchars($_GET['celsius']) : ''; ?>" required>
              <div class="form-text">Puedes usar punto para decimales.</div>
              <div class="invalid-feedback">Por favor, escribe un numero.</div>
            </div>
            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-success">Convertir</button>
              <a href="index.php" class="btn btn-secondary">
                <i class="bi bi-backspace"></i> Limpiar
              </a>
            </div>
          </form>

          <?php if ($resultado): ?>
          <div class="alert alert-success mt-4" role="alert">
            <h5 class="alert-heading mb-2">Resultados</h5>
            <hr>
            <p class="mb-1"><strong>Celsius:</strong> <?php echo $resultado['c']; ?> °C</p>
            <p class="mb-1"><strong>Fahrenheit:</strong> <?php echo $resultado['f']; ?> °F</p>
            <p class="mb-0"><strong>Kelvin:</strong> <?php echo $resultado['k']; ?> K</p>
          </div>
          <?php endif; ?>

          <div id="preview" class="mt-3 d-none">
            <div class="alert alert-info mb-0">
              <strong>Vista rapida:</strong>
              <span id="prevC"></span> °C → <span id="prevF"></span> °F, <span id="prevK"></span> K
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="formula.js"></script>
</body>
</html>
