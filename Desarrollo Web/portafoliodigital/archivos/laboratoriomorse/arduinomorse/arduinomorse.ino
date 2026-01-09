void setup() {
  pinMode(13, OUTPUT);
  Serial.begin(9600);
  Serial.println("Listo para Morse");
}

void loop() {
  // SOS automático
  // S = ...
  for(int i=0; i<3; i++) {
    digitalWrite(13, HIGH);
    delay(200);
    digitalWrite(13, LOW);
    delay(200);
  }
  
  delay(200);
  
  // O = ---
  for(int i=0; i<3; i++) {
    digitalWrite(13, HIGH);
    delay(600);
    digitalWrite(13, LOW);
    delay(200);
  }
  
  delay(200);
  
  // S = ...
  for(int i=0; i<3; i++) {
    digitalWrite(13, HIGH);
    delay(200);
    digitalWrite(13, LOW);
    delay(200);
  }
  
  delay(2000);
}