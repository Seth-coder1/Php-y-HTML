// Arduino Uno – Control de alarmas por rango numérico
// RX vía Serial a 9600 8N1. Espera un número en ASCII terminado en '\n'.
// LED integrado en pin 13.

const int LED = 13;

void setup() {
  pinMode(LED, OUTPUT);
  digitalWrite(LED, LOW);
  Serial.begin(9600);
}

long leerNumeroDesdeSerial() {
  static String buffer = "";
  while (Serial.available() > 0) {
    char c = (char)Serial.read();
    if (c == '\n') {
      long val = buffer.toInt(); // no-numérico → 0
      buffer = "";
      return val;
    } else if (isDigit(c)) {
      buffer += c;
    }
    // Ignora otros caracteres
  }
  return -1; // aún no hay número completo
}

void parpadeoCritico(unsigned long msTotal) {
  unsigned long inicio = millis();
  while (millis() - inicio < msTotal) {
    digitalWrite(LED, HIGH);
    delay(200);
    digitalWrite(LED, LOW);
    delay(200);
  }
}

void loop() {
  long n = leerNumeroDesdeSerial();
  if (n >= 0) {
    if (n > 10000) {
      // Crítica: parpadeo 5 s
      parpadeoCritico(5000);
      digitalWrite(LED, LOW);
    } else if (n > 5000 && n <= 10000) {
      // Advertencia: encendido 3 s
      digitalWrite(LED, HIGH);
      delay(3000);
      digitalWrite(LED, LOW);
    } else {
      // Seguro: apagado
      digitalWrite(LED, LOW);
    }
  }
}
