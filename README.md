# UniVehicleRental

> Sistem Borang Dalam Talian Sewaan Kenderaan Rasmi UiTM (Borang BPKen. PPII/06).

Aplikasi web PHP + MySQL yang dipaparkan sebelah pelayan yang menangkap permohonan sewaan kenderaan untuk **Bahagian Pengurusan Kenderaan, Pejabat Pembangunan Infrastruktur & Infostruktur (PPII), Universiti Teknologi MARA (UiTM)**.

---

## Permulaan Pantas

```powershell
# 1. Mulakan XAMPP (Apache + MySQL)
& "C:\xampp\xampp_start.exe"

# 2. Mulakan pangkalan data
bash scripts/setup-db.sh

# 3. Hidangkan aplikasi (pelayan built-in PHP, alternatif kepada XAMPP)
cd public
php -S localhost:8000

# 4. Buka dalam pelayar
# http://localhost:8000/form.php
```

Untuk Apache XAMPP:
```
http://localhost/uniVehicleRental/public/form.php
```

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