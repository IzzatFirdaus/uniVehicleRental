# Perisytiharan Keperluan Produk (PRD)

> Sistem Borang Dalam Talian Sewaan Kenderaan Rasmi UiTM (Borang BPKen. PPII/06)

---

## 1. Gambaran Keseluruhan

Aplikasi web PHP + MySQL yang dipaparkan sebelah pelayan yang menangkap permohonan sewaan kenderaan untuk **Bahagian Pengurusan Kenderaan, Pejabat Pembangunan Infrastruktur & Infostruktur (PPII), Universiti Teknologi MARA (UiTM)**.

---

## 2. Skop

### 2.1 Skop Fungsian
- Permohonan sewaan kenderaan dalam talian
- Pengiraan kos automatik mengikut kadar rasmi UiTM
- Pengesahan pegawai dan kelulusan
- Profil pemohon
- Penyimpanan rekod dalam pangkalan data

### 2.2 Skop Luar
- Tiada pengesahan pengguna (MVP)
- Tiada sistem e-mel automatik
- Tiada integrasi pembayaran dalam talian

---

## 3. Persona

| Persona | Peranan | Kebutuhan Utama |
|---------|---------|-----------------|
| Pemohon | Staf/mahasiswa UiTM | Borang mudah, pengiraan kos jelas, rujukan bayaran |
| Pegawai Pejabat | Staf PPII | Kelulusan, semakan rekod, pengesahan |
| Pemandu | Pemandu kenderaan | Butiran perjalanan, masa bertolak/balik |

---

## 4. Keperluan Fungsian

### 4.1 Bahagian A — Butiran Permohonan
- Jenis kenderaan (Bas / Lori)
- No. pendaftaran
- Nama pemohon, jawatan, bahagian, program
- No. pekerja / pelajar / kad pengenalan
- No. telefon

### 4.2 Bahagian B — Kadar Sewaan & Perjalanan
- Tarikh sewaan
- Tempat menunggu
- Masa mula, tamat, bertolak, balik
- Destinasi / alamat
- Nota pemohon
- Tandatangan / tarikh

### 4.3 Bahagian C — Untuk Kelulusan Pejabat
- Jumlah hari
- Jarak sebenar (KM)
- Jam sebenar
- Harga diesel / petrol semasa
- Tarikh kelulusan
- Nama pemandu 1 & 2
- Ulasan / catatan pejabat

### 4.4 Pengiraan Kos
- Sewaan: RM 50.00 / jam (dibulatkan ke 0.5 jam terdekat)
- Penyelenggaraan: RM 200.00 asas + RM 100.00 / hari (hari ke-2 hingga ke-4) + RM 50.00 / hari (hari ke-5+)
- Bahan api: (harga × KM) / 8 km/liter
- Jumlah keseluruhan = sewaan + penyelenggaraan + bahan api

---

## 5. Keperluan Bukan Fungsian

- Keselamatan: Tiada input mentah dalam SQL, semua output disanitasi
- Prestasi: Masa respons di bawah 2 saat
- Keterbacaan: Borang boleh diakses, WCAG 2.1 AA
- Kompatibiliti: Berfungsi di pelayar moden (Chrome, Firefox, Safari, Edge)
- Responsif: Berfungsi di tablet dan telefon

---

## 6. Had Teknikal

| Item | Had |
|------|-----|
| Maksimum panjang nama pemohon | 150 aksara |
| Maksimum panjang no. pekerja | 30 aksara |
| Maksimum panjang no. telefon | 20 aksara |
| Maksimum panjang destinasi | 1000 aksara |
| Maksimum panjang nota | 2000 aksara |
| Maksimum panjang ulasan | 2000 aksara |

---

## 7. Ketergantungan

- PHP 8.1+
- MySQL 8.0
- Apache atau PHP built-in server
- Tiada pakej luar (zero dependencies)

---

## 8. Jadual Masa (MVP)

| Fasa | Item | Status |
|------|------|--------|
| Fase 1 | Borang asas + pengiraan kos | Selesai |
| Fase 2 | Profil + pengesahan | Selesai |
| Fase 3 | UI/UX audit & penyempurnaan | Sedang berjalan |
| Fase 4 | Migrasi daripada fail legasi | Tertunda |

---

**Bahagian Pengurusan Kenderaan, PPII, Universiti Teknologi MARA (UiTM)**
