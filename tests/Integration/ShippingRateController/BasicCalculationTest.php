<?php

declare(strict_types=1);

namespace Tests\Integration\ShippingRateController;

final class BasicCalculationTest extends ShippingRateControllerTestCase
{
    /** @test */
    public function it_calculates_rate_with_defaults(): void
    {
        $response = $this->controller->calculate($this->input());

        $this->assertIsArray($response);
        $this->assertArrayHasKey('amount_cents', $response);
        $this->assertArrayHasKey('shipping_type', $response);
        $this->assertArrayHasKey('zone', $response);
        $this->assertEquals('standard', $response['shipping_type']);
        $this->assertEquals('domestic', $response['zone']);
    }

    /** @test */
    public function it_validates_required_weight(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Field 'weight_kg' is required");

        $this->controller->calculate($this->inputWithout('weight_kg'));
    }

    /** @test */
    public function it_validates_required_distance(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Field 'distance_km' is required");

        $this->controller->calculate($this->inputWithout('distance_km'));
    }

    /** @test */
    public function it_validates_required_origin_zip(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Field 'origin_zip' is required");

        $this->controller->calculate($this->inputWithout('origin_zip'));
    }

    /** @test */
    public function it_validates_required_destination_zip(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Field 'destination_zip' is required");

        $this->controller->calculate($this->inputWithout('destination_zip'));
    }

    /** @test */
    public function heavier_packages_cost_more(): void
    {
        $light = $this->controller->calculate($this->input(['weight_kg' => 5]));
        $heavy = $this->controller->calculate($this->input(['weight_kg' => 50]));

        $this->assertGreaterThan($light['amount_cents'], $heavy['amount_cents']);
    }

    /** @test */
    public function longer_distances_cost_more(): void
    {
        $short = $this->controller->calculate($this->input(['distance_km' => 50]));
        $long = $this->controller->calculate($this->input(['distance_km' => 500]));

        $this->assertGreaterThan($short['amount_cents'], $long['amount_cents']);
    }
}