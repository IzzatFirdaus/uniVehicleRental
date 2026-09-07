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
        'tempatMenunggu',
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

        // ---- 2. rental_date >= today ----
        $dateError = $this->validateRentalDate((string) $data['tarikhSewaan']);
        if ($dateError !== null) {
            $errors['tarikhSewaan'] = $dateError;
        }

        // ---- 3. time_until > time_from (same-day, no midnight wrap) ----
        $timeError = $this->validateTimeRange(
            (string) ($data['masaMula'] ?? ''),
            (string) ($data['masaTamat'] ?? '')
        );
        if ($timeError !== null) {
            $errors['masaTamat'] = $timeError;
        }

        // ---- 4. Non-negative numerics (KM / hours / diesel / petrol) ----
        $numericChecks = [
            'jarakSebenar'        => 'Jarak',
            'jamSebenar'          => 'Jam',
            'hargaDieselSemasa'   => 'Harga diesel',
            'hargaPetrolSemasa'   => 'Harga petrol',
        ];
        foreach ($numericChecks as $field => $label) {
            if (!isset($data[$field]) || $data[$field] === '' || $data[$field] === null) {
                continue; // optional office-side fields — skip when absent
            }
            if (!$this->isNonNegativeNumeric($data[$field])) {
                $errors[$field] = $label . ' mesti berupa nombor bukan negatif.';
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
     * time_until strictly greater than time_from (both "HH:MM").
     * Midnight wrap-around is out of scope for MVP per docs §7.
     */
    private function validateTimeRange(string $from, string $until): ?string
    {
        if ($from === '' || $until === '') {
            return null; // handled by required-field pass if applicable
        }
        if (!preg_match('/^\d{2}:\d{2}$/', $from) || !preg_match('/^\d{2}:\d{2}$/', $until)) {
            return 'Masa tidak sah.';
        }
        if (strcmp($until, $from) <= 0) {
            return 'Masa tamat mestilah selepas masa mula.';
        }
        return null;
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
}