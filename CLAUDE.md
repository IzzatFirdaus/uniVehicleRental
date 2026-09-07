# CLAUDE.md
## Panduan Pantas CLI untuk Alat LLM

**Versi Dokumen:** 1.0
**Tarikh Kemaskini:** 2026-09-08

> **Gunakan fail ini** apabila anda perlu menjalankan perintah shell, mencari laluan, atau menggunakan alat build/test/lint dalam repositori ini.

---

## 1. Projek Sekilas Pandang

| Item | Nilai |
|------|-------|
| **Nama projek** | UniVehicleRental |
| **Tujuan** | Borang Dalam Talian Sewaan Kenderaan Rasmi UiTM (Borang BPKen. PPII/06) |
| **Tindanan** | PHP 8.1 + MySQL 8.0 + Vanilla JS + CSS3 (sifar kebergantungan) |
| **Persekitaran pembangunan tempatan** | XAMPP (Windows) |
| **Akar repositori (Windows)** | `d:\Projects\uniVehicleRental` |
| **Akar web** | `d:\Projects\uniVehicleRental\public` (apabila diakses melalui XAMPP) |

---

## 2. Alias Laluan & Peta Repositori

> Catatan: Projek ini belum mempunyai autoloader Composer atau alias build. Laluan di bawah adalah relatif sistem fail ke akar repositori.

| Alias / Laluan | Peta Ke | Tujuan |
|----------------|---------|--------|
| `@public` | `public/` | Titik masuk boleh diakses web |
| `@assets` | `public/assets/` | CSS, JS, imej |
| `@js` | `public/assets/js/` | Modul JavaScript |
| `@css` | `public/assets/css/` | Lembaran gaya |
| `@src` | `src/` | Logik aplikasi (TIDAK boleh diakses web) |
| `@config` | `src/Config/` | Kelayakan DB + pemalar kadar |
| `@controllers` | `src/Controllers/` | Pengendali titik masuk HTTP |
| `@models` | `src/Models/` | Objek akses data |
| `@services` | `src/Services/` | Logik perniagaan (pengesahan, pengira kos) |
| `@views` | `src/Views/` | Templat HTML |
| `@sql` | `sql/` | Skrip skema + seed |
| `@docs` | `docs/` | PRD, Seni Bina, Ejen, Claude |
| `@tests` | `tests/` | PHPUnit + Playwright (masa depan) |
| `@scripts` | `scripts/` | Pembantu persediaan + lint |

### 2.1 Fail Utama

| Tujuan | Laluan |
|--------|--------|
| Titik masuk borang | `public/form.php` |
| Titik masuk profil | `public/my_profile.php` |
| Pengiraan kos (berwibawa) | `src/Services/RentalCostCalculator.php` |
| Peraturan pengesahan | `src/Services/FormValidator.php` |
| Pemalar kadar | `src/Config/rates.php` |
| Sambungan DB | `src/Models/Database.php` |
| Skema | `sql/schema.sql` |
| PRD | `docs/PRD.md` |
| Seni bina penuh | `docs/ARCHITECTURE.md` |
| Ringkasan seni bina | `docs/ARCHITECTURE-ESSENTIALS.md` |
| Peraturan ejen | `docs/AGENTS.md` |
| Fail ini | `docs/CLAUDE.md` |

---

## 3. Pembangunan Tempatan (XAMPP pada Windows)

### 3.1 Persediaan Sekali

```powershell
# 1. Pasang XAMPP (jika belum)
#    Laluan pasang lalai: C:\xampp

# 2. Letakkan projek dalam htdocs (jika belum)
#    Projek berada di: d:\Projects\uniVehicleRental
#    XAMPP menghidangkan: C:\xampp\htdocs\
#    Sama ada symlink atau pindahkan projek di bawah htdocs.

# 3. Mulakan Apache + MySQL melalui panel kawalan XAMPP, ATAU:
& "C:\xampp\xampp_start.exe"

# 4. Cipta pangkalan data dan import skema
& "C:\xampp\mysql\bin\mysql.exe" -u root < "d:\Projects\uniVehicleRental\sql\schema.sql"

# ATAU gunakan phpMyAdmin: http://localhost/phpmyadmin
#    → Import → Pilih Fail → sql/schema.sql → Go
```

### 3.2 Perintah Pembangunan Harian

```powershell
# Buka projek dalam VS Code
code d:\Projects\uniVehicleRental

# Jalankan pelayan built-in PHP (alternatif kepada XAMPP Apache)
cd d:\Projects\uniVehicleRental\public
php -S localhost:8000

# Akses aplikasi
# http://localhost:8000/form.php          (pelayan built-in PHP)
# http://localhost/uniVehicleRental/public/form.php  (XAMPP Apache)
```

---

## 4. Perintah Biasa

### 4.1 Sintaks / Lint

```powershell
# Semakan sintaks PHP (fail tunggal)
php -l "d:\Projects\uniVehicleRental\public\form.php"

# Semakan sintaks PHP (seluruh projek — PowerShell)
Get-ChildItem -Path "d:\Projects\uniVehicleRental" -Recurse -Filter "*.php" | ForEach-Object {
    $result = php -l $_.FullName 2>&1
    if ($LASTEXITCODE -ne 0) { Write-Host "❌ $($_.FullName)" -ForegroundColor Red }
    else                       { Write-Host "✅ $($_.FullName)" -ForegroundColor Green }
}

# Semakan sintaks JavaScript (Node diperlukan)
node --check "d:\Projects\uniVehicleRental\public\assets\js\form-handler.js"

# Sahkan CSS (pilihan — memerlukan w3c-css-validator atau stylelint; tidak dikonfigurasikan dalam MVP)
```

### 4.2 Pangkalan Data

```powershell
# Buka CLI MySQL
& "C:\xampp\mysql\bin\mysql.exe" -u root

# Tunjukkan semua pangkalan data
SHOW DATABASES;

# Tukar kepada DB projek (apabila hadir)
USE uitm_vehicle_rental;

# Senaraikan jadual
SHOW TABLES;

# Perihal rental_forms
DESCRIBE rental_forms;

# Buang skema semasa (sokongan)
& "C:\xampp\mysql\bin\mysqldump.exe" -u root uitm_vehicle_rental > "d:\Projects\uniVehicleRental\sql\backup_$(Get-Date -Format 'yyyyMMdd').sql"

# Import semula skema (MEMUSNAHKAN — jatuh & cipta semula)
& "C:\xampp\mysql\bin\mysql.exe" -u root < "d:\Projects\uniVehicleRental\sql\schema.sql"
```

### 4.3 Git

```powershell
cd d:\Projects\uniVehicleRental

git status
git add .
git commit -m "feat: tambah perkhidmatan pengira kos"
git log --oneline -10
```

---

## 5. Pengujian (Masa Depan)

> Ujian asap manual adalah piawai semasa. Perintah ujian automatik ditempah untuk v2.

```powershell
# PHPUnit (apabila dikonfigurasikan)
vendor/bin/phpunit

# Playwright (apabila dikonfigurasikan)
npx playwright test
```

Senarai semak ujian asap manual (jalankan selepas setiap perubahan UI atau pengawal):
1. Buka `form.php` — sahkan halaman dipaparkan tanpa ralat PHP
2. Hantar borang kosong — sahkan mesej pengesahan muncul
3. Isi semua medan wajib dengan data sah — sahkan mesej kejayaan
4. Buka phpMyAdmin — sahkan baris baharu wujud dalam `rental_forms`
5. Sahkan pengiraan kos memadankan contoh kerja `docs/ARCHITECTURE.md` §7: RM 2,005.00

---

## 6. Penyelesaian Masalah

| Simptom | Punca Mungkin | Pembaikan |
|---------|---------------|-----------|
| `Connection refused` pada DB | MySQL tidak berjalan | Mulakan MySQL melalui panel kawalan XAMPP |
| `Class 'PDO' not found` | Sambungan PHP hilang | Dayakan `extension=pdo_mysql` dalam `php.ini` |
| Borang dihantar tetapi tiada baris DB | `Database::getConnection()` mengembalikan null | Semak kelayakan `Config/database.php` |
| 404 pada `/form.php` | Projek tidak di bawah htdocs / DocumentRoot salah | Pindahkan projek ke `C:\xampp\htdocs\uniVehicleRental\` |
| Halaman dimuatkan tetapi gaya hilang | Laluan CSS salah | Sahkan `<link href="assets/css/main.css">` — relatif kepada `public/` |
| Amaran `headers already sent` | Output PHP sebelum panggilan `header()` | Pastikan tiada `echo` sebelum redirect / `Content-Type` ditetapkan |
| Unikod (Melayu) dipaparkan sebagai `???` | Kolasi DB salah | Sahkan lajur ialah `utf8mb4_unicode_ci` |
| Pengira kos mengembalikan RM 0 | Input formula sifar atau null | Semak `rental_date`, `time_from`, `time_until` diisi |

---

## 7. Rujukan Pantas: Contoh Kerja Kos

Input:
- Tarikh sewaan: 2026-09-08
- Masa dari: 08:00
- Masa hingga: 14:00 (hari berikutnya diandaikan)
- Jam sebenar: 30
- KM sebenar: 800
- Harga diesel: RM 2.05

Pengiraan:
```
rental_hours     = 30
rental_cost      = 30 × 50.00           = RM 1,500.00
maintenance_cost = 200 + 100            = RM 300.00   (2 hari: asas + 1 × hari-2-hingga-4)
fuel_cost        = (800 × 2.05) / 8     = RM 205.00
grand_total      = 1500 + 300 + 205     = RM 2,005.00
```

Output dijangka: **RM 2,005.00** — mesti memadankan dalam kedua-dua pelaksanaan PHP dan JS.

---

## 8. Pembolehubah Persekitaran

> Dalam MVP, env var dibaca melalui `getenv()` dengan sandaran kepada `Config/database.php`. Fail `.env` adalah **pilihan**.

```ini
# .env (TIDAK dikomit — sudah dalam .gitignore)
DB_HOST=localhost
DB_PORT=3306
DB_NAME=uitm_vehicle_rental
DB_USER=root
DB_PASS=
APP_ENV=development
APP_DEBUG=true
APP_URL=http://localhost/uniVehicleRental/public
```

---

## 9. Perintah Larangan

Perintah ini berisiko dan TIDAK BOLEH dijalankan tanpa pengesahan pengguna yang jelas:

```powershell
# ❌ MEMUSNAHKAN — menjatuhkan keseluruhan pangkalan data
& "C:\xampp\mysql\bin\mysql.exe" -u root -e "DROP DATABASE uitm_vehicle_rental;"

# ❌ Force-push ke cawangan kongsi
git push --force origin main

# ❌ Padam fail legasi (migrasi mestilah jelas)
Remove-Item "d:\Projects\uniVehicleRental\form.html"

# ❌ Jalankan composer install tanpa kelulusan jelas
composer install

# ❌ npm init / pasang sebarang pakej
npm init
npm install
```

---

**Tamat CLAUDE.md**

<!-- antislop:start -->
## antislop
For UI, copy, people, mobile layout, or code comments work, load the antislop skill for the task:
- Core filter, always on: `antislop`
- UI / visual: `antislop-ui`
- Copy & text: `antislop-copywriting`
- People: `antislop-human`
- Mobile / responsive: `antislop-layoutmobile`
- Code comments: `antislop-code`
Before starting, ask the user when antislop applies: during the work, or after it is done.
<!-- antislop:end -->
