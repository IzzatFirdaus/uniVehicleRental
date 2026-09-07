<?php
// public/my_profile.php
// Applicant profile view entry point.

declare(strict_types=1);

require_once __DIR__ . '/../src/Config/bootstrap.php';

use App\Controllers\ProfileController;

(new ProfileController())->show();