<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\ShippingRateService;
use App\Repositories\RateRepositoryInterface;
use App\Http\Requests\CalculateShippingRequest;
use App\Models\ShippingRate;

final class ShippingRateServiceTest extends TestCase
{
    /** @test */
    public function it_calculates_rate_using_repository_values(): void
    {
        // Arrange: Create a mock repository with known values
        $mockRepository = $this->createMock(RateRepositoryInterface::class);
        $mockRepository->method('getBaseRatePerKg')->willReturn(100);  // $1.00 per kg
        $mockRepository->method('getRatePerKm')->willReturn(50);       // $0.50 per km

        $service = new ShippingRateService($mockRepository);

        $request = new CalculateShippingRequest([
            'weight_kg' => 10,
            'distance_km' => 20,
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ]);

        // Act
        $rate = $service->calculate($request);

        // Assert: (10kg * 100¢) + (20km * 50¢) = 1000¢ + 1000¢ = 2000¢
        $this->assertInstanceOf(ShippingRate::class, $rate);
        $this->assertEquals(2000, $rate->amountCents);
        $this->assertEquals(20.00, $rate->amountDollars());
        $this->assertEquals('USD', $rate->currency);
    }

    /** @test */
    public function it_rounds_fractional_cents_correctly(): void
    {
        // Arrange
        $mockRepository = $this->createMock(RateRepositoryInterface::class);
        $mockRepository->method('getBaseRatePerKg')->willReturn(100);
        $mockRepository->method('getRatePerKm')->willReturn(50);

        $service = new ShippingRateService($mockRepository);

        // Weight that will create fractional cents
        $request = new CalculateShippingRequest([
            'weight_kg' => 1.5,    // 1.5 * 100 = 150
            'distance_km' => 1.3,  // 1.3 * 50 = 65
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ]);

        // Act
        $rate = $service->calculate($request);

        // Assert: 150 + 65 = 215 cents
        $this->assertEquals(215, $rate->amountCents);
    }
}