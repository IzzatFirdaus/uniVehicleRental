<?php
// src/Controllers/ProfileController.php
// Renders /my_profile.php.

declare(strict_types=1);

namespace App\Controllers;

final class ProfileController
{
    /** GET /my_profile.php — render the profile view. */
    public function show(): void
    {
        // TODO: require __DIR__ . '/../Views/profile.php';
        echo '<!-- Profile view placeholder -->';
    }
}