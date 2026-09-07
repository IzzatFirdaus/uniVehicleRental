# Asas Seni Bina
## UniVehicleRental — Ringkasan Konteks Pantas

**Versi Dokumen:** 1.0
**Tarikh Kemaskini:** 2026-09-08

> **Tujuan:** Muatkan fail ini dahulu apabila bajet konteks ketat. Untuk rasional reka bentuk penuh, lihat `ARCHITECTURE.md`. Untuk skop produk, lihat `PRD.md`.

---

## 1. Peraturan Seni Bina Tidak Boleh Dirunding

Ini adalah peraturan keras. Melanggarnya memerlukan kemaskini ADR (Rekod Keputusan Seni Bina).

1. **Pengesahan sisi pelayan adalah berwibawa.** Pengesahan JS sisi klien adalah untuk UX sahaja — jangan sekali-kali percaya.
2. **Semua SQL melalui pernyataan terancang PDO.** Tiada cantasan rentetan, tiada pertanyaan mentah `mysqli`.
3. **Sumber rujukan tunggal untuk pengiraan kos.** `src/Services/RentalCostCalculator.php` (PHP) adalah berwibawa. Cermin JS `public/assets/js/cost-calculator.js` mesti menghasilkan output yang sama.
4. **Semua output dilepaskan.** Gunakan `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')` melalui pembantu `e()`.
5. **Tiada kebergantungan pihak ketiga.** Sifar pakej Composer, sifar pakej npm dalam MVP.
6. **Tiada saluran paip pembinaan.** Penyuntingan fail terus, fail dihidangkan begitu sahaja.
7. **Akar web ialah `public/`.** Semua fail `src/` tinggal di luar pepohon yang boleh diakses web.
9. **Markup sedia dwibahasa.** Semua rentetan hadapan pengguna dibalut dalam fungsi `__()` (tempat tunggal `ms-MY` dalam MVP).
10. **Tiada PII dalam log.** Jangan sekali-kali log nombor IC, nombor telefon, atau nama pemohon.

---

## 2. Struktur Data Teras

### 2.1 Rekod RentalForm (Bentuk tatasusunan assoc PHP)

```php
[
    'id'                   => ?int,
    'reference_no'         => string,         // "BK-YYYY-NNNNN"
    'vehicle_type'         => 'Bas'|'Lori',
    'registration_number'  => ?string,
    'applicant_name'       => string,
    'position'             => ?string,
    'department'           => ?string,
    'programme'            => ?string,
    'applicant_id'         => string,         // staf/pelajar/IC
    'contact_phone'        => string,
    'rental_date'          => 'YYYY-MM-DD',
    'time_from'            => 'HH:MM',
    'time_until'           => 'HH:MM',
    'waiting_place'        => string,
    'departure_time'       => 'HH:MM',
    'return_time'          => 'HH:MM',
    'destination'          => string,
    'actual_km'            => ?int,
    'actual_hours'         => ?float,
    'current_diesel_price' => ?float,
    'current_petrol_price' => ?float,
    'rental_cost'          => ?float,
    'fuel_cost'            => ?float,
    'maintenance_cost'     => ?float,
    'grand_total'          => ?float,
    'approval_status'      => 'Pending'|'Approved'|'Rejected',
    'driver_1_name'        => ?string,
    'driver_2_name'        => ?string,
    'submitted_at'         => 'YYYY-MM-DD HH:MM:SS',
]
```

### 2.2 Pemalar Kadar

```php
const HOURLY_RENTAL_RATE              = 50.00;
const MAINTENANCE_BASE                = 200.00;
const MAINTENANCE_DAY_2_TO_4          = 100.00;
const MAINTENANCE_DAY_5_PLUS          = 50.00;
const FUEL_CONSUMPTION_KM_PER_LITRE   = 8;
const BANK_ACCOUNT_NUMBER             = '1217701000549322';
```

### 2.3 Formula Kos (kanun)

```
rental_hours      = siling((time_until − time_from) dalam jam, 0.5)
rental_cost       = rental_hours × 50.00
fuel_cost         = (current_diesel_price × actual_km) / 8
maintenance_cost  = 200
                  + (rental_days ≥ 2 ? (min(rental_days, 4) − 1) × 100 : 0)
                  + (rental_days ≥ 5 ? (rental_days − 4) × 50 : 0)
grand_total       = rental_cost + fuel_cost + maintenance_cost
```

---

## 3. Laluan Utama

| Laluan | Kaedah | Pengendali | Pulangan |
|--------|--------|------------|---------|
| `/public/form.php` | GET | `RentalFormController::show` | Borang HTML |
| `/public/form.php` | POST | `RentalFormController::submit` | HTML atau JSON |
| `/public/my_profile.php` | GET | `ProfileController::show` | Profil HTML |

---

## 4. Graf Kebergantungan Modul

```
Controllers ──► Services ──► Models ──► Pangkalan Data (PDO)
       │             │
       ▼             ▼
     Views       Config/rates.php
```

- Controllers bergantung pada Services (tidak sekali-kali terus pada Models dalam logik perniagaan).
- Services bergantung pada Models dan Config.
- Models bergantung hanya pada Pangkalan Data + Config.
- Views bergantung pada Controllers (data dihantar) — tiada akses DB terus.

---

## 5. Peta Fail (Rujukan Pantas)

| Laluan | Tujuan |
|--------|--------|
| `public/form.php` | Titik masuk — borang pemohon |
| `public/my_profile.php` | Titik masuk — profil |
| `public/assets/js/form-handler.js` | Orkestrasi penyerahan |
| `public/assets/js/form-validator.js` | Pengesahan klien |
| `public/assets/js/cost-calculator.js` | Pratonton kos (cermin PHP) |
| `public/assets/css/main.css` | Gaya |
| `src/Config/database.php` | Kelayakan pangkalan data |
| `src/Config/rates.php` | Pemalar kadar |
| `src/Models/Database.php` | Kilang PDO |
| `src/Models/RentalForm.php` | DAO borang sewaan |
| `src/Services/RentalCostCalculator.php` | Pengiraan kos (berwibawa) |
| `src/Services/FormValidator.php` | Peraturan pengesahan |
| `src/Controllers/RentalFormController.php` | Pengendali POST borang |
| `src/Controllers/ProfileController.php` | Paparan profil |
| `src/Views/rental-form.php` | Templat borang |
| `src/Views/profile.php` | Templat profil |
| `sql/schema.sql` | Penyata CREATE TABLE |

---

## 6. Anti-Corak Kritikal untuk Ditolak

❌ **JANGAN** tambah Composer atau npm — kekal sifar kebergantungan.
❌ **JANGAN** perkenalkan rangka kerja SPA (React/Vue) — kekal dipaparkan sisi pelayan.
❌ **JANGAN** pendua logik pengiraan kos dalam berbilang fail JS.
❌ **JANGAN** gunakan nilai mentah `$_POST` tanpa sanitasi dalam paparan.
❌ **JANGAN** tambah pengesahan pengguna dalam MVP — jelas di luar skop.
❌ **JANGAN** cipta fail HTML baharu di luar `public/`.
❌ **JANGAN** panggil `mysqli_*` terus — gunakan pembungkus PDO `Database`.
❌ **JANGAN** kod keras kelayakan — baca dari `Config/database.php`.

---

## 7. Audit Ujian Tekanan Sendiri

### 7.1 Apakah yang akan rosak dahulu di bawah beban atau kes tepi?

| Risiko | Kebarangkalian | Impak | Mitigasi dalam reka bentuk semasa |
|--------|----------------|-------|-----------------------------------|
| **Penyerahan serentak dengan `reference_no` sama** | Sederhana | Tinggi — pelanggaran kekangan unik | Jana rujukan dijana DB (`BK-{TAHUN}-{auto_increment padded}`) dalam transaksi |
| **Tarikh sewaan pada masa lalu** | Tinggi | Sederhana | Semakan sisi pelayan dalam `FormValidator::validateDate()` — tolak |
| **`time_until` sebelum `time_from` pada hari yang sama** | Tinggi | Sederhana | Validator menolak; UI mencegah melalui atribut `min` |
| **Sewaan merangkumi tengah malam (cth., 23:00 → 02:00)** | Sederhana | Sederhana — formula rental_hours menghasilkan negatif | Rawat sebagai balutan +24j dalam `DateTime` PHP diff; dokumentsikan secara jelas |
| **KM kenderaan yang besar (10,000+ km)** | Rendah | Rendah — kos bahan api tumbuh linear; tiada limpahan pada DECIMAL(10,2) | Sudah dikendalikan oleh ketepatan lajur |
| **Harga diesel ditetapkan kepada RM 0** | Sederhana | Rendah — kos bahan api = 0 (pepijat senyap) | Tambah pengesahan `> 0` dalam `FormValidator` |
| **Penyuntingan pegawai serentak pada rekod sama** | Rendah (MVP) | Sederhana — penulisan terakhir menang | Di luar skop; masa depan: kuncian optimistik melalui `updated_at` |
| **Pelayar menghantar tempat `ms-MY` tetapi kolasi pangkalan data berbeza** | Rendah | Rendah | Kolasi pangkalan data ditetapkan kepada `utf8mb4_unicode_ci` — mengendalikan diakritik Melayu |
| **Penyerahan borang dengan muat naik fail** | T/B | T/B | Fail tidak disokong dalam MVP — `enctype` lalai kepada `application/x-www-form-urlencoded` |
| **Berbilang sambungan pangkalan data setiap permintaan** | Rendah | Rendah — kebocoran sambungan | Kilang `Database` mengembalikan singleton setiap permintaan |

### 7.2 Apakah mod kegagalan atau kes tepi yang pada masa ini tidak diambil kira?

1. **Tiada perlindungan CSRF dalam MVP.** Tapak hasad boleh mencetuskan penyerahan bagi pihak pengguna yang log masuk. *(Mitigasi: tidak ditambah dalam MVP mengikut senarai di luar skop. Didokumentasikan sebagai kerja masa depan.)*
2. **Tiada pengawal penyerahan pendua.** Pengguna klik dua kali Hantar mungkin menghasilkan dua baris DB. *(Mitigasi: klien menyahdayakan butang selepas klik + pelayan menggunakan `INSERT` dengan kunci idempoten pada masa depan.)*
3. **Tiada percubaan semula automatik pada ralat DB sementara.** Kegagalan tunggal = ralat kelihatan pengguna. *(Mitigasi: laksanakan baris gilir cuba semula dalam v2.)*
4. **Bahagian pegawai (Bahagian C) tiada sempadan pengesahan.** Sesiapa sahaja dengan URL boleh menyunting. *(Mitigasi: di luar skop dalam MVP; pengesahan ditambah dalam v2.)*
5. **Tiada jejak audit.** Tiada rekod siapa menyunting apa atau bila (hanya `updated_at`). *(Mitigasi: jadual `audit_log` dalam v2.)*
6. **Tiada pengendalian zon masa.** Waktu Malaysia diandaikan. *(Mitigasi: kod keras `Asia/Kuala_Lumpur` dalam `date_default_timezone_set()` PHP; dokumentsikan.)*
7. **Formula kos penyelenggaraan tidak disahkan terhadap semakan semula helaian kadar UiTM.** *(Mitigasi: `Config/rates.php` adalah titik suntingan tunggal; dokumentsikan kekerapan semakan suku tahunan.)*
8. **Tiada audit kebolehcapaian (WCAG).** Label borang wujud tetapi atribut ARIA tidak dipiawaikan. *(Mitigasi: tugas masa depan; di luar skop MVP.)*
9. **Penjanaan `reference_no` mengandaikan kejadian DB tunggal.** *(Mitigasi: gunakan ID auto-increment + rentetan format, skopkan pada tahun semasa — selamat untuk MySQL tunggal.)*
10. **Tiada CAPTCHA pada hantar.** Bot boleh spam penyerahan. *(Mitigasi: tambah hCaptcha atau had kadar dalam v2.)*

### 7.3 Bahagian reka bentuk yang terlebih kejuruteraan dan boleh dipermudahkan?

| Reka Bentuk Semasa | Terlebih Kejuruteraan? | Alternatif yang Lebih Mudah |
|--------------------|----------------------|----------------------------|
| MVC penuh dengan Controllers/Services/Models | **Ya untuk MVP** | `form.php` tunggal dengan PHP dalam talian mengendalikan POST sudah mencukupi untuk satu borang |
| Kelas pembungkus PDO | Agak | PDO terus dalam satu fail konfigurasi sudah baik untuk MVP |
| Direktori paparan berasingan dengan partials | **Ya untuk MVP** | HTML dalam talian dalam `form.php` boleh diterima sehingga templat berulang |
| `Config/rates.php` berasingan daripada controllers | **Tidak — kekalkan** | Ini adalah sumber rujukan tunggal, bernilai |
| Kelas perkhidmatan `FormValidator` | **Tidak — kekalkan** | Memusatkan peraturan pengesahan berbaloi |
| `src/` di luar akar web | **Ya untuk MVP, tetapi insurans murah** | Kerumitan boleh diterima; menyimpan logik dalaman tidak boleh diakses web |
| `.env` + indirection `Config/database.php` | **Ya untuk MVP** | Kod keras dalam `Config/database.php` sudah baik |
| Fungsi `__()` dwibahasa | **Ya untuk MVP** | Bahasa tunggal sahaja; buang pembalut |
| Jadual `users` | **Ya — pramatang** | Buang sehingga SSO/pengesahan benar-benar dirancang |
| Infra ujian PHPUnit + Playwright | **Ya untuk MVP** | Ujian asap manual sahaja |

**Perkakas dipermudahkan yang disyorkan:** Untuk MVP, runtuhkan kepada:

```
public/
  form.php          # papar + kendalikan POST
  my_profile.php
  assets/
    css/main.css
    js/{form-handler,form-validator,cost-calculator}.js
src/
  Config/{database,rates}.php
  Database.php      # Sambungan PDO
  RentalCostCalculator.php
  FormValidator.php
sql/schema.sql
```

Ini meruntuhkan 4 direktori kepada 2, menggugurkan jadual `users` pramatang, menggugurkan pecahan `Controllers/` dan `Models/`, tetapi mengekalkan **3 abstraksi kritikal** (konfigurasi kadar, pengira kos, validator). Struktur penuh kekal dalam dokumen ini sebagai **keadaan akhir sasaran** untuk pasca-MVP.

---

**Tamat ARCHITECTURE-ESSENTIALS.md**