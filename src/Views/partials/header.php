<?php
// src/Views/partials/header.php
// Shared <head> + top nav. Required at top of every full-page view.

declare(strict_types=1);

/** @var string $title */
$title = $title ?? 'Borang Sewaan Kenderaan UiTM';
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? 'form.php');
$pageUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
?>
<!DOCTYPE html>
<html lang="ms">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Borang dalam talian sewaan kenderaan rasmi UiTM oleh Bahagian Pengurusan Kenderaan PPII. Isi Borang BPKen. PPII/06 secara dalam talian.">
	<meta name="keywords" content="UiTM, PPII, sewaan kenderaan, borang dalam talian, BPKen PPII/06">
	<link rel="canonical" href="<?= htmlspecialchars($pageUrl, ENT_QUOTES, 'UTF-8') ?>">
	<meta name="theme-color" content="#004d3d">
	<title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
	<link rel="icon" type="image/svg+xml" href="assets/images/favicon.svg">
	<link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon-16x16.png">
	<link rel="apple-touch-icon" sizes="180x180" href="assets/images/apple-touch-icon.png">
	<link rel="manifest" href="assets/images/site.webmanifest">
	<link rel="stylesheet" href="assets/css/main.css">
	<link rel="stylesheet" href="assets/css/form.css">
</head>
<body>
	<a class="skip-link" href="#main-content">Langsung ke kandungan</a>
	<header class="site-header">
		<div class="site-header__inner">
			<a class="brand" href="form.php" aria-label="UiTM PPII, kembali ke borang sewaan">
				<span class="brand__mark" aria-hidden="true">UiTM</span>
				<span class="brand__text">
					<strong>Bahagian Pengurusan Kenderaan</strong>
					<span>Pejabat Pembangunan Infrastruktur &amp; Infostruktur (PPII)</span>
				</span>
			</a>
			<button class="mobile-nav-toggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="site-nav-list">
				<span class="mobile-nav-toggle__bar" aria-hidden="true"></span>
				<span class="mobile-nav-toggle__bar" aria-hidden="true"></span>
				<span class="mobile-nav-toggle__bar" aria-hidden="true"></span>
			</button>
			<nav aria-label="Navigasi utama">
				<ul class="site-nav" id="site-nav-list">
					<li><a class="<?= $currentPage === 'form.php' ? 'is-active' : '' ?>" href="form.php">Borang Sewaan</a></li>
					<li><a class="<?= $currentPage === 'my_profile.php' ? 'is-active' : '' ?>" href="my_profile.php">Profil Saya</a></li>
				</ul>
			</nav>
		</div>
	</header>
	<main class="page-shell" id="main-content">