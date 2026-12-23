<?php

namespace Maatify\PostValidatorV2\Tests;

use Maatify\PostValidatorV2\PhoneNumberValidation;
use PHPUnit\Framework\TestCase;

/** Checks the calls PostValidatorMethods makes against the installed libphonenumber. */
final class PhoneNumberValidationTest extends TestCase
{
    public function testAValidNumberIsAcceptedAndFormattedAsE164(): void
    {
        foreach (['01012345678', '+201012345678', '00201012345678', '010 1234-5678'] as $number) {
            $phone = (new PhoneNumberValidation())->SetRegion('EG')->SetNumber($number);
            $this->assertTrue($phone->NumberIsValid(), $number);
            $this->assertSame('+201012345678', $phone->NumberFormatE164(), $number);
        }
    }

    public function testANumberOfTheWrongLengthIsRefused(): void
    {
        foreach (['0101234567', '010123456789'] as $number) {
            $phone = (new PhoneNumberValidation())->SetRegion('EG')->SetNumber($number);
            $this->assertFalse($phone->NumberIsValid(), $number);
        }
    }
}
