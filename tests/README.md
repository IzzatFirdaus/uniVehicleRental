# PHPUnit Tests

## Status: Tidak Aktif (Menunggu `composer install`)

Fail ujian di bawah [Unit/](Unit/) dan [Integration/](Integration/) ditulis
menentang PHPUnit 9.6 (`phpunit/phpunit: ^9.6` di [composer.json](../composer.json)).
**PHPUnit belum dipasang** dalam persekitaran pembangunan ini.

### Ralat IDE yang Dijangka

Intelephense / PHP Language Server akan memaparkan diagnostik berikut sehingga
PHPUnit dipasang:

| Kode | Mesej | Punca |
|------|-------|-------|
| P1009 | `Undefined type 'PHPUnit\Framework\TestCase'` | `vendor/` tidak wujud |
| P1013 | `Undefined method 'assertFalse' / 'assertSame' / ...` | PHPUnit tidak autoload |

Ralat ini **tidak menjejaskan runtime aplikasi** — ia adalah diagnostik IDE
sahaja. Aplikasi MVP diuji secara manual (ujian asap) menurut piawai dalam
[AGENTS.md §8](../AGENTS.md).

### Langkah Untuk Aktifkan Ujian

1. **Pasang Composer** (jika belum): https://getcomposer.org/download/
2. **Pasang kebergantungan pembangunan** dari akar projek:
   ```powershell
   cd d:\Projects\uniVehicleRental
   composer install
   ```
   Ini akan menjana folder `vendor/` (sudah dikecualikan dalam `.gitignore`).
3. **Jalankan ujian**:
   ```powershell
   vendor\bin\phpunit tests\Unit
   ```

### Skop Ujian MVP (Sasaran)

- `tests/Unit/RentalCostCalculatorTest.php` — formula kos
- `tests/Unit/FormValidatorTest.php` — peraturan pengesahan

### Skrip Verifikasi Alternatif (Tanpa PHPUnit)

Untuk mengesahkan logik perkhidmatan tanpa PHPUnit, gunakan skrip satu kali:

- `scripts/verify-cost.php` — 5 kes contoh kerja untuk `RentalCostCalculator`
- `scripts/verify-validator.php` — 6 kes untuk `FormValidator`

Jalankan:
```powershell
php scripts\verify-cost.php
php scripts\verify-validator.php
```

### Mengapa Tidak Dipasang Automatik

[AGENTS.md §2](../AGENTS.md) melarang penambahan kebergantungan Composer
"tanpa kelulusan pengguna yang jelas". Pasang secara eksplisit menggunakan
perintah di atas setelah kelulusan diperoleh.
