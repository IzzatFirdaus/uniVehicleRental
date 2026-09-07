<?php
// src/Models/RentalForm.php
// Data access object for the rental_forms table.
// All queries use prepared statements.

declare(strict_types=1);

namespace App\Models;

use PDO;

final class RentalForm
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::getConnection();
    }

    /**
     * Insert a new rental form row.
     *
     * @param array $data  See ARCHITECTURE.md §2.1 for canonical shape
     * @return int         Inserted ID
     */
    public function create(array $data): int
    {
        // TODO: implement prepared INSERT; generate reference_no (BK-YYYY-NNNNN)
        return 0;
    }

    /**
     * Find a rental form by reference number.
     *
     * @param string $referenceNo
     * @return array|null
     */
    public function findByReference(string $referenceNo): ?array
    {
        // TODO: implement prepared SELECT
        return null;
    }

    /**
     * Update officer-side fields (approval status, drivers, remarks, costs).
     *
     * @param int   $id
     * @param array $data
     * @return bool
     */
    public function updateOfficerFields(int $id, array $data): bool
    {
        // TODO: implement prepared UPDATE
        return false;
    }

    /**
     * List all rental forms (admin / officer view).
     *
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function listAll(int $limit = 50, int $offset = 0): array
    {
        // TODO: implement prepared SELECT with LIMIT/OFFSET
        return [];
    }
}