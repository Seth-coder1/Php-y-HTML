<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Operaciones Matemáticas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow p-4">
            <h2 class="text-center mb-4">🔢 Sistema de Operaciones Matemáticas con Arduino</h2>
            <form action="operacion.php" method="POST">
                <div class="mb-3">
                    <label for="num1" class="form-label">Primer número:</label>
                    <input type="number" step="any" class="form-control" id="num1" name="num1" required>
                </div>

                <div class="mb-3">
                    <label for="num2" class="form-label">Segundo número:</label>
                    <input type="number" step="any" class="form-control" id="num2" name="num2" required>
                </div>

                <div class="mb-3">
                    <label for="operacion" class="form-label">Selecciona la operación:</label>
                    <select class="form-select" id="operacion" name="operacion" required>
                        <option value="suma">Suma</option>
                        <option value="resta">Resta</option>
                        <option value="multiplicacion">Multiplicación</option>
                        <option value="division">División</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100">Calcular</button>
            </form>
        </div>
    </div>
</body>
</html>