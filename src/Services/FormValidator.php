<?php
// src/Services/FormValidator.php
// AUTHORITATIVE server-side validation.
// Client-side validation in public/assets/js/form-validator.js is UX-only.

declare(strict_types=1);

namespace App\Services;

final class FormValidator
{
    /**
     * Validate POST data. Returns errors keyed by field name.
     *
     * @param array $data
     * @return array{valid: bool, errors: array<string, string>}
     */
    public function validate(array $data): array
    {
        $errors = [];

        // TODO: implement per PRD.md §4 + ARCHITECTURE.md §7 rules
        // - Required fields present
        // - rental_date not in past
        // - time_until > time_from (same day) OR handle +24h wraparound
        // - numeric fields >= 0
        // - diesel_price > 0 if provided
        // - phone format check
        // - applicant_id non-empty
        // - vehicle_type in {Bas, Lori}

        return ['valid' => empty($errors), 'errors' => $errors];
    }
}