<?php
// procesar.php
// Configuración del puerto serial (ajusta según tu sistema)
// Windows: COM3, COM4, etc.
// Linux/Mac: /dev/ttyUSB0, /dev/ttyACM0, etc.
$puerto = "COM3"; // Cambia esto según tu puerto

// Recibir los números del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero1 = isset($_POST['numero1']) ? intval($_POST['numero1']) : 0;
    $numero2 = isset($_POST['numero2']) ? intval($_POST['numero2']) : 0;
    
    // Calcular la suma
    $suma = $numero1 + $numero2;
    
    // Determinar si es par o impar
    $esPar = ($suma % 2 == 0);
    
    // Valor a enviar al Arduino: 1 para par, 0 para impar
    $valorArduino = $esPar ? "1" : "0";
    
    // Abrir puerto serial y enviar datos
    try {
        // Para Windows
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            // Configurar puerto COM en Windows
            exec("mode $puerto BAUD=9600 PARITY=N DATA=8 STOP=1");
            $fp = fopen($puerto, "w");
        } else {
            // Para Linux/Mac
            exec("stty -F $puerto 9600 cs8 -cstopb -parenb");
            $fp = fopen($puerto, "w");
        }
        
        if ($fp) {
            // Enviar el valor al Arduino
            fwrite($fp, $valorArduino);
            fclose($fp);
            
            // Respuesta al cliente
            echo json_encode([
                'success' => true,
                'numero1' => $numero1,
                'numero2' => $numero2,
                'suma' => $suma,
                'tipo' => $esPar ? 'PAR' : 'IMPAR',
                'valor_enviado' => $valorArduino,
                'mensaje' => $esPar ? 
                    'LED parpadeando 5 segundos' : 
                    'LED encendido 3 segundos'
            ]);
        } else {
            throw new Exception("No se pudo abrir el puerto serial");
        }
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'error' => 'Método no permitido'
    ]);
}
?>