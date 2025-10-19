<?php

declare(strict_types=1);

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;
use App\Http\Controllers\ShippingRateController;
use App\Services\ShippingRateService;
use App\Services\ZonePricingService;
use App\Repositories\InMemoryRateRepository;
use App\Services\Strategies\StandardRateStrategy;
use App\Services\Strategies\ExpressRateStrategy;

final class ZonePricingControllerTest extends TestCase
{
    private InMemoryRateRepository $repository;
    private ZonePricingService $zonePricingService;

    protected function setUp(): void
    {
        $this->repository = new InMemoryRateRepository();
        $this->zonePricingService = new ZonePricingService();
    }

    private function createController($strategy = null): ShippingRateController
    {
        $service = new ShippingRateService(
            $this->repository,
            $strategy ?? new StandardRateStrategy(),
            $this->zonePricingService
        );
        return new ShippingRateController($service);
    }

    /** @test */
    public function it_applies_domestic_pricing_for_same_state_via_controller(): void
    {
        // Arrange: Both in California (CA)
        $controller = $this->createController();

        $input = [
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '90001',      // Los Angeles, CA
            'destination_zip' => '94102'   // San Francisco, CA
        ];

        // Act
        $response = $controller->calculate($input);

        // Assert: Base rate 7000¢ * 1.0 (domestic) = 7000¢
        $this->assertEquals(7000, $response['amount_cents']);
        $this->assertEquals('domestic', $response['zone']);
    }

    /** @test */
    public function it_applies_regional_pricing_for_nearby_states_via_controller(): void
    {
        // Arrange: California to Nevada (nearby)
        $controller = $this->createController();

        $input = [
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '90001',      // Los Angeles, CA
            'destination_zip' => '89101'   // Las Vegas, NV
        ];

        // Act
        $response = $controller->calculate($input);

        // Assert: Base rate 7000¢ * 1.2 (regional) = 8400¢
        $this->assertEquals(8400, $response['amount_cents']);
        $this->assertEquals('regional', $response['zone']);
    }

    /** @test */
    public function it_applies_national_pricing_for_cross_country_via_controller(): void
    {
        // Arrange: California to New York (cross-country)
        $controller = $this->createController();

        $input = [
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '90001',      // Los Angeles, CA
            'destination_zip' => '10001'   // New York, NY
        ];

        // Act
        $response = $controller->calculate($input);

        // Assert: Base rate 7000¢ * 1.5 (national) = 10500¢
        $this->assertEquals(10500, $response['amount_cents']);
        $this->assertEquals('national', $response['zone']);
    }

    /** @test */
    public function it_applies_international_pricing_via_controller(): void
    {
        // Arrange: US to Mexico
        $controller = $this->createController();

        $input = [
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '90001',      // Los Angeles, CA (US)
            'destination_zip' => '06600'   // Mexico City (MX)
        ];

        // Act
        $response = $controller->calculate($input);

        // Assert: Base rate 7000¢ * 2.5 (international) = 17500¢
        $this->assertEquals(17500, $response['amount_cents']);
        $this->assertEquals('international', $response['zone']);
    }

    /** @test */
    public function zone_pricing_works_with_express_strategy_via_controller(): void
    {
        // Arrange: Express + Regional zone
        $controller = $this->createController(new ExpressRateStrategy());

        $input = [
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '90001',      // CA
            'destination_zip' => '89101'   // NV (regional)
        ];

        // Act
        $response = $controller->calculate($input);

        // Assert: Base 7000¢ * 2.0 (express) * 1.2 (regional) = 16800¢
        $this->assertEquals(16800, $response['amount_cents']);
        $this->assertEquals('express', $response['strategy']);
        $this->assertEquals('regional', $response['zone']);
    }

    /** @test */
    public function domestic_is_cheaper_than_regional_via_controller(): void
    {
        // Arrange
        $controller = $this->createController();

        $domesticInput = [
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '90001',
            'destination_zip' => '94102'  // Same state
        ];

        $regionalInput = [
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '90001',
            'destination_zip' => '89101'  // Nearby state
        ];

        // Act
        $domesticResponse = $controller->calculate($domesticInput);
        $regionalResponse = $controller->calculate($regionalInput);

        // Assert
        $this->assertLessThan(
            $regionalResponse['amount_cents'],
            $domesticResponse['amount_cents']
        );
    }

    /** @test */
    public function international_is_most_expensive_via_controller(): void
    {
        // Arrange
        $controller = $this->createController();

        $nationalInput = [
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '90001',
            'destination_zip' => '10001'  // Cross country
        ];

        $internationalInput = [
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '90001',
            'destination_zip' => '06600'  // Mexico
        ];

        // Act
        $nationalResponse = $controller->calculate($nationalInput);
        $internationalResponse = $controller->calculate($internationalInput);

        // Assert
        $this->assertGreaterThan(
            $nationalResponse['amount_cents'],
            $internationalResponse['amount_cents']
        );
    }
}