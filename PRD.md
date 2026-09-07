# Dokumen Keperluan Produk (PRD)
## Projek: UniVehicleRental — Sistem Borang Dalam Talian Sewaan Kenderaan Rasmi UiTM

**Versi Dokumen:** 1.0
**Tarikh Kemaskini:** 2026-09-08
**Pemilik:** Bahagian Pengurusan Kenderaan, Pejabat Pembangunan Infrastruktur & Infostruktur (PPII), Universiti Teknologi MARA (UiTM)

---

## 1. Tujuan Produk

### 1.1 Pernyataan Masalah
Staf dan pelajar UiTM pada masa ini bergantung kepada borang berasaskan kertas atau borang digital yang tidak berstruktur untuk membuat permohonan sewaan kenderaan rasmi (bas dan lori) melalui Bahagian Pengurusan Kenderaan (BPKen) di bawah PPII. Proses sedia ada:
- Tidak konsisten antara jabatan
- Tiada pengiraan kos yang piawai
- Tiada penyimpanan rekod berpusat dan aliran kerja kelulusan
- Tiada jejak audit yang jelas untuk penggunaan kenderaan

### 1.2 Visi Produk
Menyediakan sistem dalam talian bersatu, berkebolehan dwibahasa, berasaskan web yang:
- Mempiawaikan proses permohonan sewaan merentas semua kampus UiTM
- Mengautomasikan pengiraan kos berdasarkan kadar rasmi UiTM
- Menyediakan pangkalan data berpusat untuk rekod dan kelulusan sewaan
- Mengurangkan ralat manual dan masa pemprosesan

### 1.3 Tujuan Teras
Menyediakan borang digital (Borang BPKen. PPII/06) sebagai sumber rujukan tunggal yang menangkap butiran pemohon, keperluan sewaan, mengira kos secara telus, dan mengarahkan penyerahan untuk kelulusan pejabat.

---

## 2. Sasaran Pengguna

### 2.1 Pengguna Utama
- **Staf UiTM (Pemohon)** — Pensyarah, pentadbir, staf sokongan yang memerlukan kenderaan rasmi untuk urusan universiti
- **Pelajar UiTM (Pemohon)** — Untuk perjalanan berkumpulan yang teratur melalui kenderaan rasmi
- **Kakitangan BPKen (Pelulus)** — Staf PPII yang mengesahkan, mengira kos, dan melulus/menolak permohonan sewaan

### 2.2 Pengguna Sekunder
- **Pemandu** — Pemandu UiTM yang ditugaskan untuk mengendalikan kenderaan yang disewa
- **Pegawai Kewangan / Perakaunan** — Mengaudit bayaran sewa melalui akaun Bank Islam 1217701000549322
- **Pentadbir PPII** — Konfigurasi sistem, kemaskini kadar, pelaporan

---

## 3. Persona Pengguna Utama

### 3.1 Persona A — Pn. Aishah, Pensyarah Kanan (Pemohon)
- **Demografi:** Berumur 42 tahun, Fakulti Pengurusan Perniagaan
- **Matlamat:** Memesan bas untuk 40 pelajar bagi lawatan industri
- **Cabaran:** Tidak tahu kadar diesel semasa, terlupa borang yang perlu diisi, kerap bertanya staf BPKen tentang kemaskini kadar
- **Keperluan:** Pengiraan kos automatik, maklumat pemohon pra-isi, pengesahan penyerahan yang jelas

### 3.2 Persona B — Encik Razak, Pegawai BPKen (Pelulus)
- **Demografi:** Berumur 50 tahun, bertugas di pejabat PPII Shah Alam
- **Matlamat:** Melulus/menolak permohonan dengan pantas, menjejaki ketersediaan kenderaan, memastikan bil yang tepat
- **Cabaran:** Menerima borang kertas dengan medan yang tidak lengkap, mengira semula kos secara manual
- **Keperluan:** Peti masuk berpusat, jejak audit, pengiraan kos automatik berasaskan kadar

### 3.3 Persona C — Ahmad, Pemandu (Pemandu)
- **Demografi:** Berumur 35 tahun, pemandu UiTM sejak 2018
- **Matlamat:** Mengetahui lokasi pickup, masa, dan destinasi
- **Cabaran:** Arahan yang tidak jelas daripada pemohon
- **Keperluan:** Akses baca sahaja kepada butiran kerja yang disahkan

---

## 4. Keperluan Fungsian

### 4.1 Penyerahan Borang (Pemohon)
| ID | Keperluan | Keutamaan |
|----|-----------|-----------|
| FR-01 | Pemohon boleh memilih jenis kenderaan (Bas / Lori) | MESTI |
| FR-02 | Pemohon boleh memasukkan nombor pendaftaran kenderaan | MESTI |
| FR-03 | Pemohon mesti mengisi butiran peribadi (nama, jawatan, bahagian, program, ID) | MESTI |
| FR-04 | Pemohon mesti memasukkan nombor telefon | MESTI |
| FR-05 | Pemohon mesti menyatakan tarikh sewaan, tempoh masa, tempat menunggu, masa bertolak/balik | MESTI |
| FR-06 | Pemohon mesti menyatakan destinasi / alamat | MESTI |
| FR-07 | Pemohon boleh menambah nota teks bebas | SEHARUSNYA |
| FR-08 | Sistem mengira kos sewaan, kos bahan api, kos penyelenggaraan, dan jumlah besar secara automatik | MESTI |
| FR-09 | Sistem mengesahkan medan wajib di sisi klien dan sisi pelayan | MESTI |
| FR-10 | Penyerahan kekal dalam pangkalan data dan mengembalikan status kejayaan/kegagalan kepada pengguna | MESTI |

### 4.2 Bahagian Pejabat / Kelulusan (Pegawai BPKen)
| ID | Keperluan | Keutamaan |
|----|-----------|-----------|
| FR-11 | Pegawai boleh mengisi penggunaan KM sebenar, tempoh, harga diesel/petrol semasa | MESTI |
| FR-12 | Pegawai boleh mengisi kos sewaan, kos bahan api, kos penyelenggaraan, jumlah | MESTI |
| FR-13 | Pegawai boleh merekod penugasan pemandu (Pemandu 1, Pemandu 2) | MESTI |
| FR-14 | Pegawai boleh merekod tarikh kelulusan, ulasan, tandatangan/tarikh pemohon | MESTI |
| FR-15 | Pegawai boleh menandakan permohonan sebagai lulus / tidak lulus | MESTI |

### 4.3 Pengurusan Profil
| ID | Keperluan | Keutamaan |
|----|-----------|-----------|
| FR-16 | Pemohon boleh melihat profil mereka (nama, no. matrik/staf, kumpulan kelas) | SEHARUSNYA |
| FR-17 | Pemohon boleh menavigasi antara profil dan borang | MESTI |

### 4.4 Enjin Pengiraan Kos
| ID | Keperluan | Keutamaan |
|----|-----------|-----------|
| FR-18 | Kos sewaan = RM 50.00 / jam × jumlah jam sewaan | MESTI |
| FR-19 | Kos penyelenggaraan = RM 200 (asas) + RM 100/hari (hari ke-2 hingga ke-4) + RM 50/hari (hari ke-5+) | MESTI |
| FR-20 | Kos bahan api = (harga diesel × anggaran KM) / 8 km/liter | MESTI |
| FR-21 | Jumlah besar = Sewaan + Penyelenggaraan + Bahan Api | MESTI |

### 4.5 Pelaporan & Rujukan
| ID | Keperluan | Keutamaan |
|----|-----------|-----------|
| FR-22 | Sistem memaparkan jadual kadar sewaan rasmi UiTM pada borang | MESTI |
| FR-23 | Sistem memaparkan arahan pembayaran Bank Islam | MESTI |
| FR-24 | Perkhidmatan hanya diberikan setelah bayaran sewa & resit diterima | MESTI |

---

## 5. Keperluan Bukan Fungsian

### 5.1 Kebolehgunaan
- Borang mesti boleh disiapkan dalam masa kurang daripada 5 minit oleh pengguna baharu
- Borang mesti boleh diakses dalam Bahasa Melayu (utama) dan Bahasa Inggeris (sekunder)
- Borang mesti responsif (sekurang-kurangnya desktop dan tablet; mudah alih adalah nilai tambah)

### 5.2 Kebolehpercayaan
- 99% masa beroperasi semasa waktu bekerja (8 pagi–6 petang MYT, Isnin–Jumaat)
- Kegagalan penyerahan borang tidak boleh menyebabkan kehilangan data secara senyap — mesej kejayaan/kegagalan yang jelas diperlukan
- Pengesahan sisi pelayan mesti berwibawa (sisi klien hanya untuk kemudahan)

### 5.3 Prestasi
- Muat turun halaman < 2 saat pada jalur lebar standard
- Pengiraan kos < 200ms
- Pusingan penyerahan borang < 3 saat

### 5.4 Keselamatan
- Semua input borang mesti diparameterkan melalui pernyataan terancang (pencegahan suntikan SQL)
- PII sensitif (nombor IC, nombor telefon) mesti dikendalikan mengikut PDPA 2010
- Perlindungan CSRF pada penyerahan POST
- Had panjang input dikuatkuasakan di sisi pelayan

### 5.5 Kebolehselenggaraan
- Pemproses PHP tunggal setiap borang (tiada pendua `process_form.php` / `process_form2.php`)
- Pengendali JavaScript tunggal setiap borang
- Semua pemalar kadar dipusatkan dalam satu fail konfigurasi

### 5.6 Keserasian
- PHP 7.4+ / 8.x pada Apache/Nginx
- MySQL 5.7+ / MariaDB 10.3+
- Pelayar moden (Chrome, Edge, Firefox, Safari) — 2 versi terkini

---

## 6. Aliran Pengguna Utama

### 6.1 Aliran A — Pemohon Menyerah Permohonan Sewaan
1. Pemohon membuka `form.html`
2. Membaca jadual kadar dan arahan pembayaran
3. Memilih jenis kenderaan (Bas / Lori)
4. Mengisi Bahagian A (Butiran Pemohon)
5. Mengisi Bahagian B (Butiran Sewaan — tarikh, masa, destinasi)
6. Membiarkan Bahagian C (Kegunaan Pejabat) kosong
7. Klik Hantar
8. Sistem mengesahkan medan wajib
9. Sistem mengira kos sewaan, penyelenggaraan, bahan api, jumlah
10. Sistem memaparkan keputusan + mesej kejayaan
11. Data disimpan dalam jadual `rental_forms`

### 6.2 Aliran B — Pegawai BPKen Melengkapkan Bahagian Pejabat
1. Pegawai membuka rekod borang yang dihantar
2. Memasukkan KM sebenar, jam, harga bahan api semasa
3. Sistem mengira semula jumlah kos
4. Pegawai menugaskan pemandu (Pemandu 1, Pemandu 2)
5. Pegawai memasukkan tarikh kelulusan, ulasan, tandatangan
6. Pegawai menandakan status kelulusan (Lulus / Tidak Lulus)
7. Pegawai menyerahkan — status dikunci

### 6.3 Aliran C — Pemohon Menyemak Profil
1. Pemohon klik "My Profile" dalam navigasi
2. Melihat nama, no. matrik, kumpulan kelas
3. Klik pautan "Form" untuk kembali ke penyerahan

---

## 7. Tingkah Laku Kes Tepi

| Senario | Tingkah Laku yang Dijangka |
|---------|---------------------------|
| Masa tamat sewaan sebelum masa mula | Tolak penyerahan; tunjuk ralat dalam talian |
| Tarikh sewaan pada masa lalu | Tolak penyerahan; tunjuk ralat dalam talian |
| KM negatif atau sifar dimasukkan | Tolak; tunjuk ralat dalam talian |
| Medan wajib kosong | Sekat hantar; serlahkan medan |
| Kegagalan sambungan pangkalan data | Tunjuk ralat generik; log butiran di sisi pelayan |
| Pemohon sama menyerahkan berbilang permohonan | Semua kekal (tiada penduaan dalam MVP) |
| Sewaan merangkumi beberapa hari | Formula kos penyelenggaraan menggunakan tier hari ke-2/5+ |
| Nombor IC pemohon pendua | Dibenarkan dalam MVP (keunikan adalah kebimbangan masa kelulusan) |
| Pelayar ke belakang selepas hantar | Borang ditunjukkan kosong semula (tiada pemeliharaan keadaan dalam MVP) |
| Kehilangan rangkaian semasa hantar | Penyerahan gagal; pengguna cuba semula secara manual |

---

## 8. Metrik Kejayaan

| Metrik | Sasaran |
|--------|---------|
| Kadar penyelesaian borang | > 90% penyerahan yang dimulakan |
| Purata masa penyelesaian | < 5 minit |
| Ketepatan pengiraan vs semakan manual | Padanan 100% |
| Kadar kejayaan penyerahan | > 99% |
| Pepijat yang dilaporkan pengguna sebulan | < 5 |
| Pengurangan penggunaan borang kertas | 80% dalam 6 bulan pelancaran |

---

## 9. Di Luar Skop (MVP)

- Sistem pengesahan pengguna / log masuk
- Pemberitahuan emel semasa penyerahan
- Pemberitahuan SMS kepada pemandu
- Kalendar ketersediaan kenderaan masa nyata
- Integrasi gerbang pembayaran dalam talian (pemindahan Bank Islam manual sahaja)
- Togol pelbagai bahasa (Bahasa Melayu sahaja dalam MVP)
- Aplikasi asli mudah alih

---

## 10. Pertimbangan Masa Depan (Pasca-MVP)

- Pengesahan melalui SSO UiTM
- Pengesahan emel automatik
- Aplikasi mudah alih pemandu untuk tugasan kerja
- Papan pemuka pelaporan untuk pengurusan BPKen
- Integrasi dengan sistem kewangan UiTM
- Log audit / sejarah perubahan setiap rekod

---

**Tamat PRD.md**