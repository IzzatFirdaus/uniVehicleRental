<?php
// src/Models/RentalForm.php
// Data access object for the rental_forms table.
// All queries use prepared statements with bound parameters (PDO emulation off).
// See sql/schema.sql for the canonical column list.

declare(strict_types=1);

namespace App\Models;

use PDO;
use RuntimeException;

final class RentalForm
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::getConnection();
    }

    /**
     * Build a reference number string from a numeric ID and current year.
     * Format: BK-YYYY-NNNNN (zero-padded 5-digit sequence).
     */
    public function buildReferenceNo(int $id): string
    {
        return sprintf('BK-%d-%05d', (int) date('Y'), $id);
    }

    /**
     * Generate a unique reference number for the current calendar year.
     * Format: BK-YYYY-NNNNN where NNNNN is a zero-padded sequence based on
     * MAX(id) + 1. This is safe for single-instance MySQL deployments; for
     * multi-master setups, switch to a dedicated sequence table.
     *
     * NOTE: This is a *pre-insert* preview. The authoritative reference_no
     * is generated in create() using lastInsertId() to avoid races when
     * two concurrent submissions both see the same MAX(id).
     *
     * @return string
     */
    public function generateReferenceNo(): string
    {
        $year = (int) date('Y');
        $stmt = $this->db->prepare(
            'SELECT COALESCE(MAX(id), 0) + 1 AS next_id FROM rental_forms'
        );
        $stmt->execute();
        $nextId = (int) $stmt->fetchColumn();
        return sprintf('BK-%d-%05d', $year, $nextId);
    }

    /**
     * Insert a new rental form row.
     *
     * Required keys (Bahasa Melayu form field IDs, see ARCHITECTURE.md §6.3):
     *   vehicleType, namaPemohon, noPekerja, noTelefon, tarikhSewaan,
     *   tempatMenunggu, destinasi, masaMula, masaTamat, masaBertolak, masaBalik
     * Optional: registrationNumber, jawatan, bahagian, program, jarakSebenar,
     *   jamSebenar, hargaDieselSemasa, hargaPetrolSemasa, nota, namaPemandu1,
     *   namaPemandu2, tarikhPegawai, ulasanCatatan, tandatangan
     * Calculated (set by controller, optional in payload):
     *   rental_cost, fuel_cost, maintenance_cost, grand_total
     *
     * @param array<string, mixed> $data
     * @return string The generated reference number.
     * @throws RuntimeException on validation or DB failure
     */
    public function create(array $data): string
    {
        // Two-step write wrapped in a transaction:
        //   1. INSERT with a placeholder reference_no (satisfies NOT NULL).
        //   2. UPDATE with the authoritative BK-YYYY-NNNNN derived from lastInsertId().
        // The transaction guarantees no orphan BK-YYYY-PENDING row survives a crash
        // or exception between the two statements.
        $placeholderRef = sprintf('BK-%d-PENDING', (int) date('Y'));

        $sql = 'INSERT INTO rental_forms (
                    reference_no,
                    vehicle_type, registration_number,
                    applicant_name, position, department, programme,
                    applicant_id, contact_phone,
                    rental_date, rental_end_date, time_from, time_until,
                    waiting_place, departure_time, return_time, destination,
                    actual_km, actual_hours,
                    current_diesel_price, current_petrol_price,
                    rental_cost, fuel_cost, maintenance_cost, grand_total,
                    applicant_notes,
                    officer_signature_date, officer_remarks,
                    driver_1_name, driver_2_name,
                    ip_address
                ) VALUES (
                    :reference_no,
                    :vehicle_type, :registration_number,
                    :applicant_name, :position, :department, :programme,
                    :applicant_id, :contact_phone,
                    :rental_date, :rental_end_date, :time_from, :time_until,
                    :waiting_place, :departure_time, :return_time, :destination,
                    :actual_km, :actual_hours,
                    :current_diesel_price, :current_petrol_price,
                    :rental_cost, :fuel_cost, :maintenance_cost, :grand_total,
                    :applicant_notes,
                    :officer_signature_date, :officer_remarks,
                    :driver_1_name, :driver_2_name,
                    :ip_address
                )';

        $stmt = $this->db->prepare($sql);

        $bind = static function (string $key, $value) use ($stmt): void {
            $stmt->bindValue(':' . $key, $value, match (true) {
                is_int($value)   => PDO::PARAM_INT,
                is_bool($value)  => PDO::PARAM_BOOL,
                $value === null  => PDO::PARAM_NULL,
                default          => PDO::PARAM_STR,
            });
        };

        $bind('reference_no',           $placeholderRef);
        $bind('vehicle_type',           (string) ($data['vehicleType'] ?? 'Bas'));
        $bind('registration_number',    $data['registrationNumber'] ?? null);
        $bind('applicant_name',         (string) ($data['namaPemohon'] ?? ''));
        $bind('position',               $data['jawatan'] ?? null);
        $bind('department',             $data['bahagian'] ?? null);
        $bind('programme',              $data['program'] ?? null);
        $bind('applicant_id',           (string) ($data['noPekerja'] ?? ''));
        $bind('contact_phone',          (string) ($data['noTelefon'] ?? ''));
        $bind('rental_date',            (string) ($data['tarikhSewaan'] ?? ''));
        $bind('rental_end_date',        !empty($data['tarikhKembali']) ? (string) $data['tarikhKembali'] : null);
        $bind('time_from',              $this->normaliseTime($data['masaMula'] ?? null));
        $bind('time_until',             $this->normaliseTime($data['masaTamat'] ?? null));
        $bind('waiting_place',          (string) ($data['tempatMenunggu'] ?? ''));
        $bind('departure_time',         $this->normaliseTime($data['masaBertolak'] ?? null));
        $bind('return_time',            $this->normaliseTime($data['masaBalik'] ?? null));
        $bind('destination',            (string) ($data['destinasi'] ?? ''));
        $bind('actual_km',              isset($data['jarakSebenar']) ? (int) $data['jarakSebenar'] : null);
        $bind('actual_hours',           isset($data['jamSebenar']) ? (float) $data['jamSebenar'] : null);
        $bind('current_diesel_price',   isset($data['hargaDieselSemasa']) ? (float) $data['hargaDieselSemasa'] : null);
        $bind('current_petrol_price',   isset($data['hargaPetrolSemasa']) ? (float) $data['hargaPetrolSemasa'] : null);
        $bind('rental_cost',            isset($data['rental_cost']) ? (float) $data['rental_cost'] : null);
        $bind('fuel_cost',              isset($data['fuel_cost']) ? (float) $data['fuel_cost'] : null);
        $bind('maintenance_cost',       isset($data['maintenance_cost']) ? (float) $data['maintenance_cost'] : null);
        $bind('grand_total',            isset($data['grand_total']) ? (float) $data['grand_total'] : null);
        $bind('applicant_notes',        $data['nota'] ?? null);
        $bind('officer_signature_date', !empty($data['tarikhPegawai']) ? (string) $data['tarikhPegawai'] : null);
        $bind('officer_remarks',        $data['ulasanCatatan'] ?? null);
        $bind('driver_1_name',          $data['namaPemandu1'] ?? null);
        $bind('driver_2_name',          $data['namaPemandu2'] ?? null);
        $bind('ip_address',             $data['ip_address'] ?? null);

        $this->db->beginTransaction();
        try {
            if (!$stmt->execute()) {
                throw new RuntimeException('Failed to insert rental form.');
            }

            $newId = (int) $this->db->lastInsertId();
            $referenceNo = $this->buildReferenceNo($newId);

            // Backfill the authoritative reference number.
            $update = $this->db->prepare(
                'UPDATE rental_forms SET reference_no = :ref WHERE id = :id'
            );
            $update->bindValue(':ref', $referenceNo, PDO::PARAM_STR);
            $update->bindValue(':id', $newId, PDO::PARAM_INT);
            $update->execute();

            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw new RuntimeException('Failed to create rental form: ' . $e->getMessage(), 0, $e);
        }

        return $referenceNo;
    }

    /**
     * Find a rental form by primary key.
     *
     * @param int $id
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM rental_forms WHERE id = :id LIMIT 1');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /**
     * Find a rental form by its public reference number (e.g. "BK-2026-00001").
     *
     * @param string $referenceNo
     * @return array<string, mixed>|null
     */
    public function findByReference(string $referenceNo): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM rental_forms WHERE reference_no = :ref LIMIT 1'
        );
        $stmt->bindValue(':ref', $referenceNo, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /**
     * Update officer-side fields (approval status, drivers, remarks, costs).
     *
     * @param int   $id
     * @param array<string, mixed> $data
     * @return bool
     */
    /**
     * Update office-use fields and approval status.
     * Guarded: Requires an explicit officer/admin role or authorized session.
     *
     * @param int                  $id
     * @param array<string, mixed> $data
     * @param string|null          $userRole Explicit role override, or null to check session
     * @return bool
     * @throws \DomainException If unauthorized
     * @throws \InvalidArgumentException If approval_status is invalid
     */
    public function updateOfficerFields(int $id, array $data, ?string $userRole = null): bool
    {
        // Require explicit officer or admin privilege.
        $role = $userRole ?? $_SESSION['user_role'] ?? $_SESSION['user']['role'] ?? null;
        if ($role !== 'Officer' && $role !== 'Admin') {
            throw new \DomainException('Akses ditolak: Hanya pegawai atau pentadbir dibenarkan mengemas kini butiran kelulusan pejabat.');
        }

        $allowedStatuses = ['Pending', 'Approved', 'Rejected'];
        $approvalStatus = (string) ($data['approvalStatus'] ?? 'Pending');
        if (!in_array($approvalStatus, $allowedStatuses, true)) {
            throw new \InvalidArgumentException('Status kelulusan tidak sah: ' . $approvalStatus);
        }

        $sql = 'UPDATE rental_forms SET
                    actual_km              = :actual_km,
                    actual_hours           = :actual_hours,
                    current_diesel_price   = :current_diesel_price,
                    current_petrol_price   = :current_petrol_price,
                    rental_cost            = :rental_cost,
                    fuel_cost              = :fuel_cost,
                    maintenance_cost       = :maintenance_cost,
                    grand_total            = :grand_total,
                    officer_signature_date = :officer_signature_date,
                    officer_remarks        = :officer_remarks,
                    approval_status        = :approval_status,
                    driver_1_name          = :driver_1_name,
                    driver_2_name          = :driver_2_name
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':actual_km',              isset($data['jarakSebenar']) ? (int) $data['jarakSebenar'] : null, PDO::PARAM_INT);
        $stmt->bindValue(':actual_hours',           isset($data['jamSebenar']) ? (float) $data['jamSebenar'] : null);
        $stmt->bindValue(':current_diesel_price',   isset($data['hargaDieselSemasa']) ? (float) $data['hargaDieselSemasa'] : null);
        $stmt->bindValue(':current_petrol_price',   isset($data['hargaPetrolSemasa']) ? (float) $data['hargaPetrolSemasa'] : null);
        $stmt->bindValue(':rental_cost',            isset($data['rental_cost']) ? (float) $data['rental_cost'] : null);
        $stmt->bindValue(':fuel_cost',              isset($data['fuel_cost']) ? (float) $data['fuel_cost'] : null);
        $stmt->bindValue(':maintenance_cost',       isset($data['maintenance_cost']) ? (float) $data['maintenance_cost'] : null);
        $stmt->bindValue(':grand_total',            isset($data['grand_total']) ? (float) $data['grand_total'] : null);
        $stmt->bindValue(':officer_signature_date', !empty($data['tarikhPegawai']) ? (string) $data['tarikhPegawai'] : null);
        $stmt->bindValue(':officer_remarks',        $data['ulasanCatatan'] ?? null);
        $stmt->bindValue(':approval_status',        $approvalStatus);
        $stmt->bindValue(':driver_1_name',          $data['namaPemandu1'] ?? null);
        $stmt->bindValue(':driver_2_name',          $data['namaPemandu2'] ?? null);
        $stmt->bindValue(':id',                     $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    /**
     * Return all rental forms, newest first.
     *
     * @return array<int, array<string, mixed>>
     */
    public function all(): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM rental_forms ORDER BY submitted_at DESC, id DESC'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Normalise a time string to "HH:MM:SS" for MySQL TIME columns.
     * Accepts "HH:MM", "HH:MM:SS", or null/empty.
     */
    private function normaliseTime(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        $value = (string) $value;
        if (preg_match('/^\d{2}:\d{2}$/', $value)) {
            return $value . ':00';
        }
        if (preg_match('/^\d{2}:\d{2}:\d{2}$/', $value)) {
            return $value;
        }
        return null;
    }
}