# Seni Bina Teknikal

> Sistem Borang Dalam Talian Sewaan Kenderaan Rasmi UiTM (Borang BPKen. PPII/06)

---

## 1. Gambaran Keseluruhan

Aplikasi web **PHP + MySQL + Vanilla JS + CSS3** dengan struktur MVC ringkas. Tiada kebergantungan luar (zero-dependency).

---

## 2. Tindanan

| Teknologi | Versi |
|-----------|-------|
| PHP | 8.1+ (keserasian 7.4 boleh diterima) |
| MySQL | 8.0 |
| JavaScript | ES6+ |
| CSS | CSS3 |
| Web Server | Apache (XAMPP) atau PHP built-in |

---

## 3. Struktur Projek

```
uniVehicleRental/
├── public/           # Akar web (titik masuk + aset)
│   ├── form.php      # Titik masuk borang
│   ├── my_profile.php # Titik masuk profil
│   ├── index.php     # Redirect ke form.php
│   ├── 404.php       # Halaman kesilapan 404
│   ├── terms.php     # Syarat dan perkhidmatan
│   ├── about.php     # Tentang kami
│   ├── blog.php      # Blog
│   ├── api/          # Endpoint API (masa depan)
│   └── assets/       # CSS, JS, imej
│       ├── css/
│       │   ├── main.css
│       │   └── form.css
│       ├── js/
│       │   ├── cost-calculator.js
│       │   ├── form-validator.js
│       │   └── form-handler.js
│       └── images/
├── src/              # Logik aplikasi (TIDAK boleh diakses web)
│   ├── Config/
│   │   ├── bootstrap.php
│   │   ├── database.php
│   │   └── rates.php
│   ├── Controllers/
│   │   ├── RentalFormController.php
│   │   └── ProfileController.php
│   ├── Models/
│   │   ├── Database.php
│   │   ├── RentalForm.php
│   │   └── User.php
│   ├── Services/
│   │   ├── FormValidator.php
│   │   └── RentalCostCalculator.php
│   └── Views/
│       ├── rental-form.php
│       ├── profile.php
│       ├── 404.php
│       ├── terms.php
│       ├── about.php
│       ├── blog.php
│       └── partials/
│           ├── header.php
│           ├── footer.php
│           └── rate-schedule.php
├── sql/              # Skrip skema + seed
│   ├── schema.sql
│   └── seed.sql
├── docs/             # Dokumentasi
│   ├── PRD.md
│   ├── ARCHITECTURE.md
│   ├── ARCHITECTURE-ESSENTIALS.md
│   └── AGENTS.md
├── tests/            # PHPUnit
├── scripts/          # Pembantu persediaan + lint
├── vendor/           # Composer dependencies
└── composer.json
```

---

## 4. Skema Pangkalan Data

### 4.1 `rental_forms`

| Lajur | Jenis | Keterangan |
|-------|-------|------------|
| `id` | INT UNSIGNED AUTO_INCREMENT | PK |
| `reference_no` | VARCHAR(20) UNIQUE | Format: BK-YYYY-NNNNN |
| `vehicle_type` | ENUM('Bas','Lori') | Jenis kenderaan |
| `registration_number` | VARCHAR(20) | No. pendaftaran |
| `applicant_name` | VARCHAR(150) | Nama pemohon |
| `position` | VARCHAR(100) | Jawatan |
| `department` | VARCHAR(150) | Bahagian |
| `programme` | VARCHAR(255) | Program / aktiviti |
| `applicant_id` | VARCHAR(30) | No. pekerja/pelajar |
| `contact_phone` | VARCHAR(20) | No. telefon |
| `rental_date` | DATE | Tarikh sewaan |
| `time_from` | TIME | Masa mula |
| `time_until` | TIME | Masa tamat |
| `waiting_place` | VARCHAR(255) | Tempat menunggu |
| `departure_time` | TIME | Masa bertolak |
| `return_time` | TIME | Masa balik |
| `destination` | TEXT | Destinasi |
| `actual_km` | INT UNSIGNED | Jarak sebenar |
| `actual_hours` | DECIMAL(6,2) | Jam sebenar |
| `current_diesel_price` | DECIMAL(6,2) | Harga diesel |
| `current_petrol_price` | DECIMAL(6,2) | Harga petrol |
| `rental_cost` | DECIMAL(10,2) | Kos penyewaan |
| `fuel_cost` | DECIMAL(10,2) | Kos bahan api |
| `maintenance_cost` | DECIMAL(10,2) | Kos penyelenggaraan |
| `grand_total` | DECIMAL(10,2) | Jumlah keseluruhan |
| `applicant_signature_date` | DATE | Tarikh tandatangan |
| `applicant_notes` | TEXT | Nota pemohon |
| `officer_signature_date` | DATE | Tarikh kelulusan |
| `officer_remarks` | TEXT | Ulasan pejabat |
| `approval_status` | ENUM('Pending','Approved','Rejected') | Status kelulusan |
| `driver_1_name` | VARCHAR(150) | Nama pemandu 1 |
| `driver_2_name` | VARCHAR(150) | Nama pemandu 2 |
| `submitted_at` | DATETIME | Masa hantaran |
| `updated_at` | DATETIME | Masa kemas kini |
| `ip_address` | VARCHAR(45) | IP pemohon |

### 4.2 `users`

| Lajur | Jenis | Keterangan |
|-------|-------|------------|
| `id` | INT UNSIGNED AUTO_INCREMENT | PK |
| `staff_id` | VARCHAR(30) UNIQUE | No. staf |
| `full_name` | VARCHAR(150) | Nama penuh |
| `email` | VARCHAR(150) | E-mel |
| `role` | ENUM('Applicant','Officer','Driver','Admin') | Peranan |
| `created_at` | DATETIME | Masa penciptaan |

---

## 5. Komponen

### 5.1 Model
- **`Database`** — PDO singleton, koneksi ke MySQL
- **`RentalForm`** — DAO untuk jadual `rental_forms`, generates reference number
- **`User`** — Reserved untuk SSO masa depan

### 5.2 Service
- **`FormValidator`** — Pengesahan sisi server (otoritatif)
- **`RentalCostCalculator`** — Pengiraan kos mengikut kadar rasmi

### 5.3 Controller
- **`RentalFormController`** — GET (papar borang) + POST (proses hantaran)
- **`ProfileController`** — Papar profil pemohon

### 5.4 View
- **`rental-form.php`** — Templat borang utama
- **`profile.php`** — Templat profil
- **`partials/header.php`** — `<head>` + navigasi
- **`partials/footer.php`** — Kaki halaman + penutup
- **`partials/rate-schedule.php`** — Jadual kadar rasmi

---

## 6. Aliran Data

### 6.1 Aliran Hantaran Borang

```
Pemohon → form.php (GET) → rental-form.php (templat)
    ↓ (POST)
RentalFormController::submit()
    ↓
FormValidator::validate() → {valid, errors}
    ↓ (jika sah)
RentalCostCalculator::calculate() → {rental_cost, fuel_cost, maintenance_cost, grand_total}
    ↓
RentalForm::create() → reference_no
    ↓
Jawapan: JSON (AJAX) atau semula borang dengan mesej kejayaan
```

### 6.2 Aliran Profil

```
Pemohon → my_profile.php (GET) → ProfileController::show()
    ↓
ProfileController::resolveCurrentUser() → {staff_id, full_name, email, class_group}
    ↓
profile.php (templat)
```

---

## 7. Pengiraan Kos — Formula Rasmi

### 7.1 Sewaan
```
rental_hours = ceil(actual_hours × 2) / 2
rental_cost = rental_hours × HOURLY_RENTAL_RATE (RM 50.00)
```

### 7.2 Penyelenggaraan
```
maintenance_cost = MAINTENANCE_BASE (RM 200.00)
if days >= 2:
    maintenance_cost += (min(days, 4) - 1) × MAINTENANCE_DAY_2_TO_4 (RM 100.00)
if days >= 5:
    maintenance_cost += (days - 4) × MAINTENANCE_DAY_5_PLUS (RM 50.00)
```

### 7.3 Bahan Api
```
fuel_cost = (diesel_price × actual_km) / FUEL_CONSUMPTION_KM_PER_LITRE (8)
```

### 7.4 Contoh Kerja
```
Input: 30 jam, 800 km, RM 2.05/liter, 2 hari
rental_cost      = 30 × 50.00           = RM 1,500.00
maintenance_cost = 200 + 100            = RM 300.00   (2 hari)
fuel_cost        = (800 × 2.05) / 8    = RM 205.00
grand_total      = 1500 + 300 + 205     = RM 2,005.00
```

---

## 8. Keselamatan

### 8.1 Prinsip
- **Tiada SQL injection** — semua query menggunakan pernyataan terancang (prepared statements)
- **Tiada XSS** — semua output melalui `htmlspecialchars()`
- **Tiada `$_POST` mentah** — semua input disahkan dan disanitasi
- **IP address** — dicap dari sisi server, bukan dari klien

### 8.2 Pengesahan
- **Sisi klien** — `form-validator.js` untuk UX sahaja
- **Sisi server** — `FormValidator.php` adalah otoritatif
- **Kedua-dua** — harus mematuhi peraturan yang sama

---

## 9. API (Masa Depan)

### 9.1 Endpoint yang Dirancang
| Endpoint | Kaedah | Fungsi |
|----------|--------|--------|
| `/api/forms` | GET | Senarai permohonan |
| `/api/forms/{id}` | GET | Butiran permohonan |
| `/api/forms` | POST | Hantar permohonan baru |
| `/api/forms/{id}` | PATCH | Kemas kini status |

---

## 10. SEO & Aksesibiliti

### 10.1 Meta
- Setiap halaman mempunyai `<title>` dan `<meta description>` yang unik
- `canonical` tag pada setiap halaman
- `lang="ms"` pada elemen `<html>`
- `viewport` meta untuk responsif

### 10.2 Aksesibiliti
- WCAG 2.1 AA compliance
- `aria-label`, `aria-describedby`, `aria-live` pada elemen interaktif
- `role="alert"` dan `role="status"` pada mesej
- Fokus terurus pada ralat pengesahan
- `skip to content` link

### 10.3 `llms.txt`
- Fail di akar untuk agen AI moden

---

## 11. Pengesahan & Ujian

### 11.1 Ujian Asap Manual
1. Buka `form.php` — sahkan halaman dipaparkan tanpa ralat PHP
2. Hantar borang kosong — sahkan mesej pengesahan muncul
3. Isi semua medan wajib — sahkan mesej kejayaan
4. Buka phpMyAdmin — sahkan baris baharu wujud dalam `rental_forms`
5. Sahkan pengiraan kos memadankan contoh kerja: **RM 2,005.00**

### 11.2 PHPUnit
- `tests/Unit/FormValidatorTest.php`
- `tests/Unit/RentalCostCalculatorTest.php`

---

## 12. Pindai Migrasi

Fail legasi (`form.html`, `form2.html`, `script.js`, `script2.js`, `style2.css`, `process_form.php`, `process_form2.php`) wujud sebagai rujukan. Pemindahan ke struktur MVC akan dilakukan apabila langkah migrasi diluluskan.

---

**Bahagian Pengurusan Kenderaan, PPII, Universiti Teknologi MARA (UiTM)**
