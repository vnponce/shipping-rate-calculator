<?php

declare(strict_types=1);

namespace Tests\Integration\ShippingRateController;

final class CarrierSelectionTest extends ShippingRateControllerTestCase
{
    /** @test */
    public function it_calculates_standard_carrier(): void
    {
        $response = $this->controller->calculate($this->input(['carrier' => 'standard']));

        $this->assertEquals(7000, $response['amount_cents']);
    }

    /** @test */
    public function it_calculates_fedex_carrier(): void
    {
        $response = $this->controller->calculate($this->input(['carrier' => 'fedex']));

        // FedEx: (10 * 250) + (100 * 60) = 8500¢
        $this->assertEquals(8500, $response['amount_cents']);
    }

    /** @test */
    public function it_calculates_ups_carrier(): void
    {
        $response = $this->controller->calculate($this->input(['carrier' => 'ups']));

        // UPS: (10 * 220) + (100 * 55) = 7700¢
        $this->assertEquals(7700, $response['amount_cents']);
    }

    /** @test */
    public function fedex_costs_more_than_standard(): void
    {
        $standard = $this->controller->calculate($this->input(['carrier' => 'standard']));
        $fedex = $this->controller->calculate($this->input(['carrier' => 'fedex']));

        $this->assertGreaterThan($standard['amount_cents'], $fedex['amount_cents']);
    }

    /** @test */
    public function ups_costs_more_than_standard(): void
    {
        $standard = $this->controller->calculate($this->input(['carrier' => 'standard']));
        $ups = $this->controller->calculate($this->input(['carrier' => 'ups']));

        $this->assertGreaterThan($standard['amount_cents'], $ups['amount_cents']);
    }

    /** @test */
    public function fedex_costs_more_than_ups(): void
    {
        $ups = $this->controller->calculate($this->input(['carrier' => 'ups']));
        $fedex = $this->controller->calculate($this->input(['carrier' => 'fedex']));

        $this->assertGreaterThan($ups['amount_cents'], $fedex['amount_cents']);
    }
}