<?php
// src/Views/partials/header.php
// Shared <head> + top nav. Required at top of every full-page view.

declare(strict_types=1);

/** @var string $title */
$title = $title ?? 'Borang Sewaan Kenderaan UiTM';
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? 'form.php');
?>
<!DOCTYPE html>
<html lang="ms">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Borang dalam talian sewaan kenderaan rasmi UiTM oleh Bahagian Pengurusan Kenderaan PPII.">
	<title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
	<link rel="stylesheet" href="assets/css/main.css">
	<link rel="stylesheet" href="assets/css/form.css">
</head>
<body>
	<header class="site-header">
		<div class="site-header__inner">
			<a class="brand" href="form.php" aria-label="UiTM PPII, kembali ke borang sewaan">
				<span class="brand__mark" aria-hidden="true">UiTM</span>
				<span class="brand__text">
					<strong>Bahagian Pengurusan Kenderaan</strong>
					<span>Pejabat Pembangunan Infrastruktur &amp; Infostruktur (PPII)</span>
				</span>
			</a>
			<nav aria-label="Navigasi utama">
				<ul class="site-nav">
					<li><a class="<?= $currentPage === 'form.php' ? 'is-active' : '' ?>" href="form.php">Borang Sewaan</a></li>
					<li><a class="<?= $currentPage === 'my_profile.php' ? 'is-active' : '' ?>" href="my_profile.php">Profil Saya</a></li>
				</ul>
			</nav>
		</div>
	</header>
	<main class="page-shell">