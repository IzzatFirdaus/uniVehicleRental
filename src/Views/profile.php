<?php
// src/Views/profile.php
// Template for the applicant profile page.

declare(strict_types=1);

/** @var array $user */

$e = fn(string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$fullName = (string) ($user['full_name'] ?? 'Ahmad Izzat Firdaus bin Ahmad Asri');
$staffId = (string) ($user['staff_id'] ?? '2021601074');
$classGroup = (string) ($user['class_group'] ?? 'RCS2405A');
$email = (string) ($user['email'] ?? '');
?>
<section class="profile-page" aria-labelledby="profile-title" role="region" aria-label="Profil pemohon">
     <div class="form-intro">
          <p class="eyebrow">Profil pemohon</p>
          <h1 id="profile-title">Profil Saya</h1>
          <p>Maklumat pemohon yang digunakan untuk permohonan sewaan kenderaan.</p>
     </div>

     <article class="profile-card" aria-label="Butiran profil pemohon">
          <div class="profile-card__avatar" aria-label="Avatar pemohon <?= $e($fullName) ?>" role="img"><?= $e(strtoupper(substr($fullName, 0, 1))) ?></div>
          <div class="profile-card__details">
               <h2><?= $e($fullName) ?></h2>
               <dl>
                    <div><dt>No. matrik</dt><dd><?= $e($staffId) ?></dd></div>
                    <div><dt>Kumpulan kelas</dt><dd><?= $e($classGroup) ?></dd></div>
                    <?php if ($email !== ''): ?>
                         <div><dt>E-mel UiTM</dt><dd><a href="mailto:<?= $e($email) ?>" aria-label="Hantar e-mel ke <?= $e($email) ?>"><?= $e($email) ?></a></dd></div>
                    <?php endif; ?>
               </dl>
          </div>
     </article>

     <a class="button button--primary" href="form.php" aria-label="Buka borang sewaan kenderaan">Buka borang sewaan</a>
</section>
<script src="assets/js/app.js"></script>