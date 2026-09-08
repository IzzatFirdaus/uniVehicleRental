<?php
// public/blog.php
// Blog page with foundational posts.

declare(strict_types=1);

require_once __DIR__ . '/../src/Config/bootstrap.php';

$title = 'Blog — UniVehicleRental';
$currentPage = 'blog';
require __DIR__ . '/../src/Views/partials/header.php';
?>

<section class="blog-page" aria-labelledby="blog-title">
     <div class="form-intro">
          <p class="eyebrow">Blog</p>
          <h1 id="blog-title">Pengumuman dan Panduan</h1>
          <p>Kemaskini terkini, panduan, dan maklumat berkaitan sistem sewaan kenderaan UiTM.</p>
     </div>

     <div class="blog-grid">
          <article class="blog-card">
               <span class="blog-card__category">Pengumuman</span>
               <h2><a href="#">Sistem Baharu: Borang Dalam Talian Sewaan Kenderaan Rasmi</a></h2>
               <p class="blog-card__date">1 September 2026</p>
               <p>Bahagian Pengurusan Kenderaan PPII mengumumkan pelancaran sistem borang dalam talian rasmi. Sistem ini menggantkan proses borang kertas tradisional dan memudahkan seluruh warga UiTM dalam memohon sewaan kenderaan.</p>
               <a class="button button--primary" href="#">Baca Seterusnya</a>
          </article>

          <article class="blog-card">
               <span class="blog-card__category">Panduan</span>
               <h2><a href="#">Cara Mengisi Borang Sewaan Kenderaan</a></h2>
               <p class="blog-card__date">25 Ogos 2026</p>
               <p>Panduan langkah demi langkah untuk mengisi Borang BPKen. PPII/06. Ketahui apa yang perlu disediakan, bagaimana pengiraan kos dibuat, dan apa yang berlaku selepas penghantaran.</p>
               <a class="button button--primary" href="#">Baca Seterusnya</a>
          </article>

          <article class="blog-card">
               <span class="blog-card__category">Kadar</span>
               <h2><a href="#">Kadar Sewaan Rasmi UiTM 2026</a></h2>
               <p class="blog-card__date">20 Ogos 2026</p>
               <p>Kadar sewaan kenderaan rasmi untuk tahun 2026 telah dikemaskini. Ketahui kos penyewaan, penyelenggaraan, dan bahan api yang dikenakan untuk setiap permohonan.</p>
               <a class="button button--primary" href="#">Baca Seterusnya</a>
          </article>

          <article class="blog-card">
               <span class="blog-card__category">FAQ</span>
               <h2><a href="#">Soalan Lazim — Sewaan Kenderaan UiTM</a></h2>
               <p class="blog-card__date">15 Ogos 2026</p>
               <p>Jawapan kepada soalan yang sering diajukan tentang proses sewaan, pengiraan kos, kaedah bayaran, dan prosedur kelulusan.</p>
               <a class="button button--primary" href="#">Baca Seterusnya</a>
          </article>

          <article class="blog-card">
               <span class="blog-card__category">Nota</span>
               <h2><a href="#">Apa yang Berlaku Selepas Anda Menghantar Borang</a></h2>
               <p class="blog-card__date">10 Ogos 2026</p>
               <p>Memahami alur kelulusan selepas penghantaran — dari semakan maklumat, pengiraan kos akhir, sehingga pengesahan pegawai dan tarikh sewaan.</p>
               <a class="button button--primary" href="#">Baca Seterusnya</a>
          </article>

          <article class="blog-card">
               <span class="blog-card__category">Nota</span>
               <h2><a href="#">Aksesibiliti dan Kemudahan Borang</a></h2>
               <p class="blog-card__date">5 Ogos 2026</p>
               <p>Borang ini direka untuk boleh diakses oleh semua pengguna, termasuk mereka yang menggunakan pembaca skrin dan teknologi bantuan lain.</p>
               <a class="button button--primary" href="#">Baca Seterusnya</a>
          </article>
     </div>
</section>

<?php require __DIR__ . '/../src/Views/partials/footer.php'; ?>
