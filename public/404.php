<?php
// public/404.php
// Accessible 404 error page with path recovery navigation.

declare(strict_types=1);

require_once __DIR__ . '/../src/Config/bootstrap.php';

$title = 'Halaman Tidak Ditemui — 404';
$currentPage = '404';
require __DIR__ . '/../src/Views/partials/header.php';
?>

<section class="error-page" aria-labelledby="error-title">
     <div class="error-page__inner">
          <p class="eyebrow">Kesilapan 404</p>
          <h1 id="error-title">Halaman Tidak Ditemui</h1>
          <p class="error-page__message">Maaf, halaman yang anda cari tidak wujud atau telah dipindahkan.</p>

          <div class="error-page__actions">
               <a class="button button--primary" href="form.php">Kembali ke Borang Sewaan</a>
               <a class="button" href="my_profile.php">Profil Saya</a>
          </div>

          <div class="error-page__search">
               <h2>Cari dalam laman ini</h2>
               <form action="form.php" method="get" role="search">
                    <label for="search-input" class="field-label">Cari</label>
                    <input id="search-input" name="q" type="search" placeholder="Taip untuk cari..." required>
                    <button type="submit" class="button">Cari</button>
               </form>
          </div>

          <nav class="error-page__links" aria-label="Pautan berguna">
               <h2>Pautan Berguna</h2>
               <ul>
                    <li><a href="form.php">Borang Sewaan Kenderaan</a></li>
                    <li><a href="my_profile.php">Profil Saya</a></li>
                    <li><a href="about.php">Tentang Kami</a></li>
                    <li><a href="blog.php">Blog</a></li>
                    <li><a href="terms.php">Syarat dan Perkhidmatan</a></li>
               </ul>
          </nav>
     </div>
</section>

<?php require __DIR__ . '/../src/Views/partials/footer.php'; ?>
