#include <WiFi.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>

// Change these values
const char* WIFI_SSID = "YOUR_WIFI_NAME";
const char* WIFI_PASSWORD = "YOUR_WIFI_PASSWORD";

// Use your computer IP address, not localhost.
// Example: http://192.168.1.10/water_quality_iot_expert/public/api/ingest.php
const char* SERVER_URL = "http://YOUR_PC_IP/water_quality_iot_expert/public/api/ingest.php";
const char* API_KEY = "WQMS-ESP32-2026";

// Example analog pins. Adjust based on actual wiring.
#define PH_PIN 34
#define TURBIDITY_PIN 35
#define TDS_PIN 32
#define DO_PIN 33

float readPH() {
  int raw = analogRead(PH_PIN);
  return 7.0 + ((raw - 2048) / 2048.0) * 3.0;
}

float readTurbidity() {
  int raw = analogRead(TURBIDITY_PIN);
  return map(raw, 0, 4095, 10, 0);
}

float readTDS() {
  int raw = analogRead(TDS_PIN);
  return (raw / 4095.0) * 1000.0;
}

float readDO() {
  int raw = analogRead(DO_PIN);
  return (raw / 4095.0) * 14.0;
}

float readTemperature() {
  // Replace with DS18B20 code when actual sensor is connected.
  return 28.0 + random(-20, 20) / 10.0;
}

void setup() {
  Serial.begin(115200);
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);

  Serial.print("Connecting to WiFi");
  while (WiFi.status() != WL_CONNECTED) {
    delay(700);
    Serial.print(".");
  }

  Serial.println("\nConnected!");
  Serial.print("ESP32 IP: ");
  Serial.println(WiFi.localIP());
}

void loop() {
  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;
    http.begin(SERVER_URL);
    http.addHeader("Content-Type", "application/json");

    StaticJsonDocument<256> doc;
    doc["api_key"] = API_KEY;
    doc["device_id"] = "ESP32-WQMS-01";
    doc["ph"] = readPH();
    doc["turbidity"] = readTurbidity();
    doc["temperature"] = readTemperature();
    doc["tds"] = readTDS();
    doc["dissolved_oxygen"] = readDO();

    String payload;
    serializeJson(doc, payload);

    int code = http.POST(payload);
    Serial.print("HTTP Code: ");
    Serial.println(code);
    Serial.println(http.getString());
    http.end();
  } else {
    Serial.println("WiFi disconnected.");
  }

  delay(5000);
}
