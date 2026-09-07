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

        // TODO: uncomment once RentalCostCalculator is implemented
        // $result = $calc->calculate('08:00', '14:00', 30.0, 800, 2.05, 2);
        // $this->assertEquals(1500.00, $result['rentalCost']);
        // $this->assertEquals(300.00,  $result['maintenanceCost']);
        // $this->assertEquals(205.00,  $result['fuelCost']);
        // $this->assertEquals(2005.00, $result['grandTotal']);

        $this->markTestIncomplete('RentalCostCalculator not yet implemented.');
    }
}