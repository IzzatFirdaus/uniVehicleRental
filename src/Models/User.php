<?php
// src/Models/User.php
// Reserved for future SSO / auth integration. Out of MVP scope.

declare(strict_types=1);

namespace App\Models;

use PDO;

final class User
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::getConnection();
    }

    /**
     * Find user by staff ID.
     *
     * @param string $staffId
     * @return array|null
     */
    public function findByStaffId(string $staffId): ?array
    {
        // TODO: implement after auth integration
        return null;
    }
}