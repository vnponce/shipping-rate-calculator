<?php

declare(strict_types=1);

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;
use App\Http\Controllers\RateComparisonController;
use App\Services\ShippingRateService;
use App\Services\ZonePricingService;
use App\Repositories\FedExRateRepository;
use App\Repositories\UPSRateRepository;
use App\Repositories\USPSRateRepository;
use App\Services\Strategies\StandardRateStrategy;

final class RateComparisonControllerTest extends TestCase
{
    private ZonePricingService $zonePricingService;
    private array $sampleInput;

    protected function setUp(): void
    {
        $this->zonePricingService = new ZonePricingService();

        $this->sampleInput = [
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '90001',
            'destination_zip' => '10001'
        ];
    }

    /** @test */
    public function it_compares_rates_from_multiple_carriers_via_controller(): void
    {
        // Arrange
        $controller = new RateComparisonController($this->zonePricingService);

        // Act
        $response = $controller->compare($this->sampleInput);

        // Assert: Should return rates from all 3 carriers
        $this->assertIsArray($response);
        $this->assertArrayHasKey('rates', $response);
        $this->assertCount(3, $response['rates']);

        // Check each carrier is present
        $carriers = array_column($response['rates'], 'carrier');
        $this->assertContains('FedEx', $carriers);
        $this->assertContains('UPS', $carriers);
        $this->assertContains('USPS', $carriers);
    }

    /** @test */
    public function it_identifies_cheapest_carrier_via_controller(): void
    {
        // Arrange
        $controller = new RateComparisonController($this->zonePricingService);

        // Act
        $response = $controller->compare($this->sampleInput);

        // Assert
        $this->assertArrayHasKey('cheapest', $response);
        $this->assertArrayHasKey('carrier', $response['cheapest']);
        $this->assertArrayHasKey('amount_cents', $response['cheapest']);

        // Verify cheapest is actually the lowest
        $allAmounts = array_column($response['rates'], 'amount_cents');
        $minAmount = min($allAmounts);
        $this->assertEquals($minAmount, $response['cheapest']['amount_cents']);
    }

    /** @test */
    public function it_identifies_fastest_carrier_via_controller(): void
    {
        // Arrange
        $controller = new RateComparisonController($this->zonePricingService);

        // Act
        $response = $controller->compare($this->sampleInput);

        // Assert
        $this->assertArrayHasKey('fastest', $response);
        $this->assertArrayHasKey('carrier', $response['fastest']);
        $this->assertArrayHasKey('estimated_days', $response['fastest']);

        // Verify fastest is actually the quickest
        $allDays = array_column($response['rates'], 'estimated_days');
        $minDays = min($allDays);
        $this->assertEquals($minDays, $response['fastest']['estimated_days']);
    }

    /** @test */
    public function each_carrier_has_different_pricing_via_controller(): void
    {
        // Arrange
        $controller = new RateComparisonController($this->zonePricingService);

        // Act
        $response = $controller->compare($this->sampleInput);

        // Assert: All carriers should have different rates
        $amounts = array_column($response['rates'], 'amount_cents');
        $uniqueAmounts = array_unique($amounts);

        $this->assertCount(3, $uniqueAmounts, 'Each carrier should have different rates');
    }

    /** @test */
    public function rates_include_carrier_specific_details_via_controller(): void
    {
        // Arrange
        $controller = new RateComparisonController($this->zonePricingService);

        // Act
        $response = $controller->compare($this->sampleInput);

        // Assert: Each rate should have required fields
        foreach ($response['rates'] as $rate) {
            $this->assertArrayHasKey('carrier', $rate);
            $this->assertArrayHasKey('amount_cents', $rate);
            $this->assertArrayHasKey('amount_dollars', $rate);
            $this->assertArrayHasKey('currency', $rate);
            $this->assertArrayHasKey('estimated_days', $rate);
            $this->assertArrayHasKey('service_type', $rate);
        }
    }

    /** @test */
    public function usps_is_typically_cheapest_via_controller(): void
    {
        // Arrange
        $controller = new RateComparisonController($this->zonePricingService);

        // Act
        $response = $controller->compare($this->sampleInput);

        // Assert: USPS should be the cheapest (based on our mock rates)
        $this->assertEquals('USPS', $response['cheapest']['carrier']);
    }

    /** @test */
    public function fedex_is_typically_fastest_via_controller(): void
    {
        // Arrange
        $controller = new RateComparisonController($this->zonePricingService);

        // Act
        $response = $controller->compare($this->sampleInput);

        // Assert: FedEx should be fastest (based on our mock rates)
        $this->assertEquals('FedEx', $response['fastest']['carrier']);
    }

    /** @test */
    public function comparison_respects_zone_pricing_via_controller(): void
    {
        // Arrange
        $controller = new RateComparisonController($this->zonePricingService);

        // Domestic shipment
        $domesticInput = [
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '90001',  // CA
            'destination_zip' => '94102' // CA (same state)
        ];

        // National shipment
        $nationalInput = [
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '90001',  // CA
            'destination_zip' => '10001' // NY (cross-country)
        ];

        // Act
        $domesticResponse = $controller->compare($domesticInput);
        $nationalResponse = $controller->compare($nationalInput);

        // Assert: National should be more expensive for all carriers
        foreach ($domesticResponse['rates'] as $index => $domesticRate) {
            $nationalRate = $nationalResponse['rates'][$index];

            $this->assertLessThan(
                $nationalRate['amount_cents'],
                $domesticRate['amount_cents'],
                "{$domesticRate['carrier']} should be cheaper for domestic"
            );
        }
    }
}