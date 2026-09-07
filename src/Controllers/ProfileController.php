<?php
// src/Controllers/ProfileController.php
// Renders /my_profile.php with current user information.
// MVP scope: no authentication, so the "current user" is a hard-coded
// placeholder. Replace with the real session lookup once SSO is wired up.

declare(strict_types=1);

namespace App\Controllers;

final class ProfileController
{
    /**
     * GET /my_profile.php — render the profile view.
     */
    public function show(): void
    {
        $user = $this->resolveCurrentUser();
        $title = 'Profil Saya';
        require __DIR__ . '/../Views/partials/header.php';
        require __DIR__ . '/../Views/profile.php';
        require __DIR__ . '/../Views/partials/footer.php';
    }

    /**
     * Return the current user as an associative array.
     *
     * TODO: replace with App\Models\User::findByStaffId($sessionStaffId)
     * once SSO session is available.
     *
     * @return array<string, mixed>
     */
    private function resolveCurrentUser(): array
    {
        return [
            'staff_id'    => '2021601074',
            'full_name'   => 'AHMAD IZZAT FIRDAUS BIN AHMAD ASRI',
            'email'       => 'ahmadizzat@uitm.edu.my',
            'role'        => 'Applicant',
            'class_group' => 'RCS2405A',
            'avatar_url'  => 'https://i.imgur.com/dHCoHUM.jpg',
        ];
    }
}