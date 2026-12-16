# UniVehicleRental

> Sistem Borang Dalam Talian Sewaan Kenderaan Rasmi UiTM (Borang BPKen. PPII/06).

Aplikasi web PHP + MySQL yang dipaparkan sebelah pelayan yang menangkap permohonan sewaan kenderaan untuk **Bahagian Pengurusan Kenderaan, Pejabat Pembangunan Infrastruktur & Infostruktur (PPII), Universiti Teknologi MARA (UiTM)**.

---

## Permulaan Pantas

> **Prasyarat:** PHP 8.1+ dalam `PATH`. Tiada MySQL atau XAMPP diperlukan.

### 1. Salin fail persekitaran

```powershell
Copy-Item .env.example .env
```

`.env` sudah dikonfigurasi untuk SQLite secara lalai (`DB_DRIVER=sqlite`).

### 2. Jana pangkalan data SQLite

```powershell
php scripts/init_sqlite.php
```

Output yang dijangka: `SQLite database created at ...\data\uitm_vehicle_rental.sqlite`

### 3. Jalankan pelayan

```powershell
cd public
php -S localhost:8000
```

### 4. Buka dalam pelayar

```
http://localhost:8000/form.php
```

---

> **Gunakan MySQL?** Edit `.env` dan tukar:
> ```
> DB_DRIVER=mysql
> DB_HOST=localhost
> DB_USER=root
> DB_PASS=
> ```
> Kemudian import skema: `mysql -u root < sql/schema.sql`

---

## Dokumentasi

| Dokumen | Tujuan |
|---------|--------|
| [docs/PRD.md](docs/PRD.md) | Keperluan produk — skop, persona, keperluan fungsian/bukan fungsian |
| [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) | Reka bentuk teknikal penuh — tindanan, skema, komponen, API, keselamatan |
| [docs/ARCHITECTURE-ESSENTIALS.md](docs/ARCHITECTURE-ESSENTIALS.md) | Ringkasan peraturan ringan + audit ujian tekanan |
| [docs/AGENTS.md](docs/AGENTS.md) | Peraturan operasi untuk ejen pengekodan AI |
| [docs/CLAUDE.md](docs/CLAUDE.md) | Panduan pantas CLI untuk alat LLM |

---

## Struktur Projek

```
uniVehicleRental/
├── public/           # Akar web (titik masuk + aset)
│   ├── form.php
│   ├── my_profile.php
│   └── assets/{css,js,images}/
├── src/              # Logik aplikasi (TIDAK boleh diakses web)
│   ├── Config/
│   ├── Controllers/
│   ├── Models/
│   ├── Services/
│   └── Views/
├── sql/              # Skrip skema + seed
├── tests/            # PHPUnit (Unit + Integrasi)
├── docs/             # PRD, Seni Bina, Ejen, Claude
├── scripts/          # Pembantu persediaan + lint
└── composer.json     # Ditempah untuk autoloader PHPUnit masa depan
```

---

## Kadar Sewaan Rasmi UiTM

| Perkara | Kadar |
|---------|-------|
| Sewaan (sejam) | RM 50.00 |
| Penyelenggaraan (asas) | RM 200.00 |
| Penyelenggaraan (hari ke-2 hingga ke-4) | RM 100.00 / hari |
| Penyelenggaraan (hari ke-5+) | RM 50.00 / hari |
| Bahan api | (harga × KM) / 8 km/liter |
| Bank | Bank Islam — `1217701000549322` |

---

## Status

Perancah MVP sedang berjalan. Lihat [docs/ARCHITECTURE.md §16](docs/ARCHITECTURE.md) untuk pelan migrasi dari struktur fail rata legasi.

---

**Bahagian Pengurusan Kenderaan, PPII, Universiti Teknologi MARA (UiTM)**