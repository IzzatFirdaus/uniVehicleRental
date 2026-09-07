<?php
// public/form.php
// Applicant-facing rental form entry point.
// Renders the form (GET) or handles submission (POST) via RentalFormController.

declare(strict_types=1);

require_once __DIR__ . '/../src/Config/bootstrap.php';

use App\Controllers\RentalFormController;

$controller = new RentalFormController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->submit();
    return;
}

$controller->show();