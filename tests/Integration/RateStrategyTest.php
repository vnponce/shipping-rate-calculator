<?php

declare(strict_types=1);

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;
use App\Services\ShippingRateService;
use App\Repositories\StandardCarrierRepository;
use App\Http\Requests\CalculateShippingRequest;
use App\Services\Strategies\StandardRateStrategy;
use App\Services\Strategies\ExpressRateStrategy;
use App\Services\Strategies\EconomyRateStrategy;

final class RateStrategyTest extends TestCase
{
    private StandardCarrierRepository $repository;
    private array $sampleInput;

    protected function setUp(): void
    {
        $this->repository = new StandardCarrierRepository();

        $this->sampleInput = [
            'weight_kg' => 10.0,
            'distance_km' => 100.0,
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ];
    }

    /** @test */
    public function it_calculates_standard_rate(): void
    {
        // Arrange
        $strategy = new StandardRateStrategy();
        $service = new ShippingRateService($this->repository, $strategy);
        $request = new CalculateShippingRequest($this->sampleInput);

        // Act
        $rate = $service->calculate($request);

        // Assert: Standard rate = (10kg * 200¢) + (100km * 50¢) = 2000 + 5000 = 7000¢
        $this->assertEquals(7000, $rate->amountCents);
        $this->assertEquals('standard', $rate->shippingType);
    }

    /** @test */
    public function it_calculates_express_rate_as_double(): void
    {
        // Arrange
        $strategy = new ExpressRateStrategy();
        $service = new ShippingRateService($this->repository, $strategy);
        $request = new CalculateShippingRequest($this->sampleInput);

        // Act
        $rate = $service->calculate($request);

        // Assert: Express = Standard * 2 = 7000 * 2 = 14000¢
        $this->assertEquals(14000, $rate->amountCents);
        $this->assertEquals('express', $rate->shippingType);
    }

    /** @test */
    public function it_calculates_economy_rate_as_seventy_percent(): void
    {
        // Arrange
        $strategy = new EconomyRateStrategy();
        $service = new ShippingRateService($this->repository, $strategy);
        $request = new CalculateShippingRequest($this->sampleInput);

        // Act
        $rate = $service->calculate($request);

        // Assert: Economy = Standard * 0.7 = 7000 * 0.7 = 4900¢
        $this->assertEquals(4900, $rate->amountCents);
        $this->assertEquals('economy', $rate->shippingType);
    }

    /** @test */
    public function express_costs_more_than_standard(): void
    {
        // Arrange
        $request = new CalculateShippingRequest($this->sampleInput);

        $standardService = new ShippingRateService(
            $this->repository,
            new StandardRateStrategy()
        );

        $expressService = new ShippingRateService(
            $this->repository,
            new ExpressRateStrategy()
        );

        // Act
        $standardRate = $standardService->calculate($request);
        $expressRate = $expressService->calculate($request);

        // Assert
        $this->assertGreaterThan($standardRate->amountCents, $expressRate->amountCents);
    }

    /** @test */
    public function economy_costs_less_than_standard(): void
    {
        // Arrange
        $request = new CalculateShippingRequest($this->sampleInput);

        $standardService = new ShippingRateService(
            $this->repository,
            new StandardRateStrategy()
        );

        $economyService = new ShippingRateService(
            $this->repository,
            new EconomyRateStrategy()
        );

        // Act
        $standardRate = $standardService->calculate($request);
        $economyRate = $economyService->calculate($request);

        // Assert
        $this->assertLessThan($standardRate->amountCents, $economyRate->amountCents);
    }
}