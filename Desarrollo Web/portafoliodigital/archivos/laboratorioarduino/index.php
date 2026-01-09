<?php
// ---------------------------------------------------------
// Conversión y envío a Arduino (versión robusta + puente Python)
// ---------------------------------------------------------

// ── Conversor número → letras (ES) con manejo 21–29 "veinti…"
function numeroALetras($num) {
    $unidades = array('', 'uno', 'dos', 'tres', 'cuatro', 'cinco', 'seis', 'siete', 'ocho', 'nueve');
    $decenas = array('', 'diez', 'veinte', 'treinta', 'cuarenta', 'cincuenta', 'sesenta', 'setenta', 'ochenta', 'noventa');
    $especiales = array('diez', 'once', 'doce', 'trece', 'catorce', 'quince', 'dieciséis', 'diecisiete', 'dieciocho', 'diecinueve');
    $centenas = array('', 'ciento', 'doscientos', 'trescientos', 'cuatrocientos', 'quinientos', 'seiscientos', 'setecientos', 'ochocientos', 'novecientos');

    $num = intval($num);
    if ($num === 0) return 'cero';
    if ($num === 100) return 'cien';

    $resultado = '';

    // Millones
    if ($num >= 1000000) {
        $millones = floor($num / 1000000);
        if ($millones === 1) { $resultado .= 'un millón '; }
        else { $resultado .= numeroALetras($millones) . ' millones '; }
        $num %= 1000000;
    }

    // Miles
    if ($num >= 1000) {
        $miles = floor($num / 1000);
        if ($miles === 1) { $resultado .= 'mil '; }
        else { $resultado .= numeroALetras($miles) . ' mil '; }
        $num %= 1000;
    }

    // Centenas
    if ($num >= 100) {
        $resultado .= $centenas[floor($num / 100)] . ' ';
        $num %= 100;
    }

    // 21–29 estilo “veinti…”
    if ($num > 20 && $num < 30) {
        $veinti = array(
            21 => 'veintiuno', 22 => 'veintidós', 23 => 'veintitrés', 24 => 'veinticuatro',
            25 => 'veinticinco', 26 => 'veintiséis', 27 => 'veintisiete', 28 => 'veintiocho', 29 => 'veintinueve'
        );
        return trim($resultado . $veinti[$num]);
    }

    // Decenas & unidades
    if ($num >= 30) {
        $resultado .= $decenas[floor($num / 10)];
        if ($num % 10 > 0) { $resultado .= ' y ' . $unidades[$num % 10]; }
    } elseif ($num >= 20) {
        $resultado .= $decenas[2]; // "veinte"
        if ($num % 10 > 0) { $resultado .= ' y ' . $unidades[$num % 10]; }
    } elseif ($num >= 10) {
        $resultado .= $especiales[$num - 10];
    } elseif ($num > 0) {
        $resultado .= $unidades[$num];
    }

    return trim($resultado);
}

// ── Opción A: Envío directo desde PHP (útil si ya te funciona)
function enviarAArduinoPHP($numero, $puertoPreferido = "COM6", $baud = 9600) {
    if (!is_int($numero) || $numero < 0) return false;

    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        @exec("mode $puertoPreferido BAUD=$baud PARITY=n DATA=8 STOP=1 xon=off");

        if (preg_match('/^COM([1-9])$/i', $puertoPreferido)) {
            $nombrePuerto = $puertoPreferido . ':'; // p.ej. "COM3:"
        } else {
            // COM10 o mayor
            $nombrePuerto = '\\\\.\\' . $puertoPreferido; // "\\.\COM10"
        }
    } else {
        $nombrePuerto = "/dev/ttyACM0"; // ajusta según tu caso: /dev/ttyUSB0, etc.
        @exec("stty -F $nombrePuerto cs8 $baud ignbrk -brkint -icrnl -imaxbel -opost -onlcr -isig -icanon -iexten -echo -echoe -echok -echoctl -echoke -ixon -crtscts");
    }

    $fp = @fopen($nombrePuerto, "w");
    if (!$fp) return false;

    stream_set_blocking($fp, true);
    usleep(200000); // 200 ms (reset en algunos boards)
    $payload = (string)$numero . "\n";
    $bytes = fwrite($fp, $payload);
    fflush($fp);
    usleep(100000);
    fclose($fp);

    return $bytes === strlen($payload);
}

// ── Opción B: Envío usando Python (recomendado por robustez)
// Requiere: Python 3 + pyserial + archivo enviar_serial.py en la misma carpeta
function enviarAArduinoPython($numero, $puerto = "COM6", $baud = 9600, $pythonBin = "python") {
    if (!is_int($numero) || $numero < 0) return false;

    $script = __DIR__ . DIRECTORY_SEPARATOR . "enviar_serial.py";
    if (!file_exists($script)) return false;

    $cmd = $pythonBin . ' ' . escapeshellarg($script) . ' --port ' . escapeshellarg($puerto) . ' --baud ' . escapeshellarg((string)$baud) . ' --value ' . escapeshellarg((string)$numero);
    // Nota: en Windows, si usas py.exe, cambia $pythonBin por "py"
    $salida = [];
    $codigo = 1;
    @exec($cmd . " 2>&1", $salida, $codigo);
    // Puedes loguear $salida si necesitas debug
    return $codigo === 0;
}

// ── Procesamiento del formulario
$numero = '';
$letras = '';
$mensaje_alarma = '';
$enviado_arduino = false;
$metodo_envio = ''; // "python" o "php"
$puerto_config = "COM6"; // AJUSTA AQUÍ (Windows). Linux/Mac usarás el script Python con /dev/ttyACM0.

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['numero'])) {
    // Validación estricta de entero positivo
    $raw = $_POST['numero'];
    if (ctype_digit($raw)) {
        $numero = intval($raw);
        if ($numero >= 0 && $numero <= 999999999) {
            $letras = numeroALetras($numero);

            // Mensaje de alarma
            if ($numero > 10000) {
                $mensaje_alarma = '<div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i> <strong>ALARMA CRÍTICA ACTIVADA:</strong> Número mayor a 10,000. Alarma intermitente por 5 segundos.</div>';
            } elseif ($numero > 5000 && $numero <= 10000) {
                $mensaje_alarma = '<div class="alert alert-warning"><i class="bi bi-exclamation-circle-fill"></i> <strong>ALARMA DE ADVERTENCIA ACTIVADA:</strong> Número entre 5,001 y 10,000. LED encendido por 3 segundos.</div>';
            } else {
                $mensaje_alarma = '<div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> <strong>SIN ALARMAS:</strong> Número dentro del rango seguro.</div>';
            }

            // PRIORIDAD: intentar Python; si falla, probar PHP directo (puedes invertir si quieres)
            $enviado_arduino = enviarAArduinoPython($numero, $puerto_config, 9600, "python");
            $metodo_envio = $enviado_arduino ? 'python' : 'php';
            if (!$enviado_arduino) {
                $enviado_arduino = enviarAArduinoPHP($numero, $puerto_config, 9600);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Conversión de Números a Letras - UTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css"/>
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .main-container { max-width: 800px; margin: 0 auto; }
        .card { box-shadow: 0 10px 30px rgba(0,0,0,0.3); border-radius: 15px; border: none; }
        .card-header { background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%); color: white; border-radius: 15px 15px 0 0 !important; padding: 20px; }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 12px 30px; font-weight: 600; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
        .result-box { background: #f8f9fa; border-left: 4px solid #667eea; padding: 15px; margin: 15px 0; border-radius: 5px; }
        .footer-info { color: white; text-align: center; margin-top: 30px; font-size: 14px; }
        .badge-method { font-size: .8rem; }
    </style>
</head>
<body>
<div class="main-container">
    <div class="text-center mb-4">
        <h1 class="text-white mb-2"><i class="bi bi-calculator-fill"></i> Sistema de Conversión</h1>
        <p class="text-white">Universidad Tecnológica de Panamá - Sistemas Embebidos</p>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h3 class="mb-0"><i class="bi bi-input-cursor-text"></i> Ingresar Número</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="numero" class="form-label"><strong>Número entero positivo:</strong></label>
                    <input type="number" class="form-control form-control-lg" id="numero" name="numero"
                           min="0" max="999999999" required placeholder="Ejemplo: 5342"
                           value="<?php echo isset($numero) ? htmlspecialchars((string)$numero) : ''; ?>">
                    <small class="form-text text-muted">Ingrese un número entre 0 y 999,999,999</small>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-arrow-right-circle-fill"></i> Convertir
                </button>
            </form>
        </div>
    </div>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['numero'])): ?>
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0"><i class="bi bi-file-text-fill"></i> Resultados</h3>
            </div>
            <div class="card-body">
                <div class="result-box">
                    <h5><i class="bi bi-hash"></i> Número ingresado:</h5>
                    <h2 class="text-primary mb-0"><?php echo number_format((int)$numero, 0, ',', '.'); ?></h2>
                </div>

                <div class="result-box">
                    <h5><i class="bi bi-alphabet-uppercase"></i> Conversión a letras:</h5>
                    <h4 class="text-success mb-0" style="text-transform: capitalize;"><?php echo htmlspecialchars($letras); ?></h4>
                </div>

                <?php echo $mensaje_alarma; ?>

                <div class="alert <?php echo $enviado_arduino ? 'alert-info' : 'alert-secondary'; ?>">
                    <i class="bi bi-info-circle-fill"></i> <strong>Estado Arduino:</strong>
                    <?php if ($enviado_arduino): ?>
                        Datos enviados correctamente al puerto serial
                        <?php if ($metodo_envio === 'python'): ?>
                            <span class="badge bg-dark badge-method">vía Python</span>
                        <?php else: ?>
                            <span class="badge bg-primary badge-method">vía PHP</span>
                        <?php endif; ?>
                    <?php else: ?>
                        No se pudo conectar con Arduino. Verifique cable, puerto y permisos (o instale el puente Python).
                    <?php endif; ?>
                </div>

                <div class="text-center mt-3">
                    <a href="index.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i> Nueva Conversión
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="footer-info">
        <p><strong>Facultad de Ingeniería de Sistemas Computacionales</strong></p>
        <p>Regional de Panamá Oeste</p>
        <p class="mb-0"><small>Proyecto: Control de Alarmas con Arduino Uno</small></p>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
