<?php
// src/Services/RentalCostCalculator.php
// AUTHORITATIVE cost calculation. JS mirror must match exactly.
// See docs/ARCHITECTURE.md §7 for formulas and worked example.

declare(strict_types=1);

namespace App\Services;

final class RentalCostCalculator
{
    /**
     * Compute cost breakdown for a rental request.
     *
     * @param string      $timeFrom     "HH:MM"
     * @param string      $timeUntil    "HH:MM"
     * @param float|null  $actualHours  Optional — falls back to timeFrom/timeUntil diff
     * @param int|null    $actualKm
     * @param float|null  $dieselPrice
     * @param int|null    $rentalDays   Used for maintenance tier (default 1)
     * @return array{rentalCost: float, fuelCost: float, maintenanceCost: float, grandTotal: float}
     */
    public function calculate(
        string $timeFrom,
        string $timeUntil,
        ?float $actualHours = null,
        ?int $actualKm = null,
        ?float $dieselPrice = null,
        ?int $rentalDays = 1
    ): array {
        // TODO: implement formulas per ARCHITECTURE.md §7
        // Worked example target: RM 2,005.00 for 30h, 800km, RM 2.05 diesel, 2 days
        return [
            'rentalCost'      => 0.0,
            'fuelCost'        => 0.0,
            'maintenanceCost' => 0.0,
            'grandTotal'      => 0.0,
        ];
    }
}