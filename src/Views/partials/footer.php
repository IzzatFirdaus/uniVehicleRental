<?php
// src/Views/partials/footer.php
// Shared footer + closing tags. Required at bottom of every full-page view.

declare(strict_types=1);
?>
	</main>
	<footer class="site-footer">
		<div class="site-footer__inner">
			<p>&copy; <?= date('Y') ?> Universiti Teknologi MARA (UiTM). Hak cipta terpelihara.</p>
			<nav aria-label="Pautan kaki halaman">
				<a href="form.php">Borang Sewaan</a>
				<a href="my_profile.php">Profil Saya</a>
			</nav>
		</div>
	</footer>
</body>
</html>