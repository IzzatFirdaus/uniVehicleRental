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

        // TODO: uncomment once FormValidator is implemented
        // $result = $validator->validate(['applicant_name' => '']);
        // $this->assertFalse($result['valid']);
        // $this->assertArrayHasKey('applicant_name', $result['errors']);

        $this->markTestIncomplete('FormValidator not yet implemented.');
    }

    public function testRejectsPastRentalDate(): void
    {
        // TODO
        $this->markTestIncomplete('FormValidator not yet implemented.');
    }
}