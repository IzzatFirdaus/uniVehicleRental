<?php
// src/Views/partials/footer.php
// Shared footer + closing tags. Required at bottom of every full-page view.

declare(strict_types=1);
?>
	</main>
	<footer class="site-footer">
		<div class="site-footer__inner">
			<div class="site-footer__brand">
				<p>&copy; <?= date('Y') ?> Universiti Teknologi MARA (UiTM). Hak cipta terpelihara.</p>
				<p>Bahagian Pengurusan Kenderaan, PPII — UiTM</p>
			</div>
			<nav aria-label="Pautan kaki halaman">
				<a href="form.php">Borang Sewaan</a>
				<a href="my_profile.php">Profil Saya</a>
				<a href="about.php">Tentang</a>
				<a href="blog.php">Blog</a>
				<a href="terms.php">Syarat & Perkhidmatan</a>
			</nav>
			<div class="site-footer__contact">
				<p>Telefon: <a href="tel:03-55443019">03-5544 3019</a></p>
				<p>E-mel: <a href="mailto:uitm.ppi@uitm.edu.my">uitm.ppi@uitm.edu.my</a></p>
			</div>
		</div>
	</footer>
	<button class="scroll-top" aria-label="Balik ke atas" title="Balik ke atas">
		<span aria-hidden="true">▲</span>
	</button>
	<script src="assets/js/app.js"></script>
</body>
</html>