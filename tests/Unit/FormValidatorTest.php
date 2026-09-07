<?php
// tests/Unit/FormValidatorTest.php
// Reserved for PHPUnit. Run via: vendor/bin/phpunit tests/Unit

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\FormValidator;
use PHPUnit\Framework\TestCase;

final class FormValidatorTest extends TestCase
{
    public function testRejectsEmptyApplicantName(): void
    {
        $validator = new FormValidator();
        $result = $validator->validate([
            'vehicleType'    => 'Bas',
            'namaPemohon'    => '',
            'noPekerja'      => 'S1',
            'noTelefon'      => '0123456789',
            'tarikhSewaan'   => date('Y-m-d'),
            'tempatMenunggu' => 'UiTM',
        ]);
        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('namaPemohon', $result['errors']);
    }

    public function testRejectsPastRentalDate(): void
    {
        $validator = new FormValidator();
        $result = $validator->validate([
            'vehicleType'    => 'Bas',
            'namaPemohon'    => 'Test',
            'noPekerja'      => 'S1',
            'noTelefon'      => '0123456789',
            'tarikhSewaan'   => '2000-01-01',
            'tempatMenunggu' => 'UiTM',
        ]);
        $this->assertFalse($result['valid']);
        $this->assertArrayHasKey('tarikhSewaan', $result['errors']);
    }
}