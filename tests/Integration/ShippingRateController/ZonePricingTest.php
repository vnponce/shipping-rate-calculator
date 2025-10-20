<?php

declare(strict_types=1);

namespace Tests\Integration\ShippingRateController;

final class ZonePricingTest extends ShippingRateControllerTestCase
{
    /** @test */
    public function it_applies_domestic_zone_pricing(): void
    {
        // Same state: CA to CA
        $response = $this->controller->calculate($this->input([
            'origin_zip' => '90001',
            'destination_zip' => '94102'
        ]));

        $this->assertEquals('domestic', $response['zone']);
        $this->assertEquals(7000, $response['amount_cents']);
    }

    /** @test */
    public function it_applies_regional_zone_pricing(): void
    {
        // Nearby states: CA to NV
        $response = $this->controller->calculate($this->input([
            'destination_zip' => '89101'  // Las Vegas, NV
        ]));

        $this->assertEquals('regional', $response['zone']);
        $this->assertEquals(8400, $response['amount_cents']);
    }

    /** @test */
    public function it_applies_national_zone_pricing(): void
    {
        // Cross-country: CA to NY
        $response = $this->controller->calculate($this->input([
            'destination_zip' => '10001'  // New York, NY
        ]));

        $this->assertEquals('national', $response['zone']);
        $this->assertEquals(10500, $response['amount_cents']);
    }

    /** @test */
    public function it_applies_international_zone_pricing(): void
    {
        // International: US to Mexico
        $response = $this->controller->calculate($this->input([
            'destination_zip' => '06600'  // Mexico City
        ]));

        $this->assertEquals('international', $response['zone']);
        $this->assertEquals(17500, $response['amount_cents']);
    }

    /** @test */
    public function domestic_is_cheapest(): void
    {
        $domestic = $this->controller->calculate($this->input(['destination_zip' => '94102']));
        $regional = $this->controller->calculate($this->input(['destination_zip' => '89101']));
        $national = $this->controller->calculate($this->input(['destination_zip' => '10001']));
        $international = $this->controller->calculate($this->input(['destination_zip' => '06600']));

        $this->assertLessThan($regional['amount_cents'], $domestic['amount_cents']);
        $this->assertLessThan($national['amount_cents'], $regional['amount_cents']);
        $this->assertLessThan($international['amount_cents'], $national['amount_cents']);
    }

    /** @test */
    public function international_is_most_expensive(): void
    {
        $national = $this->controller->calculate($this->input(['destination_zip' => '10001']));
        $international = $this->controller->calculate($this->input(['destination_zip' => '06600']));

        $this->assertGreaterThan($national['amount_cents'], $international['amount_cents']);
    }
}