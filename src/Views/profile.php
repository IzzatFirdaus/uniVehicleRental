<?php
// src/Views/profile.php
// Template for the applicant profile page.

declare(strict_types=1);

/** @var array $user */

$e = fn(string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<!-- TODO: Replace with profile markup (avatar + full name + matric no + class group).
     See legacy /my_profile.html for the original structure. -->