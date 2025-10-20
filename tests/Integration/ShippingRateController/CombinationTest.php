<?php

declare(strict_types=1);

namespace Tests\Integration\ShippingRateController;

final class CombinationTest extends ShippingRateControllerTestCase
{
    /** @test */
    public function it_combines_fedex_express_domestic(): void
    {
        $response = $this->controller->calculate($this->input([
            'carrier' => 'fedex',
            'shipping_type' => 'express'
        ]));

        // FedEx: 8500¢ * 2.0 (express) = 17000¢
        $this->assertEquals(17000, $response['amount_cents']);
        $this->assertEquals('express', $response['shipping_type']);
        $this->assertEquals('domestic', $response['zone']);
    }

    /** @test */
    public function it_combines_ups_economy_regional(): void
    {
        $response = $this->controller->calculate($this->input([
            'carrier' => 'ups',
            'shipping_type' => 'economy',
            'destination_zip' => '89101'  // Regional
        ]));

        // UPS: 7700¢ * 0.7 (economy) * 1.2 (regional) = 6468¢
        $this->assertEquals(6468, $response['amount_cents']);
        $this->assertEquals('economy', $response['shipping_type']);
        $this->assertEquals('regional', $response['zone']);
    }

    /** @test */
    public function it_combines_standard_express_national(): void
    {
        $response = $this->controller->calculate($this->input([
            'carrier' => 'standard',
            'shipping_type' => 'express',
            'destination_zip' => '10001'  // National
        ]));

        // Standard: 7000¢ * 2.0 (express) * 1.5 (national) = 21000¢
        $this->assertEquals(21000, $response['amount_cents']);
        $this->assertEquals('express', $response['shipping_type']);
        $this->assertEquals('national', $response['zone']);
    }

    /** @test */
    public function it_combines_fedex_economy_international(): void
    {
        $response = $this->controller->calculate($this->input([
            'carrier' => 'fedex',
            'shipping_type' => 'economy',
            'destination_zip' => '06600'  // International
        ]));

        // FedEx: 8500¢ * 0.7 (economy) * 2.5 (international) = 14875¢
        $this->assertEquals(14875, $response['amount_cents']);
        $this->assertEquals('economy', $response['shipping_type']);
        $this->assertEquals('international', $response['zone']);
    }

    /** @test */
    public function international_express_is_most_expensive(): void
    {
        $domesticStandard = $this->controller->calculate($this->input([
            'carrier' => 'standard',
            'shipping_type' => 'standard'
        ]));

        $internationalExpress = $this->controller->calculate($this->input([
            'carrier' => 'fedex',
            'shipping_type' => 'express',
            'destination_zip' => '06600'
        ]));

        $this->assertGreaterThan(
            $domesticStandard['amount_cents'],
            $internationalExpress['amount_cents']
        );
    }
}