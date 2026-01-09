<?php
// Encabezado para indicar que la respuesta será JSON
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Tabla de código Morse
    $morseTable = [
        'A' => '.-', 'B' => '-...', 'C' => '-.-.', 'D' => '-..', 'E' => '.', 
        'F' => '..-.', 'G' => '--.', 'H' => '....', 'I' => '..', 'J' => '.---',
        'K' => '-.-', 'L' => '.-..', 'M' => '--', 'N' => '-.', 'O' => '---',
        'P' => '.--.', 'Q' => '--.-', 'R' => '.-.', 'S' => '...', 'T' => '-',
        'U' => '..-', 'V' => '...-', 'W' => '.--', 'X' => '-..-', 'Y' => '-.--',
        'Z' => '--..', '0' => '-----', '1' => '.----', '2' => '..---', 
        '3' => '...--', '4' => '....-', '5' => '.....', '6' => '-....',
        '7' => '--...', '8' => '---..', '9' => '----.', ' ' => '/'
    ];

    $phrase = $_POST['phrase'] ?? '';
    $morse = '';
    $arduinoSequence = '';

    // Validar entrada
    if (empty($phrase)) {
        echo json_encode([
            'success' => false,
            'morse' => '',
            'message' => 'La frase está vacía.'
        ]);
        exit;
    }

    // Convertir a mayúsculas
    $phrase = strtoupper($phrase);

    // Convertir cada carácter
    for ($i = 0; $i < strlen($phrase); $i++) {
        $char = $phrase[$i];
        if (isset($morseTable[$char])) {
            $morseCode = $morseTable[$char];
            if ($char === ' ') {
                $morse .= ' / ';
                $arduinoSequence .= '/ ';
            } else {
                $morse .= $morseCode . ' ';
                $arduinoSequence .= $morseCode . ' ';
            }
        }
    }

    // Enviar a Arduino por puerto serial
    $arduinoSent = false;

    // Detectar puerto COM (Windows) o ttyUSB/ttyACM (Linux/Mac)
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        $port = 'COM6'; // Cambiar según tu puerto
        $fp = @fopen("$port:", "w");
    } else {
        $port = '/dev/ttyUSB0'; // o /dev/ttyACM0
        $fp = @fopen($port, "w");
    }

    if ($fp) {
        fwrite($fp, $arduinoSequence . "\n");
        fclose($fp);
        $arduinoSent = true;
    }

    echo json_encode([
        'success' => $arduinoSent,
        'morse' => trim($morse),
        'message' => $arduinoSent 
            ? 'Frase convertida y enviada al Arduino correctamente' 
            : 'Frase convertida pero no se pudo enviar al Arduino. Verifica la conexión.'
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'morse' => '',
        'message' => 'Error interno: ' . $e->getMessage()
    ]);
}
