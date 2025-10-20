<?php

declare(strict_types=1);

namespace Tests\Integration\ShippingRateController;

final class ShippingTypeSelectionTest extends ShippingRateControllerTestCase
{
    /** @test */
    public function it_calculates_standard_shipping_type(): void
    {
        $response = $this->controller->calculate($this->input(['shipping_type' => 'standard']));

        $this->assertEquals(7000, $response['amount_cents']);
        $this->assertEquals('standard', $response['shipping_type']);
    }

    /** @test */
    public function it_calculates_express_shipping_type(): void
    {
        $response = $this->controller->calculate($this->input(['shipping_type' => 'express']));

        // Express: 7000 * 2.0 = 14000¢
        $this->assertEquals(14000, $response['amount_cents']);
        $this->assertEquals('express', $response['shipping_type']);
    }

    /** @test */
    public function it_calculates_economy_shipping_type(): void
    {
        $response = $this->controller->calculate($this->input(['shipping_type' => 'economy']));

        // Economy: 7000 * 0.7 = 4900¢
        $this->assertEquals(4900, $response['amount_cents']);
        $this->assertEquals('economy', $response['shipping_type']);
    }

    /** @test */
    public function express_costs_more_than_standard(): void
    {
        $standard = $this->controller->calculate($this->input(['shipping_type' => 'standard']));
        $express = $this->controller->calculate($this->input(['shipping_type' => 'express']));

        $this->assertGreaterThan($standard['amount_cents'], $express['amount_cents']);
    }

    /** @test */
    public function economy_costs_less_than_standard(): void
    {
        $standard = $this->controller->calculate($this->input(['shipping_type' => 'standard']));
        $economy = $this->controller->calculate($this->input(['shipping_type' => 'economy']));

        $this->assertLessThan($standard['amount_cents'], $economy['amount_cents']);
    }

    /** @test */
    public function express_costs_more_than_economy(): void
    {
        $economy = $this->controller->calculate($this->input(['shipping_type' => 'economy']));
        $express = $this->controller->calculate($this->input(['shipping_type' => 'express']));

        $this->assertGreaterThan($economy['amount_cents'], $express['amount_cents']);
    }
}