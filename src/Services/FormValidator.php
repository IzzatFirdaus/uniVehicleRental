<?php
// src/Services/FormValidator.php
// AUTHORITATIVE server-side validation.
// Client-side validation in public/assets/js/form-validator.js is UX-only.
//
// Field names follow the Bahasa Melayu form field IDs (vehicleType,
// namaPemohon, noPekerja, noTelefon, tarikhSewaan, tempatMenunggu, etc.)
// per docs/ARCHITECTURE.md §6.3.

declare(strict_types=1);

namespace App\Services;

/**
 * Server-side form validation for the rental form POST.
 *
 * Returns a structured result with per-field error messages keyed by the
 * original HTML field name so the client can highlight the right input.
 */
final class FormValidator
{
    /** Required applicant-side fields. */
    private const REQUIRED_FIELDS = [
        'vehicleType',
        'namaPemohon',
        'noPekerja',
        'noTelefon',
        'tarikhSewaan',
        'masaMula',
        'masaTamat',
        'masaBertolak',
        'masaBalik',
        'tempatMenunggu',
        'destinasi',
    ];

    /**
     * Validate POST data. Returns errors keyed by field name.
     *
     * @param array<string, mixed> $data
     * @return array{valid: bool, errors: array<string, string>}
     */
    public function validate(array $data): array
    {
        $errors = [];

        // ---- 1. Required fields present (non-empty after trim) ----
        foreach (self::REQUIRED_FIELDS as $field) {
            $value = $data[$field] ?? null;
            if ($value === null || (is_string($value) && trim($value) === '')) {
                $errors[$field] = 'Wajib diisi.';
            }
        }

        // If required fields are missing, short-circuit before deeper checks.
        if (!empty($errors)) {
            return ['valid' => false, 'errors' => $errors];
        }

        // Rental date boundaries: rental_date >= today, and optional rental_end_date >= rental_date.
        $dateError = $this->validateRentalDate((string) $data['tarikhSewaan']);
        if ($dateError !== null) {
            $errors['tarikhSewaan'] = $dateError;
        }

        if (isset($data['tarikhKembali']) && $data['tarikhKembali'] !== '' && $data['tarikhKembali'] !== null) {
            $rangeError = $this->validateRentalDateRange((string) $data['tarikhSewaan'], (string) $data['tarikhKembali']);
            if ($rangeError !== null) {
                $errors['tarikhKembali'] = $rangeError;
            }
        }

        // ---- 3. time_until > time_from (same-day, no midnight wrap) ----
        $timeError = $this->validateTimeRange(
            (string) ($data['masaMula'] ?? ''),
            (string) ($data['masaTamat'] ?? '')
        );
        if ($timeError !== null) {
            $errors['masaTamat'] = $timeError;
        }

        // Validate non-negative quantities, positive diesel price, and positive rental days.
        $numericChecks = [
            'jarakSebenar'      => 'Jarak',
            'jamSebenar'        => 'Jam',
            'hargaPetrolSemasa' => 'Harga petrol',
        ];
        foreach ($numericChecks as $field => $label) {
            if (!isset($data[$field]) || $data[$field] === '' || $data[$field] === null) {
                continue;
            }
            if (!$this->isNonNegativeNumeric($data[$field])) {
                $errors[$field] = $label . ' mesti berupa nombor bukan negatif.';
            }
        }

        if (isset($data['hargaDieselSemasa']) && $data['hargaDieselSemasa'] !== '' && $data['hargaDieselSemasa'] !== null) {
            if (!$this->isPositiveNumeric($data['hargaDieselSemasa'])) {
                $errors['hargaDieselSemasa'] = 'Harga diesel mestilah melebihi 0.';
            }
        }

        if (isset($data['jumlahHari']) && $data['jumlahHari'] !== '' && $data['jumlahHari'] !== null) {
            if (!$this->isPositiveInteger($data['jumlahHari'])) {
                $errors['jumlahHari'] = 'Jumlah hari mestilah sekurang-kurangnya 1.';
            }
        }

        return ['valid' => empty($errors), 'errors' => $errors];
    }

    /**
     * Rental date must be today or later.
     */
    private function validateRentalDate(string $date): ?string
    {
        $parsed = \DateTime::createFromFormat('Y-m-d', $date);
        if ($parsed === false || $parsed->format('Y-m-d') !== $date) {
            return 'Tarikh tidak sah.';
        }
        $today = new \DateTime('today');
        if ($parsed < $today) {
            return 'Tarikh sewaan mestilah hari ini atau kemudian.';
        }
        return null;
    }

    /**
     * If return date is provided, it must be a valid date and >= rental date.
     */
    private function validateRentalDateRange(string $startDate, string $endDate): ?string
    {
        $start = \DateTime::createFromFormat('Y-m-d', $startDate);
        $end   = \DateTime::createFromFormat('Y-m-d', $endDate);

        if ($end === false || $end->format('Y-m-d') !== $endDate) {
            return 'Tarikh kembali tidak sah.';
        }
        if ($start !== false && $end < $start) {
            return 'Tarikh kembali mestilah sama atau selepas tarikh sewaan.';
        }
        return null;
    }

    /**
     * time_until strictly greater than time_from (both "HH:MM").
     * Validates each value as a real clock time (00:00–23:59) using
     * DateTime::createFromFormat so strings like "25:00" or "09:61" are rejected.
     * Midnight wrap-around is out of scope for MVP per docs §7.
     */
    private function validateTimeRange(string $from, string $until): ?string
    {
        if ($from === '' || $until === '') {
            return null; // handled by required-field pass if applicable
        }
        if (!$this->isValidTime($from) || !$this->isValidTime($until)) {
            return 'Masa tidak sah.';
        }
        if ($until <= $from) {
            return 'Masa tamat mestilah selepas masa mula.';
        }
        return null;
    }

    /**
     * Returns true only if $value is a zero-padded "HH:MM" string representing
     * a real clock time (hours 00–23, minutes 00–59).
     */
    private function isValidTime(string $value): bool
    {
        $parsed = \DateTime::createFromFormat('H:i', $value);
        return $parsed !== false && $parsed->format('H:i') === $value;
    }

    /**
     * Accepts numeric strings, ints, or floats >= 0.
     */
    private function isNonNegativeNumeric(mixed $value): bool
    {
        if (is_int($value) || is_float($value)) {
            return $value >= 0;
        }
        if (is_string($value) && is_numeric($value)) {
            return (float) $value >= 0;
        }
        return false;
    }

    /**
     * Accepts numeric strings, ints, or floats > 0.
     */
    private function isPositiveNumeric(mixed $value): bool
    {
        if (is_int($value) || is_float($value)) {
            return $value > 0;
        }
        if (is_string($value) && is_numeric($value)) {
            return (float) $value > 0;
        }
        return false;
    }

    /**
     * Accepts integers >= 1 or digit-only strings representing an integer >= 1.
     */
    private function isPositiveInteger(mixed $value): bool
    {
        if (is_int($value)) {
            return $value >= 1;
        }
        if (is_string($value) && ctype_digit($value)) {
            return (int) $value >= 1;
        }
        return false;
    }
}