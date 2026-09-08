# Ringkasan Seni Bina Esensial

> Peraturan ringan + audit ujian tekanan untuk UniVehicleRental

---

## Peraturan Tidak Boleh Dirunding

1. **Tiada vektor suntikan SQL** — semua query menggunakan prepared statements
2. **Tiada XSS melalui output** — semua output melalui `htmlspecialchars()` / `e()`
3. **Tiada `$_POST` mentah dalam paparan** — sentiasa melalui nilai yang disahkan
4. **Tiada nombor ajaib** — semua kadar/pemalar mesti tinggal dalam `src/Config/rates.php`
5. **Tiada logik pendua** — pengira kos JS mesti mencerminkan PHP
6. **Tiada kegagalan senyap** — setiap laluan ralat mesti log dan mengembalikan respons bermakna
7. **Tiada kod dikomen dalam fail dikomit** — padam kod mati
8. **Tiada `var` dalam JavaScript** — gunakan `const` atau `let`
9. **Tiada `==` dalam PHP** — gunakan `===`
10. **Tiada kelayakan dalam kawalan versi** — `.env` dan `config.local.php` mesti dalam `.gitignore`

---

## Piawaian Kod

### PHP
- Versi sasaran: 8.1+
- Gaya: PSR-12
- Penamaan: `PascalCase` untuk kelas, `camelCase` untuk kaedah, `UPPER_SNAKE_CASE` untuk pemalar
- Deklarasi jenis ketik: `declare(strict_types=1)`
- Rentetan: petikan tunggal melainkan interpolasi diperlukan
- Indentation: 4 ruang
- Akhir baris: LF

### JavaScript
- Versi sasaran: ES6+
- Gaya: JS piawai, tiada Prettier
- Penamaan: `camelCase` untuk pembolehubah/fungsi
- Corak modul: IIFE
- Indentation: 2 ruang
- Tiada `var`

### CSS
- Versi: CSS3
- Penamaan: Ke arah BEM
- Indentation: 2 ruang
- Tiada `!important`

### SQL
- Kata kunci huruf besar
- Senarai lajur eksplisit dalam `INSERT`
- Enjin `InnoDB` + kolasi `utf8mb4_unicode_ci`
- Jangan jatuhkan lajur atau jadual — hanya tambahan

---

## Contoh Kerja Kos (Wajib Mematikan)

```
Input: 30 jam, 800 km, RM 2.05/liter, 2 hari
rental_cost      = 30 × 50.00 = RM 1,500.00
maintenance_cost = 200 + 100  = RM 300.00
fuel_cost        = (800 × 2.05) / 8 = RM 205.00
grand_total      = RM 2,005.00
```

---

## Ujian Asap

Setiap perubahan mesti lulus:
1. `php -l` pada semua fail PHP yang diubah suai
2. Borang hantar dengan data sah → mesej kejayaan
3. Pengiraan kos = RM 2,005.00
4. Tiada `==` baharu dalam PHP
5. Tiada cantasan SQL mentah baharu
6. Tiada fail legasi diubah suai

---

## Struktur Fail Kunci

| Fail | Tujuan |
|------|--------|
| `public/form.php` | Titik masuk borang |
| `src/Controllers/RentalFormController.php` | Pengendali hantaran |
| `src/Services/FormValidator.php` | Pengesahan server |
| `src/Services/RentalCostCalculator.php` | Pengira kos |
| `src/Config/rates.php` | Pemalar kadar rasmi |
| `sql/schema.sql` | Skema pangkalan data |
| `public/assets/js/cost-calculator.js` | Cermin JS pengira kos |
| `public/assets/js/form-validator.js` | Cermin JS pengesahan |

---

**Bahagian Pengurusan Kenderaan, PPII, Universiti Teknologi MARA (UiTM)**
