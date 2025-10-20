<?php

declare(strict_types=1);

namespace Tests\Integration\ShippingRateController;

use PHPUnit\Framework\TestCase;
use App\Http\Controllers\ShippingRateController;
use App\Services\ZonePricingService;

abstract class ShippingRateControllerTestCase extends TestCase
{
    protected ShippingRateController $controller;

    protected function setUp(): void
    {
        $this->controller = new ShippingRateController(new ZonePricingService());
    }

    /**
     * Create input with defaults (domestic shipping by default)
     *
     * @param array $overrides Override any default value
     */
    protected function input(array $overrides = []): array
    {
        return array_merge([
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '90001',      // Los Angeles, CA
            'destination_zip' => '94102'   // San Francisco, CA (domestic)
        ], $overrides);
    }

    /**
     * Create input without a specific field (for validation tests)
     *
     * @param string $field Field to omit
     */
    protected function inputWithout(string $field): array
    {
        $input = $this->input();
        unset($input[$field]);
        return $input;
    }
}