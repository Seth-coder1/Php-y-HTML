// Código Arduino Uno - Verificación Par/Impar
// Pin del LED integrado
const int ledPin = 13;

void setup() {
  // Inicializar comunicación serial a 9600 baudios
  Serial.begin(9600);
  
  // Configurar pin del LED como salida
  pinMode(ledPin, OUTPUT);
  
  // Asegurar que el LED esté apagado al inicio
  digitalWrite(ledPin, LOW);
}

void loop() {
  // Verificar si hay datos disponibles en el puerto serial
  if (Serial.available() > 0) {
    // Leer el valor recibido
    char valorRecibido = Serial.read();
    
    // Convertir char a valor numérico
    int valor = valorRecibido - '0';
    
    if (valor == 1) {
      // SUMA PAR: Parpadear LED durante 5 segundos
      parpadearLED(5000);
    } 
    else if (valor == 0) {
      // SUMA IMPAR: LED encendido 3 segundos
      encenderLED(3000);
    }
  }
}

// Función para hacer parpadear el LED durante un tiempo específico
void parpadearLED(int duracion) {
  unsigned long tiempoInicio = millis();
  
  while (millis() - tiempoInicio < duracion) {
    digitalWrite(ledPin, HIGH);  // Encender LED
    delay(250);                   // Esperar 250ms
    digitalWrite(ledPin, LOW);    // Apagar LED
    delay(250);                   // Esperar 250ms
  }
  
  // Asegurar que el LED quede apagado
  digitalWrite(ledPin, LOW);
}

// Función para encender el LED durante un tiempo específico
void encenderLED(int duracion) {
  digitalWrite(ledPin, HIGH);   // Encender LED
  delay(duracion);              // Mantener encendido
  digitalWrite(ledPin, LOW);    // Apagar LED
}