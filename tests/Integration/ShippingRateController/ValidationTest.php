<?php

declare(strict_types=1);

namespace Tests\Integration\ShippingRateController;

use App\Exceptions\UnsupportedCarrierException;
use App\Exceptions\UnsupportedStrategyException;
use App\Exceptions\InvalidWeightException;
use App\Exceptions\InvalidDistanceException;
use App\Exceptions\InvalidZipCodeException;

final class ValidationTest extends ShippingRateControllerTestCase
{
    /** @test */
    public function it_rejects_invalid_carrier(): void
    {
        $this->expectException(UnsupportedCarrierException::class);
        $this->expectExceptionMessage("Carrier 'dhl' is not supported");

        $this->controller->calculate($this->input(['carrier' => 'dhl']));
    }

    /** @test */
    public function it_rejects_invalid_strategy(): void
    {
        $this->expectException(UnsupportedStrategyException::class);
        $this->expectExceptionMessage("Strategy 'overnight' is not supported");

        $this->controller->calculate($this->input(['strategy' => 'overnight']));
    }

    /** @test */
    public function it_accepts_case_insensitive_carrier(): void
    {
        $lowercase = $this->controller->calculate($this->input(['carrier' => 'fedex']));
        $uppercase = $this->controller->calculate($this->input(['carrier' => 'FEDEX']));
        $mixedcase = $this->controller->calculate($this->input(['carrier' => 'FedEx']));

        $this->assertEquals($lowercase['amount_cents'], $uppercase['amount_cents']);
        $this->assertEquals($lowercase['amount_cents'], $mixedcase['amount_cents']);
    }

    /** @test */
    public function it_accepts_case_insensitive_strategy(): void
    {
        $lowercase = $this->controller->calculate($this->input(['strategy' => 'express']));
        $uppercase = $this->controller->calculate($this->input(['strategy' => 'EXPRESS']));
        $mixedcase = $this->controller->calculate($this->input(['strategy' => 'Express']));

        $this->assertEquals($lowercase['amount_cents'], $uppercase['amount_cents']);
        $this->assertEquals($lowercase['amount_cents'], $mixedcase['amount_cents']);
    }

    /** @test */
    public function it_rejects_negative_weight(): void
    {
        $this->expectException(InvalidWeightException::class);
        $this->expectExceptionMessage('Weight must be greater than 0, got: -10 kg');

        $this->controller->calculate($this->input(['weight_kg' => -10]));
    }

    /** @test */
    public function it_rejects_zero_weight(): void
    {
        $this->expectException(InvalidWeightException::class);
        $this->expectExceptionMessage('Weight must be greater than 0, got: 0 kg');

        $this->controller->calculate($this->input(['weight_kg' => 0]));
    }

    /** @test */
    public function it_rejects_weight_over_maximum(): void
    {
        $this->expectException(InvalidWeightException::class);
        $this->expectExceptionMessage('Weight cannot exceed 1000 kg, got: 1500 kg');

        $this->controller->calculate($this->input(['weight_kg' => 1500]));
    }

    /** @test */
    public function it_rejects_negative_distance(): void
    {
        $this->expectException(InvalidDistanceException::class);
        $this->expectExceptionMessage('Distance must be greater than 0, got: -100 km');

        $this->controller->calculate($this->input(['distance_km' => -100]));
    }

    /** @test */
    public function it_accepts_maximum_weight(): void
    {
        // Should not throw
        $response = $this->controller->calculate($this->input(['weight_kg' => 1000]));

        $this->assertIsArray($response);
        $this->assertArrayHasKey('amount_cents', $response);
    }

    /** @test */
    public function it_rejects_empty_origin_zip(): void
    {
        $this->expectException(InvalidZipCodeException::class);
        $this->expectExceptionMessage('Zip code cannot be empty for field: origin_zip');

        $this->controller->calculate($this->input(['origin_zip' => '']));
    }

    /** @test */
    public function it_rejects_empty_destination_zip(): void
    {
        $this->expectException(InvalidZipCodeException::class);
        $this->expectExceptionMessage('Zip code cannot be empty for field: destination_zip');

        $this->controller->calculate($this->input(['destination_zip' => '']));
    }

    /** @test */
    public function it_rejects_invalid_zip_format_origin(): void
    {
        $this->expectException(InvalidZipCodeException::class);
        $this->expectExceptionMessage("Invalid zip code format for origin_zip: 'ABC123'");

        $this->controller->calculate($this->input(['origin_zip' => 'ABC123']));
    }

    /** @test */
    public function it_rejects_invalid_zip_format_destination(): void
    {
        $this->expectException(InvalidZipCodeException::class);
        $this->expectExceptionMessage("Invalid zip code format for destination_zip: '123'");

        $this->controller->calculate($this->input(['destination_zip' => '123']));
    }

    /** @test */
    public function it_accepts_valid_5_digit_zip(): void
    {
        $response = $this->controller->calculate($this->input([
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ]));

        $this->assertIsArray($response);
        $this->assertArrayHasKey('amount_cents', $response);
    }

    /** @test */
    public function it_accepts_valid_6_digit_zip(): void
    {
        $response = $this->controller->calculate($this->input([
            'origin_zip' => '123456',
            'destination_zip' => '678901'
        ]));

        $this->assertIsArray($response);
        $this->assertArrayHasKey('amount_cents', $response);
    }

    /** @test */
    public function it_trims_whitespace_from_zips(): void
    {
        $withSpaces = $this->controller->calculate($this->input([
            'origin_zip' => ' 90001 ',
            'destination_zip' => ' 94102 '
        ]));

        $withoutSpaces = $this->controller->calculate($this->input([
            'origin_zip' => '90001',
            'destination_zip' => '94102'
        ]));

        $this->assertEquals($withSpaces['amount_cents'], $withoutSpaces['amount_cents']);
    }
}