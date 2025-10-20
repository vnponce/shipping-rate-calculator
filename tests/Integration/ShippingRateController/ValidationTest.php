<?php

declare(strict_types=1);

namespace Tests\Integration\ShippingRateController;

final class ValidationTest extends ShippingRateControllerTestCase
{
    /** @test */
    public function it_rejects_invalid_carrier(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid carrier');

        $this->controller->calculate($this->input(['carrier' => 'dhl']));
    }

    /** @test */
    public function it_rejects_invalid_strategy(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid strategy');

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
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Weight must be greater than 0');

        $this->controller->calculate($this->input(['weight_kg' => -10]));
    }

    /** @test */
    public function it_rejects_zero_weight(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Weight must be greater than 0');

        $this->controller->calculate($this->input(['weight_kg' => 0]));
    }

    /** @test */
    public function it_rejects_negative_distance(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Distance must be greater than 0');

        $this->controller->calculate($this->input(['distance_km' => -100]));
    }
}