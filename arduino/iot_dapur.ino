#include <LiquidCrystal.h>
#include <WiFi.h>
#include <HTTPClient.h>

LiquidCrystal lcd(14, 27, 26, 25, 33, 32);

#define FLAME_PIN 4
#define MQ2_PIN 15
#define BUZZER_PIN 5
#define RELAY_PIN 19

const char* ssid = "R1tsu#01";
const char* password = "R1tsuTanaka";

const char* serverName = "http://192.168.1.6/airKitchen/simpan.php";
const char* triggerURL = "http://192.168.1.6/airKitchen/status.php";
const char* resetURL = "http://192.168.1.6/airKitchen/reset.php";

int gasOffset = 0;

String statusSebelumnya = "AMAN";


// ======================
// KATEGORI GAS
// ======================
String kategoriGas(int gas) {

  if (gas >= 0 && gas <= 150)
    return "RENDAH";

  else if (gas >= 151 && gas <= 300)
    return "SEDANG";

  else
    return "TINGGI";
}


// ======================
// KATEGORI API
// ======================
String kategoriApi(int flameValue) {

  if (flameValue >= 0 && flameValue <= 10)
    return "TIDAK_ADA_API";

  else
    return "ADA_API";
}


// ======================
// FUZZY RULE BASE
// ======================
String fuzzyMamdani(String gas, String api) {

  // R1
  if (gas == "RENDAH" &&
      api == "TIDAK_ADA_API")
    return "AMAN";

  // R2
  else if (gas == "SEDANG" &&
           api == "TIDAK_ADA_API")
    return "CUKUP_AMAN";

  // R3
  else if (gas == "TINGGI" &&
           api == "TIDAK_ADA_API")
    return "WASPADA";

  // R4
  else if (gas == "RENDAH" &&
           api == "ADA_API")
    return "WASPADA";

  // R5
  else if (gas == "SEDANG" &&
           api == "ADA_API")
    return "BAHAYA";

  // R6
  else if (gas == "TINGGI" &&
           api == "ADA_API")
    return "DARURAT_KEBAKARAN";

  return "AMAN";
}


// ======================
// BACA GAS
// ======================
int bacaGasStabil() {

  long total = 0;

  for (int i = 0; i < 20; i++) {
    total += analogRead(MQ2_PIN);
    delay(10);
  }

  int rata = total / 20;

  int hasil = rata - gasOffset;

  if (hasil < 0)
    hasil = 0;

  hasil = map(hasil, 0, 4095, 0, 500);

  if (hasil > 500)
    hasil = 500;

  return hasil;
}


// ======================
// BACA API
// ======================
int bacaNilaiApi() {

  int nilai = 0;

  for (int i = 0; i < 100; i++) {

    if (digitalRead(FLAME_PIN) == LOW) {
      nilai++;
    }

    delay(5);
  }

  return nilai;
}


// ======================
// CEK TRIGGER DATABASE
// ======================
bool cekTrigger() {

  HTTPClient http;

  http.begin(triggerURL);

  int code = http.GET();

  if (code > 0) {

    String res = http.getString();

    http.end();

    return res == "1";
  }

  http.end();

  return false;
}


// ======================
// RESET TRIGGER
// ======================
void resetTrigger() {

  HTTPClient http;

  http.begin(resetURL);

  http.GET();

  http.end();
}


// ======================
// SETUP
// ======================
void setup() {

  Serial.begin(115200);

  analogReadResolution(12);
  analogSetAttenuation(ADC_11db);

  pinMode(FLAME_PIN, INPUT);

  pinMode(BUZZER_PIN, OUTPUT);
  pinMode(RELAY_PIN, OUTPUT);

  lcd.begin(16, 4);

  lcd.clear();
  lcd.print("Menghubungkan");

  WiFi.begin(ssid, password);

  while (WiFi.status() != WL_CONNECTED) {

    delay(500);
    lcd.print(".");
  }

  lcd.clear();
  lcd.print("WiFi Terhubung");

  delay(1000);

  // Kalibrasi MQ2
  lcd.clear();
  lcd.print("Kalibrasi MQ2...");

  long totalKalibrasi = 0;

  for (int i = 0; i < 50; i++) {

    totalKalibrasi += analogRead(MQ2_PIN);

    delay(50);
  }

  gasOffset = totalKalibrasi / 50;

  Serial.print("Offset MQ2: ");
  Serial.println(gasOffset);

  lcd.clear();
  lcd.print("Offset:");
  lcd.print(gasOffset);

  delay(2000);
}


// ======================
// LOOP
// ======================
void loop() {

  WiFi.disconnect(true);

  delay(100);

  int flameValue = bacaNilaiApi();
  int gasValue = bacaGasStabil();

  WiFi.begin(ssid, password);

  while (WiFi.status() != WL_CONNECTED) {
    delay(100);
  }

  String statusGas = kategoriGas(gasValue);
  String statusApi = kategoriApi(flameValue);

  String hasil = fuzzyMamdani(statusGas, statusApi);


  // ======================
  // KIRIM JIKA TOMBOL WEB DITEKAN
  // ======================
  if (cekTrigger()) {

    if (WiFi.status() == WL_CONNECTED) {

      HTTPClient http;

      String url = String(serverName) +
                   "?gas=" + String(gasValue) +
                   "&api=" + String(flameValue) +
                   "&statusGas=" + statusGas +
                   "&statusApi=" + statusApi +
                   "&hasil=" + hasil;

      http.begin(url);

      http.GET();

      http.end();
    }

    resetTrigger();
  }


  // ======================
  // SERIAL MONITOR
  // ======================
  Serial.print("Gas: ");
  Serial.print(gasValue);

  Serial.print(" | Api: ");
  Serial.print(flameValue);

  Serial.print(" | Status Gas: ");
  Serial.print(statusGas);

  Serial.print(" | Status Api: ");
  Serial.print(statusApi);

  Serial.print(" | Final: ");
  Serial.println(hasil);


  // ======================
  // LCD
  // ======================
  lcd.clear();

  lcd.setCursor(0, 0);
  lcd.print("Gas:");
  lcd.print(gasValue);

  lcd.setCursor(0, 1);
  lcd.print("Api:");
  lcd.print(statusApi);

  lcd.setCursor(0, 2);
  lcd.print("Status:");

  if (hasil.length() > 16) {
    lcd.print(hasil.substring(0, 16));
  } else {
    lcd.print(hasil);
  }


  // ======================
  // BUZZER & RELAY
  // ======================
  if (hasil == "AMAN" ||
      hasil == "CUKUP_AMAN") {

    digitalWrite(BUZZER_PIN, LOW);
    digitalWrite(RELAY_PIN, HIGH);
  }

  else if (hasil == "WASPADA") {

    digitalWrite(BUZZER_PIN, LOW);
    digitalWrite(RELAY_PIN, LOW);
  }

  else if (hasil == "BAHAYA") {

    digitalWrite(BUZZER_PIN, HIGH);
    digitalWrite(RELAY_PIN, LOW);
  }

  else if (hasil == "DARURAT_KEBAKARAN") {

    digitalWrite(BUZZER_PIN, HIGH);
    digitalWrite(RELAY_PIN, LOW);
  }


  // ======================
  // KIRIM DATA JIKA STATUS BERUBAH
  // ======================
  if (
    (hasil == "WASPADA" ||
     hasil == "BAHAYA" ||
     hasil == "DARURAT_KEBAKARAN")
    &&
    statusSebelumnya != hasil
  ) {

    if (WiFi.status() == WL_CONNECTED) {

      HTTPClient http;

      String url = String(serverName) +
                   "?gas=" + String(gasValue) +
                   "&api=" + String(flameValue) +
                   "&statusGas=" + statusGas +
                   "&statusApi=" + statusApi +
                   "&hasil=" + hasil;

      http.begin(url);

      int httpResponseCode = http.GET();

      Serial.print("URL: ");
      Serial.println(url);

      Serial.print("HTTP Response: ");
      Serial.println(httpResponseCode);

      if (httpResponseCode > 0) {

        String response = http.getString();

        Serial.println(response);
        Serial.println("Data berhasil dikirim");

      } else {

        Serial.println("Gagal kirim data");
      }

      http.end();
    }
  }

  statusSebelumnya = hasil;

  delay(3000);
}