<?php
// Recibir datos del formulario
$num1 = floatval($_POST['num1']);
$num2 = floatval($_POST['num2']);
$operacion = $_POST['operacion'];
$resultado = 0;
$comando = "";

// Calcular el resultado según la operación seleccionada
switch ($operacion) {
    case 'suma':
        $resultado = $num1 + $num2;
        $comando = "S";
        break;
    case 'resta':
        $resultado = $num1 - $num2;
        $comando = "R";
        break;
    case 'multiplicacion':
        $resultado = $num1 * $num2;
        $comando = "M";
        break;
    case 'division':
        if ($num2 != 0) {
            $resultado = $num1 / $num2;
        } else {
            $resultado = "Error: división por cero";
        }
        $comando = "D";
        break;
    default:
        $resultado = "Operación no válida";
        break;
}

// Enviar comando al Arduino
$puerto = "COM3"; // Cambia según tu puerto
$velocidad = 9600;

// Abrir puerto serial
exec("mode $puerto BAUD=$velocidad PARITY=n DATA=8 STOP=1 xon=off");

if ($handle = fopen($puerto, "w")) {
    fwrite($handle, $comando);
    fclose($handle);
} else {
    echo "<p style='color:red;'>⚠️ No se pudo conectar con el Arduino. Verifica el puerto.</p>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de la operación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow p-4 text-center">
            <h2 class="mb-3">Resultado de la operación</h2>
            <p class="fs-4"><strong><?php echo ucfirst($operacion); ?>:</strong> <?php echo $resultado; ?></p>
            <a href="index.php" class="btn btn-secondary mt-3">Volver</a>
        </div>
    </div>
</body>
</html>