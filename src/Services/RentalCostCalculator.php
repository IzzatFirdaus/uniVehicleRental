<?php
// src/Services/RentalCostCalculator.php
// AUTHORITATIVE cost calculation. JS mirror must match exactly.
// See docs/ARCHITECTURE.md §7 for formulas and worked example.

declare(strict_types=1);

namespace App\Services;

/**
 * Pure cost calculation service. No I/O, no side effects.
 *
 * Rounds rental hours UP to the nearest 0.5 hour block, then applies the
 * official UiTM hourly rate. Maintenance cost follows a tiered schedule
 * for multi-day rentals. Fuel cost is linear against diesel price and
 * actual kilometres driven, divided by the vehicle's fuel consumption.
 */
final class RentalCostCalculator
{
    /**
     * Compute the cost breakdown for a rental request.
     *
     * @param float $hours      Actual hours (decimal; will be rounded UP to 0.5 increments)
     * @param float $km         Actual kilometres driven
     * @param float $fuelPrice  Current diesel/petrol price (RM per litre)
     * @param int   $days       Rental duration in days (default 1)
     *
     * @return array{
     *     rental_cost: float,
     *     maintenance_cost: float,
     *     fuel_cost: float,
     *     grand_total: float
     * }
     */
    public function calculate(float $hours, float $km, float $fuelPrice, int $days = 1): array
    {
        // ---- Rental cost: round UP to nearest 0.5h block ----
        // ceil($x * 2) / 2 maps e.g. 30.1 -> 31 half-hour blocks -> 15.5h
        // 30.0 -> 60 half-hour blocks -> 30.0h (unchanged)
        // 30.5 -> 61 half-hour blocks -> 30.5h (unchanged)
        $roundedHours = ceil($hours * 2) / 2;
        $rentalCost   = $roundedHours * HOURLY_RENTAL_RATE;

        // ---- Maintenance cost: tiered per-day formula ----
        // Day 1         : base only
        // Days 2..4     : base + N × MAINTENANCE_DAY_2_TO_4 (N = days-1, capped at 3)
        // Days 5+       : base + 3 × MAINTENANCE_DAY_2_TO_4 + (days-4) × MAINTENANCE_DAY_5_PLUS
        $maintenanceCost = MAINTENANCE_BASE;
        if ($days >= 2) {
            $maintenanceCost += (min($days, 4) - 1) * MAINTENANCE_DAY_2_TO_4;
        }
        if ($days >= 5) {
            $maintenanceCost += ($days - 4) * MAINTENANCE_DAY_5_PLUS;
        }

        // ---- Fuel cost: linear ----
        $fuelCost = ($fuelPrice * $km) / FUEL_CONSUMPTION_KM_PER_LITRE;

        // ---- Grand total ----
        $grandTotal = $rentalCost + $maintenanceCost + $fuelCost;

        return [
            'rental_cost'      => round($rentalCost, 2),
            'maintenance_cost' => round($maintenanceCost, 2),
            'fuel_cost'        => round($fuelCost, 2),
            'grand_total'      => round($grandTotal, 2),
        ];
    }
}