<?php
// public/about.php
// About page with brand backstory.

declare(strict_types=1);

require_once __DIR__ . '/../src/Config/bootstrap.php';

$title = 'Tentang Kami — UniVehicleRental';
$currentPage = 'about';
require __DIR__ . '/../src/Views/partials/header.php';
?>

<section class="about-page" aria-labelledby="about-title">
     <div class="about-page__inner">
          <div class="form-intro">
               <p class="eyebrow">Tentang Kami</p>
               <h1 id="about-title">Kisah di Belakang Sistem Ini</h1>
               <p>Memahami asal usul dan visi di balik Sistem Borang Dalam Talian Sewaan Kenderaan Rasmi UiTM.</p>
          </div>

          <article class="about-section">
               <h2>Visi Kami</h2>
               <p>Menyediakan sistem pengurusan sewaan kenderaan yang telus, berkesan, dan boleh dipercayai bagi memudahkan seluruh warga UiTM dalam keperluan perjalanan rasmi.</p>

               <h2>Misi</h2>
               <p>Memodernisasikan proses permohonan sewaan kenderaan melalui teknologi digital, mengurangkan dokumen fizikal, dan memastikan setiap permohonan diproses dengan adil, pantas, dan telus.</p>

               <h2>Asal Usul</h2>
               <p>Sistem ini dicipta oleh Bahagian Pengurusan Kenderaan, Pejabat Pembangunan Infrastruktur & Infostruktur (PPII) Universiti Teknologi MARA (UiTM). Sebelum sistem ini wujud, proses sewaan kenderaan dilakukan secara manual dengan borang kertas yang memerlukan pelbagai peringkat kelulusan.</p>
               <p>Pengurusan manual ini sering kali menyebabkan kelewatan, kesilapan rekod, dan kesukaran dalam menyemak status permohonan. Sistem dalaman ini dirancang untuk mengatasi semua isu tersebut.</p>

               <h2>Mengapa UiTM PPII?</h2>
               <p>PPII adalah bahagian yang bertanggungjawab menguruskan semua keperluan infrastruktur dan pengangkutan di dalam lingkungan Universiti Teknologi MARA. Dengan bilangan kenderaan yang besar dan keperluan perjalanan yang berterusan, sistem pengurusan dalaman yang efisien adalah amat penting.</p>

               <h2>Kod Rasmi</h2>
               <p>Borang ini mengikuti format rasmi <strong>Borang BPKen. PPII/06</strong> yang ditetapkan oleh pihak universiti.</p>

               <h2>Hubungi Kami</h2>
               <ul>
                    <li><strong>Bahagian Pengurusan Kenderaan</strong></li>
                    <li>Pejabat Pembangunan Infrastruktur & Infostruktur (PPII)</li>
                    <li>Universiti Teknologi MARA (UiTM)</li>
                    <li>40450 Shah Alam, Selangor</li>
                    <li>Telefon: <a href="tel:03-55443019">03-5544 3019</a></li>
                    <li>Telefon: <a href="tel:03-55443021">03-55443021</a> / <a href="tel:03-55443022">03-55443022</a> / <a href="tel:03-55443024">03-55443024</a></li>
                    <li>Fax: <a href="tel:03-554430205">03-554430205</a></li>
               </ul>
          </article>
     </div>
</section>

<?php require __DIR__ . '/../src/Views/partials/footer.php'; ?>
