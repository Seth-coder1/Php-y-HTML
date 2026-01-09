int led = LED_BUILTIN;
char comando;

void setup() {
  pinMode(led, OUTPUT);
  Serial.begin(9600);
}

void loop() {
  if (Serial.available()) {
    comando = Serial.read();

    int parpadeos = 0;

    switch (comando) {
      case 'S': parpadeos = 3; break; // Suma
      case 'R': parpadeos = 5; break; // Resta
      case 'M': parpadeos = 7; break; // Multiplicación
      case 'D': parpadeos = 10; break; // División
      default: parpadeos = 0; break;
    }

    for (int i = 0; i < parpadeos; i++) {
      digitalWrite(led, HIGH);
      delay(300);
      digitalWrite(led, LOW);
      delay(300);
    }
  }
}