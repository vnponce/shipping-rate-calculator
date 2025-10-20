<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\ValueObjects\ZipCode;
use App\Exceptions\InvalidZipCodeException;

final class ZipCodeTest extends TestCase
{
    /** @test */
    public function it_creates_valid_zip_code(): void
    {
        $zipCode = ZipCode::fromString('90001');

        $this->assertEquals('90001', $zipCode->toString());
    }

    /** @test */
    public function it_rejects_empty_zip_code(): void
    {
        $this->expectException(InvalidZipCodeException::class);

        ZipCode::fromString('');
    }

    /** @test */
    public function it_rejects_invalid_format(): void
    {
        $this->expectException(InvalidZipCodeException::class);

        ZipCode::fromString('ABC123');
    }

    /** @test */
    public function it_rejects_too_short_zip(): void
    {
        $this->expectException(InvalidZipCodeException::class);

        ZipCode::fromString('123');
    }

    /** @test */
    public function it_detects_california_zip(): void
    {
        $zipCode = ZipCode::fromString('90001');

        $this->assertEquals('CA', $zipCode->getState());
    }

    /** @test */
    public function it_detects_nevada_zip(): void
    {
        $zipCode = ZipCode::fromString('89101');

        $this->assertEquals('NV', $zipCode->getState());
    }

    /** @test */
    public function it_detects_new_york_zip(): void
    {
        $zipCode = ZipCode::fromString('10001');

        $this->assertEquals('NY', $zipCode->getState());
    }

    /** @test */
    public function it_detects_unknown_state(): void
    {
        $zipCode = ZipCode::fromString('99999');

        $this->assertEquals('OTHER', $zipCode->getState());
    }

    /** @test */
    public function it_identifies_international_zip(): void
    {
        // Mexican zip codes start with 0
        $zipCode = ZipCode::fromString('06600');

        $this->assertTrue($zipCode->isInternational());
    }

    /** @test */
    public function it_identifies_domestic_zip(): void
    {
        $zipCode = ZipCode::fromString('90001');

        $this->assertFalse($zipCode->isInternational());
    }
}