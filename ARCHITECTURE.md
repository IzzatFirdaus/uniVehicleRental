# Dokumen Seni Bina
## UniVehicleRental — Sistem Sewaan Kenderaan Rasmi UiTM

**Versi Dokumen:** 1.0
**Tarikh Kemaskini:** 2026-09-08
**Status:** Draf — Pra-Pelaksanaan

---

## 1. Gambaran Keseluruhan Sistem

UniVehicleRental ialah aplikasi web yang dipaparkan sebelah pelayan menggunakan PHP untuk pemprosesan bahagian belakang dan MySQL untuk kegigihan data. Bahagian hadapan ialah HTML5 ringkas + JavaScript vanila + CSS3 (tiada rangka kerja SPA). Seni bina sengaja mudah dan monolitik untuk memadankan skop projek semasa (sistem borang tunggal dengan kelulusan sisi pejabat).

### 1.1 Gaya Seni Bina
- **Corak:** MVC klasik yang dipaparkan sebelah pelayan (Model = PHP DAO, View = templat PHP/HTML, Controller = skrip titik masuk PHP)
- **Penggunaan:** Hos tunggal gaya LAMP/XAMPP
- **Komunikasi:** HTTP POST (terbentuk borang) + respons JSON untuk AJAX

---

## 2. Tindanan Teknologi

| Lapisan | Teknologi | Versi | Justifikasi |
|---------|-----------|-------|-------------|
| Pelayan web | Apache (XAMPP) | 2.4+ | Tindanan XAMPP lalai; geseran paling rendah untuk persekitaran pelajar |
| Bahasa sisi pelayan | PHP | 8.1+ (juga menyokong 7.4) | Sudah digunakan; memadankan kod sedia ada |
| Pangkalan data | MySQL (serasi MariaDB) | 8.0+ / 10.3+ | Sudah dikonfigurasi (pangkalan data `form`) |
| Markup bahagian hadapan | HTML5 | — | Piawai |
| Logik bahagian hadapan | JavaScript Vanila (ES6+) | — | Tiada saluran paip pembinaan diperlukan |
| Penggayaan | CSS3 | — | Tiada pemproses awal |
| Alat pembinaan | Tiada | — | Penyuntingan fail terus |
| Kawalan versi | Git | 2.30+ | Sudah dimulakan |
| Persekitaran pembangunan tempatan | XAMPP / WAMP / LAMP | — | Piawai untuk hos pelajar |

### 2.1 Kebergantungan (Tiada Composer / npm)
- Tiada pakej PHP pihak ketiga
- Tiada perpustakaan JavaScript pihak ketiga
- Tiada rangka kerja CSS
- **Keputusan:** Kekal sifar kebergantungan untuk mengelakkan kerumitan rantaian alat

---

## 3. Struktur Direktori

```
uniVehicleRental/
├── public/                          # Akar web (DocumentRoot Apache)
│   ├── index.php                    # Mengarahkan ke form.php
│   ├── form.php                     # Paparan borang pemohon (menggantikan form.html)
│   ├── form2.php                    # [LAPUK] Paparan borang legasi → disimpan untuk rujukan
│   ├── my_profile.php               # Paparan profil pemohon (menggantikan my_profile.html)
│   ├── assets/
│   │   ├── css/
│   │   │   ├── main.css             # Lembaran gaya utama
│   │   │   └── form.css             # Pengubahsuaian khusus borang
│   │   ├── js/
│   │   │   ├── form-validator.js    # Pengesahan sisi klien
│   │   │   ├── cost-calculator.js   # Enjin pengiraan kos (cermin logik pelayan)
│   │   │   └── form-handler.js      # Pengendali penyerahan borang
│   │   └── images/
│   │       └── profile-default.jpg
│   └── api/                         # Ditempah untuk titik akhir JSON masa depan (tidak digunakan dalam MVP)
├── src/                             # Logik aplikasi (TIDAK boleh diakses web)
│   ├── Config/
│   │   ├── database.php             # Tetapan sambungan pangkalan data
│   │   └── rates.php                # Pemalar kadar rasmi UiTM
│   ├── Controllers/
│   │   ├── RentalFormController.php # Pengawal penyerahan borang
│   │   └── ProfileController.php    # Pengawal paparan profil
│   ├── Models/
│   │   ├── RentalForm.php           # Akses data + logik perniagaan untuk borang sewaan
│   │   ├── User.php                 # Model profil pengguna
│   │   └── Database.php             # Pembungkus PDO / kilang sambungan
│   ├── Services/
│   │   ├── RentalCostCalculator.php # Pengiraan kos (sumber rujukan tunggal)
│   │   └── FormValidator.php        # Peraturan pengesahan sisi pelayan
│   └── Views/
│       ├── rental-form.php          # Templat HTML borang
│       ├── profile.php              # Templat HTML profil
│       └── partials/
│           ├── header.php
│           ├── footer.php
│           └── rate-schedule.php
├── sql/
│   ├── schema.sql                   # Penyata CREATE TABLE
│   └── seed.sql                     # Data ujian pilihan
├── tests/                           # PHPUnit (masa depan)
│   ├── Unit/
│   └── Integration/
├── docs/
│   ├── PRD.md                       # Sudah dicipta
│   ├── ARCHITECTURE.md              # Fail ini
│   ├── ARCHITECTURE-ESSENTIALS.md   # Ringkasan ringan
│   ├── AGENTS.md                    # Peraturan operasi ejen AI
│   └── CLAUDE.md                    # Panduan cepat CLI
├── scripts/
│   ├── setup-db.sh                  # Permulaan pangkalan data
│   └── lint-php.sh                  # Semakan sintaks PHP pilihan
├── .gitignore
├── README.md
└── composer.json                    # Ditempah (tidak diperlukan untuk MVP)
```

---

## 4. Skema Pangkalan Data

### 4.1 Jadual `rental_forms` (Utama)
Menyimpan semua penyerahan borang sewaan (medan yang diisi pemohon dan yang dilengkapkan pegawai).

```sql
CREATE TABLE rental_forms (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reference_no VARCHAR(20) UNIQUE NOT NULL,        -- cth., "BK-2026-00001"

    -- Bahagian A: Pemilihan Kenderaan
    vehicle_type ENUM('Bas', 'Lori') NOT NULL,
    registration_number VARCHAR(20) DEFAULT NULL,

    -- Bahagian B: Butiran Pemohon
    applicant_name VARCHAR(150) NOT NULL,
    position VARCHAR(100) DEFAULT NULL,
    department VARCHAR(150) DEFAULT NULL,
    programme VARCHAR(255) DEFAULT NULL,
    applicant_id VARCHAR(30) NOT NULL,                -- Staf / Pelajar / IC
    contact_phone VARCHAR(20) NOT NULL,

    -- Bahagian C: Jadual Sewaan
    rental_date DATE NOT NULL,
    time_from TIME NOT NULL,
    time_until TIME NOT NULL,
    waiting_place VARCHAR(255) NOT NULL,
    departure_time TIME NOT NULL,
    return_time TIME NOT NULL,
    destination TEXT NOT NULL,

    -- Bahagian D: Input Kos Kegunaan Pejabat
    actual_km INT UNSIGNED DEFAULT NULL,
    actual_hours DECIMAL(6,2) DEFAULT NULL,
    current_diesel_price DECIMAL(6,2) DEFAULT NULL,
    current_petrol_price DECIMAL(6,2) DEFAULT NULL,

    -- Kos Terhitung (pihak berkuasa pelayan)
    rental_cost DECIMAL(10,2) DEFAULT NULL,
    fuel_cost DECIMAL(10,2) DEFAULT NULL,
    maintenance_cost DECIMAL(10,2) DEFAULT NULL,
    grand_total DECIMAL(10,2) DEFAULT NULL,

    -- Kelulusan Kegunaan Pejabat
    applicant_signature_date DATE DEFAULT NULL,
    applicant_notes TEXT DEFAULT NULL,
    officer_signature_date DATE DEFAULT NULL,
    officer_remarks TEXT DEFAULT NULL,
    approval_status ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
    driver_1_name VARCHAR(150) DEFAULT NULL,
    driver_2_name VARCHAR(150) DEFAULT NULL,

    -- Metadata
    submitted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    ip_address VARCHAR(45) DEFAULT NULL,

    INDEX idx_reference (reference_no),
    INDEX idx_applicant_id (applicant_id),
    INDEX idx_rental_date (rental_date),
    INDEX idx_approval_status (approval_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.2 Jadual `users` (Masa Depan — Minimum MVP)
Data profil pada masa ini dikodkan keras dalam `my_profile.php`. Jadual pengguna ditempah untuk integrasi SSO masa depan.

```sql
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    staff_id VARCHAR(30) UNIQUE NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) DEFAULT NULL,
    role ENUM('Applicant', 'Officer', 'Driver', 'Admin') NOT NULL DEFAULT 'Applicant',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 4.3 Strategi Migrasi
- Fail `schema.sql` tunggal boleh dijalankan melalui `mysql < schema.sql`
- Perubahan skema masa depan menggunakan fail `migrations/NNN_description.sql` berurutan
- Tiada ORM — PDO mentah dengan pernyataan terancang

---

## 5. Komponen Sistem

### 5.1 Rajah Komponen
```
┌─────────────────┐         POST         ┌──────────────────────┐
│   Pelayar       │ ───────────────────► │  public/form.php     │
│  (form.js)      │ ◄─────────────────── │  (RentalFormController)│
└─────────────────┘    Respons JSON     └──────────┬───────────┘
                                                    │ memanggil
                                                    ▼
                                         ┌──────────────────────┐
                                         │  RentalCostCalculator │
                                         │  FormValidator         │
                                         └──────────┬───────────┘
                                                    │ memanggil
                                                    ▼
                                         ┌──────────────────────┐
                                         │  RentalForm (Model)    │
                                         │  PDO → MySQL           │
                                         └──────────────────────┘
```

### 5.2 Komponen

| Komponen | Tanggungjawab | Fail |
|----------|---------------|------|
| `Database` | Kilang sambungan PDO | `src/Models/Database.php` |
| `RentalForm` | CRUD untuk jadual rental_forms | `src/Models/RentalForm.php` |
| `RentalCostCalculator` | Logik pengiraan kos tulen | `src/Services/RentalCostCalculator.php` |
| `FormValidator` | Pengesahan input sisi pelayan | `src/Services/FormValidator.php` |
| `RentalFormController` | Mengendalikan penyerahan POST | `src/Controllers/RentalFormController.php` |
| `ProfileController` | Memuatkan paparan profil | `src/Controllers/ProfileController.php` |
| `form-validator.js` | Cermin pengesahan sisi klien | `public/assets/js/form-validator.js` |
| `cost-calculator.js` | Pratonton kos sisi klien | `public/assets/js/cost-calculator.js` |
| `form-handler.js` | Penyerahan + orkestrasi AJAX | `public/assets/js/form-handler.js` |

---

## 6. Laluan API / Titik Akhir

MVP dipaparkan sebelah pelayan, jadi kebanyakan "laluan" adalah titik masuk PHP. Titik akhir AJAX masa depan menggunakan ruang nama `/api/`.

### 6.1 Laluan Halaman (Dipaparkan Sisi Pelayan)

| Laluan | Kaedah | Tujuan | Pengesahan |
|--------|--------|--------|------------|
| `/` atau `/index.php` | GET | Mengarahkan ke `/form.php` | Tiada |
| `/form.php` | GET | Paparkan borang sewaan | Tiada |
| `/form.php` | POST | Hantar borang sewaan | Tiada |
| `/my_profile.php` | GET | Paparkan profil pengguna | Tiada |

### 6.2 Laluan API (JSON — Masa Depan)

| Laluan | Kaedah | Tujuan | Pengesahan |
|--------|--------|--------|------------|
| `/api/rental-forms` | POST | Hantar borang sewaan (JSON) | Tiada (MVP) |
| `/api/rental-forms/{id}` | GET | Ambil satu borang | Pegawai (masa depan) |
| `/api/rental-forms/{id}/approve` | PATCH | Lulus/tolak | Pegawai (masa depan) |

### 6.3 Kontrak Permintaan/Respons (POST `/form.php`)
**Permintaan:** Data borang `application/x-www-form-urlencoded`
**Respons:** Halaman HTML (lalai) ATAU JSON jika `Accept: application/json` ATAU jika ada parameter pertanyaan `?format=json`

```json
// Kejayaan
{
  "success": true,
  "reference_no": "BK-2026-00001",
  "costs": {
    "rental_cost": "1500.00",
    "fuel_cost": "205.00",
    "maintenance_cost": "300.00",
    "grand_total": "2005.00"
  }
}

// Kegagalan
{
  "success": false,
  "errors": {
    "namaPemohon": "Wajib",
    "tarikhSewaan": "Mestilah tarikh masa hadapan"
  }
}
```

---

## 7. Peraturan Pengiraan Kos (Sumber Rujukan Tunggal)

Ditakrifkan dalam `src/Config/rates.php` dan digunakan oleh kedua-dua `RentalCostCalculator` (PHP) dan `cost-calculator.js` (cermin JS).

| Pemalar | Nilai | Catatan |
|---------|-------|---------|
| `HOURLY_RENTAL_RATE` | 50.00 | RM sejam |
| `MAINTENANCE_BASE` | 200.00 | Setiap perjalanan |
| `MAINTENANCE_DAY_2_TO_4` | 100.00 | Sehari, hari ke-2 hingga ke-4 |
| `MAINTENANCE_DAY_5_PLUS` | 50.00 | Sehari, hari ke-5+ |
| `FUEL_CONSUMPTION_KM_PER_LITRE` | 8 | Kecekapan diesel/petrol |
| `BANK_ACCOUNT_NUMBER` | "1217701000549322" | Bank Islam |

**Formula:**
```
rental_hours        = (time_until − time_from) dalam jam, dibundarkan KE ATAS kepada 0.5 terdekat
rental_cost         = rental_hours × HOURLY_RENTAL_RATE
fuel_cost           = (current_diesel_price × actual_km) / FUEL_CONSUMPTION_KM_PER_LITRE
maintenance_cost    = MAINTENANCE_BASE
                    + (min(rental_days, 4) − 1) × MAINTENANCE_DAY_2_TO_4   jika rental_days ≥ 2
                    + max(rental_days − 4, 0) × MAINTENANCE_DAY_5_PLUS     jika rental_days ≥ 5
grand_total         = rental_cost + fuel_cost + maintenance_cost
```

---

## 8. Integrasi Pihak Ketiga

Tiada dalam MVP. Masa depan:
- **SSO UiTM** (SAML / OAuth2) — untuk pengesahan pengguna
- **Bank Islam FPX** — untuk pembayaran dalam talian (menggantikan pemindahan manual)
- **Gerbang SMS** — untuk pemberitahuan pemandu

---

## 9. Konfigurasi Persekitaran

### 9.1 Fail Konfigurasi
- `src/Config/database.php` — Kelayakan pangkalan data
- `.env` (tidak dikomit) — Override persekitaran
- `src/Config/rates.php` — Konfigurasi bukan rahsia

### 9.2 Pembolehubah Persekitaran (Dicadangkan)

| Var | Contoh | Tujuan |
|-----|--------|--------|
| `DB_HOST` | `localhost` | Hos MySQL |
| `DB_PORT` | `3306` | Port MySQL |
| `DB_NAME` | `uitm_vehicle_rental` | Nama pangkalan data |
| `DB_USER` | `root` | Nama pengguna pangkalan data |
| `DB_PASS` | `` | Kata laluan pangkalan data |
| `APP_ENV` | `development` | `development` / `production` |
| `APP_DEBUG` | `true` | Tunjukkan ralat |
| `APP_URL` | `http://localhost/uniVehicleRental/public` | URL asas |

### 9.3 Pembangunan Tempatan (XAMPP)
1. Letakkan projek dalam `C:\xampp\htdocs\uniVehicleRental\`
2. Mulakan Apache + MySQL melalui panel kawalan XAMPP
3. Import `sql/schema.sql` melalui phpMyAdmin
4. Lawati `http://localhost/uniVehicleRental/public/form.php`

---

## 10. Seni Bina Keselamatan

### 10.1 Pengesahan Input
- Pengesahan sisi klien dalam JS (UX sahaja, bukan keselamatan)
- Pengesahan sisi pelayan **berwibawa** dalam `FormValidator` (gred PDPA)
- Semua input mempunyai kekangan `maxlength`, `min`, `max` yang jelas

### 10.2 Pencegahan Suntikan SQL
- Semua pertanyaan melalui pernyataan terancang PDO (`bindValue`, tiada cantasan rentetan)
- Tiada SQL mentah kecuali dalam `schema.sql` (admin sahaja)

### 10.3 Pencegahan XSS
- Semua output dilepaskan melalui `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')`
- Fungsi pembantu `e()` dalam paparan

### 10.4 Perlindungan CSRF (Masa Depan)
- Token CSRF setiap sesi dalam borang
- Disahkan pada POST

### 10.5 Pengendalian PII (PDPA 2010)
- Nombor IC dan nombor telefon disimpan sebagaimana adanya (tiada pencincangan) — diperlukan untuk semakan pegawai
- Sandaran pangkalan data disulitkan pada rehat (kebimbangan operasi)
- Tiada PII dalam log

### 10.6 Had Kadar (Masa Depan)
- 10 penyerahan / IP / jam
- Dicincang melalui Redis atau sandaran berasaskan fail

---

## 11. Strategi Pengendalian Ralat

### 11.1 Kategori Ralat
| Kategori | HTTP | Mesej Hadapan Pengguna |
|----------|------|------------------------|
| Ralat pengesahan | 422 | Ralat dalam talian aras medan |
| Ralat pangkalan data | 500 | "Sistem sedang sibuk. Sila cuba sebentar lagi." (generik) |
| Tidak dijumpai | 404 | "Halaman tidak dijumpai" |
| Tidak dibenarkan | 401 | "Sila log masuk" (masa depan) |

### 11.2 Pengelogan
- Ralat PHP → `/var/log/php_errors.log` (aras pelayan)
- Ralat aplikasi → `logs/app-YYYY-MM-DD.log`
- Jangan sekali-kali log PII

---

## 12. Seni Bina Penggunaan (MVP)

```
[Pelayar]
   ↓ HTTPS
[Apache 2.4 + PHP 8.1 mod_php]
   ↓
[MySQL 8.0]  ← soket tempatan
```

Penggunaan pelayan tunggal. Tiada pengimbang beban, tiada CDN, tiada baris gilir mesej.

---

## 13. Strategi Pengujian

### 13.1 Pengujian Manual (Semasa)
- Ujian asap manual dalam pelayar selepas setiap perubahan
- Pemeriksaan phpMyAdmin baris yang dimasukkan

### 13.2 Pengujian Automatik (Masa Depan)
- **PHPUnit** untuk `RentalCostCalculator`, `FormValidator`
- Sasaran liputan: 80% pada lapisan perkhidmatan
- **Playwright** untuk aliran penyerahan borang hujung-ke-hujung

---

## 14. Belanjawan Prestasi

| Metrik | Belanjawan |
|--------|------------|
| Jumlah berat halaman | < 200 KB |
| Permintaan HTTP setiap halaman | < 10 |
| Masa untuk Interaktif | < 2s pada 3G |
| Respons pelayan (POST) | < 500ms |
| Masa pertanyaan pangkalan data | < 100ms |

---

## 15. Risiko & Mitigasi

| Risiko | Impak | Mitigasi |
|--------|-------|----------|
| Perubahan harga diesel | Kos tidak tepat | Konfigurasi kadar berpusat; admin boleh kemas kini tanpa perubahan kod |
| Penyerahan berbilang untuk tarikh sama | Tempahan berganda | Di luar skop MVP; masa depan: semakan konflik kalendar |
| Keserasian pelayar (IE11) | UI rosak | Keputusan jelas: tidak disokong |
| Kelayakan dikodkan keras dalam `process_form.php` | Keselamatan | Refaktor kepada `.env` dalam struktur baharu |
| Tiada sandaran | Kehilangan data | Dokumentasi cron mysqldump dalam buku panduan operasi |

---

## 16. Pelan Migrasi (dari kod semasa → struktur baharu)

| Langkah | Tindakan | Risiko |
|---------|----------|--------|
| 1 | Cipta struktur direktori baharu | Rendah |
| 2 | Alihkan fail sedia ada ke `public/` | Rendah |
| 3 | Ekstrak pengiraan kos ke dalam `RentalCostCalculator` | Sederhana — mesti memadankan hasil JS sedia ada |
| 4 | Gantikan pendua `process_form.php` / `process_form2.php` dengan pengawal tunggal | Sederhana |
| 5 | Kemaskini HTML borang kepada `form.php` (templat PHP) | Rendah |
| 6 | Uji hujung-ke-hujung dengan data ujian sedia ada | Rendah |
| 7 | Buang fail legasi (`form.html`, `form2.html`, `script.js`, `script2.js`, `style2.css`) | Rendah |

---

**Tamat ARCHITECTURE.md**