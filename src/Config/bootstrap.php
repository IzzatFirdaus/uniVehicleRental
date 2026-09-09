<?php
// src/Config/bootstrap.php
// Single entry for autoloading + global config loading.
// Every public/*.php file starts by requiring this.

declare(strict_types=1);

// Autoload (no Composer — explicit requires for MVP).
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/rates.php';
require_once __DIR__ . '/../Models/Database.php';
require_once __DIR__ . '/../Models/RentalForm.php';
require_once __DIR__ . '/../Services/RentalCostCalculator.php';
require_once __DIR__ . '/../Services/FormValidator.php';
require_once __DIR__ . '/../Controllers/RentalFormController.php';
require_once __DIR__ . '/../Controllers/ProfileController.php';

// Environment defaults.
date_default_timezone_set('Asia/Kuala_Lumpur');

// Global error reporting: defaults to production (errors hidden from users, written to log).
$appEnv = getenv('APP_ENV') ?: 'production';
if ($appEnv === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}

// Session initialization with secure cookie flags for CSRF state.
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
    ]);
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (empty($_SESSION['submission_nonce'])) {
    $_SESSION['submission_nonce'] = bin2hex(random_bytes(16));
}