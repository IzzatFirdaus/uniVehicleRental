<?php
// tests/Unit/RentalCostCalculatorTest.php
// Reserved for PHPUnit. Run via: vendor/bin/phpunit tests/Unit

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\RentalCostCalculator;
use PHPUnit\Framework\TestCase;

final class RentalCostCalculatorTest extends TestCase
{
    /**
     * Worked example from ARCHITECTURE.md §7.
     * Inputs: 30 hours, 800 km, RM 2.05 diesel, 2 days.
     * Expected: RM 1,500 rental + RM 300 maintenance + RM 205 fuel = RM 2,005 total.
     */
    public function testWorkedExample(): void
    {
        $calc = new RentalCostCalculator();
        $result = $calc->calculate(30.0, 800.0, 2.05, 2);

        $this->assertSame(1500.00, $result['rental_cost']);
        $this->assertSame(300.00,  $result['maintenance_cost']);
        $this->assertSame(205.00,  $result['fuel_cost']);
        $this->assertSame(2005.00, $result['grand_total']);
    }

    public function testRoundsUpToNearestHalfHour(): void
    {
        $calc = new RentalCostCalculator();
        // 4.25 hours -> 4.5 hours -> RM 225 rental
        $result = $calc->calculate(4.25, 100.0, 2.0, 1);
        $this->assertSame(225.0, $result['rental_cost']);
    }

    public function testMaintenanceDayFivePlusTier(): void
    {
        $calc = new RentalCostCalculator();
        // 7 days: 200 + 3*100 + 3*50 = 650
        $result = $calc->calculate(16.0, 50.0, 2.0, 7);
        $this->assertSame(650.0, $result['maintenance_cost']);
    }
}