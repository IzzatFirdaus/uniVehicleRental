<?php
// src/Views/rental-form.php
// Template for the applicant-facing rental form.
// Inherits $data from RentalFormController::show() / submit() failure path.

declare(strict_types=1);

/** @var array $data */
/** @var array $errors */

$e = fn(string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<!-- TODO: Replace with full form markup (Borang BPKen. PPII/06).
     See legacy /form.html for the original structure.
     Required: header partial, fieldset sections (A/B/C), rate schedule table, footer partial. -->