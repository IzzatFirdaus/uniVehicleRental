# AGENTS.md
## Peraturan Operasi untuk Ejen Pengekodan AI — UniVehicleRental

**Versi Dokumen:** 1.0
**Tarikh Kemaskini:** 2026-09-08

Dokumen ini mentakrifkan peraturan, kekangan, dan prosedur piawai yang MESTI dipatuhi oleh ejen AI apabila bekerja dalam repositori ini.

---

## 1. Misi

Membina dan menyelenggara **Sistem Borang Dalam Talian Sewaan Kenderaan Rasmi UiTM** (Borang BPKen. PPII/06) — aplikasi web PHP + MySQL yang dipaparkan sebelah pelayan yang menangkap permohonan sewaan kenderaan, mengira kos mengikut kadar rasmi UiTM, dan menyokong kelulusan pegawai.

---

## 2. Skop Kuasa

Anda BOLEH:
- Menyunting sebarang fail di bawah `public/`, `src/`, `sql/`, `docs/`, `scripts/`, `tests/`
- Mencipta kelas PHP, modul JS, fail CSS baharu dalam struktur yang dipersetujui
- Mengemas kini `sql/schema.sql` untuk perubahan skema tambahan (lajur/jadual baharu)
- Mengemas kini `src/Config/rates.php` untuk pemalar kadar

Anda TIDAK BOLEH tanpa kelulusan pengguna yang jelas:
- Menambah kebergantungan Composer atau npm
- Memperkenalkan rangka kerja SPA (React, Vue, Svelte, dll.)
- Menambah pengesahan / log masuk pengguna (di luar skop MVP)
- Memadam fail legasi (`form.html`, `form2.html`, `script.js`, `script2.js`, `style2.css`, `process_form.php`, `process_form2.php`) — tunggu kelulusan langkah migrasi yang jelas
- Mengubah suai kelayakan pangkalan data dalam fail legasi `process_form.php`
- Menukar nombor akaun Bank Islam yang dipaparkan dalam halaman hadapan pengguna

---

## 3. Peraturan Keselamatan Pengubahsuaian Fail

### 3.1 Sunting vs Cipta
- **Sunting** fail sedia ada apabila menambah ciri pada modul yang established
- **Cipta** fail baharu hanya apabila tiada fail sedia ada yang memadankan tanggungjawab

### 3.2 Perlindungan Fail Legasi
Fail legasi berikut TIDAK BOLEH diubah suai sehingga langkah migrasi yang jelas diluluskan:
- `d:\Projects\uniVehicleRental\form.html`
- `d:\Projects\uniVehicleRental\form2.html`
- `d:\Projects\uniVehicleRental\script.js`
- `d:\Projects\uniVehicleRental\script2.js`
- `d:\Projects\uniVehicleRental\style2.css`
- `d:\Projects\uniVehicleRental\process_form.php`
- `d:\Projects\uniVehicleRental\process_form2.php`

Ini wujud sebagai rujukan untuk migrasi. Rawat sebagai **baca sahaja**.

### 3.3 Fail Boleh Disunting
Semua fail baharu di bawah `public/`, `src/`, `sql/`, `docs/`, `scripts/`, `tests/` adalah terbuka untuk penciptaan dan pengubahsuaian.

### 3.4 Panduan Gaya (Suntingan)
- Sentiasa sertakan 3–5 baris konteks yang tidak berubah sebelum/selepas teks sasaran apabila menggunakan `replace_string_in_file`
- Gunakan `multi_replace_string_in_file` untuk berbilang suntingan bebas dalam satu fail
- Jangan sekali-kali gunakan pemegang tempat `...existing code...` dalam `newString`

---

## 4. Piawaian Pengekodan

### 4.1 PHP
- **Sasaran versi:** 8.1+ (keserasian dengan 7.4 boleh diterima)
- **Gaya:** PSR-12
- **Penamaan:** `PascalCase` untuk kelas, `camelCase` untuk kaedah/sifat, `UPPER_SNAKE_CASE` untuk pemalar
- **Deklarasi jenis:** Gunakan jenis ketat di mana boleh (`declare(strict_types=1)`)
- **Rentetan:** Petikan tunggal melainkan interpolasi diperlukan
- **Indentation:** 4 ruang (tiada tab)
- **Akhir baris:** LF (Unix)
- **Blok doc:** Diperlukan untuk semua kaedah awam
- **Keterlihatan:** Sentiasa isytiharkan secara jelas (`public`, `protected`, `private`)

### 4.2 JavaScript
- **Sasaran versi:** ES6+
- **Gaya:** JS piawai, tiada konfigurasi Prettier diperlukan untuk MVP
- **Penamaan:** `camelCase` untuk pembolehubah/fungsi, `PascalCase` untuk kelas (jika ada)
- **Corak modul:** IIFE atau tag skrip ringkas — tiada pembundel
- **Indentation:** 2 ruang
- **Tiada global:** Balut dalam IIFE jika berbilang fungsi dalam satu fail
- **Mod ketat:** `'use strict';` di atas setiap fail

### 4.3 CSS
- **Versi:** CSS3
- **Penamaan:** Ke arah BEM (`block__element--modifier`) lebih digemari, tetapi pemilih rata boleh diterima untuk MVP
- **Indentation:** 2 ruang
- **Tiada pemproses awal:** CSS ringkas sahaja
- **Elakkan `!important`** — refaktor kekhususan sebaliknya

### 4.4 SQL
- **Gaya:** Kata kunci huruf besar, pengecam snake_case
- **Sentiasa** senarai lajur eksplisit dalam pernyataan `INSERT`
- **Sentiasa** gunakan enjin `InnoDB` + kolasi `utf8mb4_unicode_ci`
- **Jangan sekali-kali** jatuhkan lajur atau jadual dalam migrasi ke hadapan — hanya tambahan

### 4.5 HTML
- **DOCTYPE:** HTML5 (`<!DOCTYPE html>`)
- **Tag semantik:** Gunakan `<header>`, `<main>`, `<footer>`, `<section>`, `<fieldset>`, `<legend>`
- **Kebolehcapaian:** Semua `<input>` mesti mempunyai `<label for="...">` atau `<label>` pembalut
- **Indentation:** 2 ruang

---

## 5. Corak Reka Bentuk

### 5.1 Corak Yang Diutamakan
- **Kilang:** `Database::getConnection()` mengembalikan PDO singleton
- **Repositori / DAO:** Kelas `RentalForm` merangkumi akses jadual
- **Lapisan Perkhidmatan:** Logik perniagaan (pengesahan, pengiraan) dalam kelas perkhidmatan khusus
- **Kaedah Templat:** Paparan (`rental-form.php`) termasuk partial untuk header/footer

### 5.2 Corak Yang Perlu Dielakkan
- **Rekod Aktif:** Tiada kaedah model yang auto-simpan — panggilan `save()`, `update()` yang jelas
- **Singleton di luar Pangkalan Data:** Jangan memperbanyakkan singleton
- **Kelas utiliti statik:** Lebih suka kaedah instance pada kelas perkhidmatan

---

## 6. Langkah demi Langkah: Melaksanakan Ciri Baharu

Ikuti prosedur ini untuk sebarang ciri yang tidak remeh:

1. **Baca konteks dahulu**
   - `docs/PRD.md` — sahkan ciri dalam skop
   - `docs/ARCHITECTURE.md` — sahkan pendekatan seni bina
   - `docs/ARCHITECTURE-ESSENTIALS.md` — segarkan tentang peraturan tidak boleh dirunding
   - `docs/AGENTS.md` — segarkan tentang kekangan (fail ini)

2. **Cari titik sentuh**
   - Gunakan `grep_search` / `file_search` untuk mencari semua fail berkaitan
   - Kenal pasti controllers, services, models, views, modul JS, CSS yang akan berubah

3. **Rancang perubahan**
   - Untuk perubahan berbilang fail: cipta senarai todo melalui `manage_todo_list`
   - Senaraikan kontrak (tandatangan fungsi, bentuk pulangan, lajur skema)

4. **Laksanakan dalam urutan kebergantungan**
   - Skema dahulu (`sql/schema.sql`)
   - Konfigurasi / pemalar (`src/Config/`)
   - Models (`src/Models/`)
   - Services (`src/Services/`)
   - Controllers (`src/Controllers/`)
   - Views (`src/Views/`)
   - Titik masuk awam (`public/*.php`)
   - JS (`public/assets/js/`)
   - CSS (`public/assets/css/`)

5. **Sahkan**
   - Jalankan semakan sintaks `php -l <file>` pada setiap fail PHP yang diubah suai
   - Ujian asap manual dalam pelayar jika XAMPP tersedia

6. **Dokumentasikan**
   - Kemas kini fail doc yang terjejas jika seni bina berubah
   - Catat sebarang risiko baharu atau kes tepi yang ditemui

---

## 7. Langkah demi Langkah: Membaiki Pepijat

1. **Ulangi** — secara manual atau melalui kes ujian
2. **Setempatkan** — kenal pasti fail dan baris melalui output debug/ralat
3. **Diagnosis** — fahami punca asas (jangan tampal simptom sahaja)
4. **Baiki pada punca** — jika pepijat dalam logik pengesahan, baiki `FormValidator`; jika pengiraan kos, baiki `RentalCostCalculator`
5. **Tambah pertahanan** — tambah kes ujian (nota manual dalam MVP) untuk mencegah regresi
6. **Sahkan** — jalankan semula penghasilan semula

---

## 8. Peraturan Pengesahan & Verifikasi

- **Setiap fail PHP** mesti lulus `php -l` (lint) sebelum komit
- **Setiap pengiraan kos** mesti disahkan terhadap contoh kerja manual: 30j × RM50 + 2 hari penyelenggaraan + 800km × RM2.05/8 = RM2,005.00
- **Setiap pernyataan SQL** mesti menggunakan pernyataan terancang (cari `$_POST` mentah dalam SQL — seharusnya sifar hits)
- **Setiap medan borang** dengan `required` dalam HTML juga mesti disemak dalam `FormValidator`

---

## 9. Tindakan Terlarang

Berikut adalah "jangan" yang keras dan jelas:

1. ❌ **Tiada vektor suntikan SQL** — jangan sekali-kali cantas input pengguna ke dalam rentetan SQL
2. ❌ **Tiada XSS melalui output** — jangan sekali-kali gema input pengguna tanpa `htmlspecialchars` / `e()`
3. ❌ **Tiada `$_POST` mentah dalam paparan** — sentiasa melalui nilai yang disahkan/disanitasi
5. ❌ **Tiada nombor ajaib dalam kod** — semua kadar/pemalar mesti tinggal dalam `Config/rates.php`
6. ❌ **Tiada logik pendua** — pengira kos JS mesti mencerminkan PHP, bukan pendua dengan perbezaan
7. ❌ **Tiada kegagalan senyap** — setiap laluan ralat mesti log dan mengembalikan respons yang bermakna
8. ❌ **Tiada kod yang dikomen dalam fail yang dikomit** — padam kod mati sebaliknya
9. ❌ **Tiada `var` dalam JavaScript** — gunakan `const` atau `let`
10. ❌ **Tiada `==` dalam PHP** — gunakan `===`
11. ❌ **Tiada kelayakan dalam kawalan versi** — `.gitignore` mesti termasuk `.env`, `config.local.php`

---

## 10. Koordinasi dengan Manusia

- **Berhenti dan tanya** sebelum:
  - Memadam fail
  - Mengubah skema pangkalan data dengan cara yang memecahkan (penama semula lajur, perubahan jenis)
  - Mengubah suai peraturan pengesahan / kebenaran
  - Sebarang perubahan yang menjejaskan rentetan Bahasa Melayu hadapan pengguna (impak terjemahan)

- **Teruskan secara autonomi** untuk:
  - Pembaikan pepijat yang memadankan punca asas
  - Menambah peraturan pengesahan baharu mengikut spesifikasi
  - Menambah lajur baharu pada skema (tambahan sahaja)
  - Memfaktor semula struktur kod dalaman tanpa perubahan API
  - Pengemaskinian dokumentasi

---

## 11. Definisi Selesai

Perubahan adalah "selesai" apabila:
- [ ] Kod mengikut piawaian dalam §4
- [ ] `php -l` lulus pada semua fail PHP yang diubah suai
- [ ] Ujian asap manual dalam pelayar lulus (jika perubahan UI)
- [ ] Tiada `==` (kesamaan longgar) baharu diperkenalkan dalam PHP
- [ ] Tiada cantasan SQL mentah baharu
- [ ] Fail doc yang terjejas dikemas kini
- [ ] Tiada fail legasi diubah suai (melainkan kelulusan jelas)

---

**Tamat AGENTS.md**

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
