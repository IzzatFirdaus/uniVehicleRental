<?php
// public/terms.php
// Terms of Service page.

declare(strict_types=1);

require_once __DIR__ . '/../src/Config/bootstrap.php';

$title = 'Syarat dan Perkhidmatan — UniVehicleRental';
$currentPage = 'terms';
require __DIR__ . '/../src/Views/partials/header.php';
?>

<section class="terms-page" aria-labelledby="terms-title">
     <div class="terms-page__inner">
          <div class="form-intro">
               <p class="eyebrow">Perkhidmatan</p>
               <h1 id="terms-title">Syarat dan Perkhidmatan</h1>
               <p>Sila baca syarat-syarat berikut sebelum menggunakan sistem borang sewaan kenderaan ini.</p>
          </div>

          <article class="terms-section">
               <h2>1. Tanggungjawab Pengguna</h2>
               <p>Pemohon bertanggungjawab memastikan semua maklumat yang diberi adalah tepat, sah, dan semasa. Data yang tidak tepat mungkin mengakibatkan permohonan ditolak atau diproses secara tidak tepat.</p>
               <p>Pemohon wajib mematuhi peraturan dan arahan yang dikeluarkan oleh Bahagian Pengurusan Kenderaan PPII.</p>

               <h2>2. Hak Milik dan Penggunaan Kenderaan</h2>
               <p>Kenderaan yang disewa adalah milik Universiti Teknologi MARA (UiTM) dan hanya boleh digunakan untuk tujuan rasmi yang berkaitan dengan aktiviti akademik, penyelidikan, atau pentadbiran.</p>
               <p>Penggunaan kenderaan untuk tujuan peribadi, komersial, atau tidak sah adalah dilarang dan boleh mengakibatkan tindakan disiplin.</p>

               <h2>3. Pengiraan Kos dan Bayaran</h2>
               <p>Kos sewaan dikira mengikut kadar rasmi UiTM yang berlaku semasa. Semua kadar adalah seperti yang dinyatakan dalam jadual kadar rasmi.</p>
               <p>Bayaran dilakukan melalui Bank Islam. No. akaun: <span class="account-number"><?= htmlspecialchars(BANK_ACCOUNT_NUMBER, ENT_QUOTES, 'UTF-8') ?></span></p>
               <p>Perkhidmatan sewaan diberikan selepas bayaran dan resit diterima oleh pihak pejabat.</p>

               <h2>4. Pembatalan dan Penarikan Balik</h2>
               <p>Pemohon boleh membatalkan permohonan sebelum tarikh kelulusan dikeluarkan. Pembatalan perlu dibuat secara bertulis melalui e-mel atau hubungi pihak pejabat secara langsung.</p>
               <p>Pembatalan dalam tempoh 24 jam sebelum tarikh sewaan mungkin dikenakan caj pembatalan.</p>

               <h2>5. Tanggungjawab Kerosakan</h2>
               <p>Sesebuah kerosakan atau kehilangan kenderaan semasa tempoh sewaan adalah tanggungjawab pemohon. Pemohon wajib melaporkan sebarang insiden kepada pihak pejabat segera.</p>
               <p>Klaim insurans tertakluk kepada syarat dan syarat insurans yang berlaku.</p>

               <h2>6. Perlindungan Data</h2>
               <p>Data peribadi yang dikumpulkan melalui borang ini hanya akan digunakan untuk tujuan pengurusan sewaan kenderaan. Data tidak akan dikongsi dengan pihak ketiga kecuali diwajibkan oleh undang-undang.</p>
               <p>Data disimpan dengan selamat dalam pangkalan data dan hanya boleh diakses oleh pegawai yang berwenang.</p>

               <h2>7. Modifikasi Syarat</h2>
               <p>Bahagian Pengurusan Kenderaan PPII berhak untuk mengubah syarat dan perkhidmatan ini pada bila-bila masa tanpa notis awal. Perubahan akan dipaparkan di laman ini.</p>

               <h2>8. Hubungi Kami</h2>
               <p>Untuk sebarang pertanyaan atau aduan, sila hubungi:</p>
               <ul>
                    <li>Telefon: <a href="tel:03-55443019">03-5544 3019</a></li>
                    <li>E-mel: <a href="mailto:uitm.ppi@uitm.edu.my">uitm.ppi@uitm.edu.my</a></li>
                    <li>Alamat: Bahagian Pengurusan Kenderaan, PPII, Universiti Teknologi MARA (UiTM), 40450 Shah Alam, Selangor</li>
               </ul>
          </article>
     </div>
</section>

<?php require __DIR__ . '/../src/Views/partials/footer.php'; ?>
