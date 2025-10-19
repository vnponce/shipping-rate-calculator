<?php

declare(strict_types=1);

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;
use App\Http\Controllers\ShippingRateController;
use App\Services\ShippingRateService;
use App\Repositories\InMemoryRateRepository;
use App\Services\Strategies\StandardRateStrategy;
use App\Services\Strategies\ExpressRateStrategy;
use App\Services\Strategies\EconomyRateStrategy;

final class ShippingRateControllerTest extends TestCase
{
    private InMemoryRateRepository $repository;

    protected function setUp(): void
    {
        $this->repository = new InMemoryRateRepository();
    }

    private function createController($strategy = null): ShippingRateController
    {
        $service = new ShippingRateService($this->repository, $strategy);
        return new ShippingRateController($service);
    }

    /** @test */
    public function it_calculates_shipping_rate_successfully(): void
    {
        // Arrange
        $controller = $this->createController();

        $input = [
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ];

        // Act
        $response = $controller->calculate($input);

        // Assert
        $this->assertIsArray($response);
        $this->assertArrayHasKey('amount_cents', $response);
        $this->assertArrayHasKey('amount_dollars', $response);
        $this->assertArrayHasKey('currency', $response);
        $this->assertArrayHasKey('weight_kg', $response);
        $this->assertArrayHasKey('distance_km', $response);
        $this->assertArrayHasKey('strategy', $response);

        $this->assertGreaterThan(0, $response['amount_cents']);
        $this->assertEquals('USD', $response['currency']);
        $this->assertEquals(10, $response['weight_kg']);
        $this->assertEquals(100, $response['distance_km']);
    }

    /** @test */
    public function it_returns_higher_rate_for_heavier_package(): void
    {
        // Arrange
        $controller = $this->createController();

        $lightPackage = [
            'weight_kg' => 5,
            'distance_km' => 100,
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ];

        $heavyPackage = [
            'weight_kg' => 50,
            'distance_km' => 100,
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ];

        // Act
        $lightResponse = $controller->calculate($lightPackage);
        $heavyResponse = $controller->calculate($heavyPackage);

        // Assert
        $this->assertGreaterThan(
            $lightResponse['amount_cents'],
            $heavyResponse['amount_cents']
        );
    }

    /** @test */
    public function it_validates_required_fields(): void
    {
        // Arrange
        $controller = $this->createController();

        $invalidInput = [
            'distance_km' => 100,
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ];

        // Assert
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Field 'weight_kg' is required");

        // Act
        $controller->calculate($invalidInput);
    }

    // ============================================
    // STRATEGY TESTS (Integration from Controller)
    // ============================================

    /** @test */
    public function it_calculates_standard_rate_via_controller(): void
    {
        // Arrange
        $controller = $this->createController(new StandardRateStrategy());

        $input = [
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ];

        // Act
        $response = $controller->calculate($input);

        // Assert: (10kg * 200¢) + (100km * 50¢) = 7000¢
        $this->assertEquals(7000, $response['amount_cents']);
        $this->assertEquals('standard', $response['strategy']);
    }

    /** @test */
    public function it_calculates_express_rate_via_controller(): void
    {
        // Arrange
        $controller = $this->createController(new ExpressRateStrategy());

        $input = [
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ];

        // Act
        $response = $controller->calculate($input);

        // Assert: 7000¢ * 2 = 14000¢
        $this->assertEquals(14000, $response['amount_cents']);
        $this->assertEquals('express', $response['strategy']);
    }

    /** @test */
    public function it_calculates_economy_rate_via_controller(): void
    {
        // Arrange
        $controller = $this->createController(new EconomyRateStrategy());

        $input = [
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ];

        // Act
        $response = $controller->calculate($input);

        // Assert: 7000¢ * 0.7 = 4900¢
        $this->assertEquals(4900, $response['amount_cents']);
        $this->assertEquals('economy', $response['strategy']);
    }

    /** @test */
    public function express_costs_more_than_standard_via_controller(): void
    {
        // Arrange
        $input = [
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ];

        $standardController = $this->createController(new StandardRateStrategy());
        $expressController = $this->createController(new ExpressRateStrategy());

        // Act
        $standardResponse = $standardController->calculate($input);
        $expressResponse = $expressController->calculate($input);

        // Assert
        $this->assertGreaterThan(
            $standardResponse['amount_cents'],
            $expressResponse['amount_cents']
        );
    }

    /** @test */
    public function economy_costs_less_than_standard_via_controller(): void
    {
        // Arrange
        $input = [
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ];

        $standardController = $this->createController(new StandardRateStrategy());
        $economyController = $this->createController(new EconomyRateStrategy());

        // Act
        $standardResponse = $standardController->calculate($input);
        $economyResponse = $economyController->calculate($input);

        // Assert
        $this->assertLessThan(
            $standardResponse['amount_cents'],
            $economyResponse['amount_cents']
        );
    }

    /** @test */
    public function it_formats_decimal_weights_correctly(): void
    {
        // Arrange
        $controller = $this->createController();

        $input = [
            'weight_kg' => 10.5,  // Decimal weight
            'distance_km' => 100.75,  // Decimal distance
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ];

        // Act
        $response = $controller->calculate($input);

        // Assert: Should preserve decimals
        $this->assertEquals(10.5, $response['weight_kg']);
        $this->assertEquals(100.75, $response['distance_km']);
    }
}