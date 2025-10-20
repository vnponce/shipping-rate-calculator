<?php

declare(strict_types=1);

namespace App\Services;

use App\Http\Requests\CalculateShippingRequest;
use App\Models\ShippingRate;
use App\Repositories\RateRepositoryInterface;
use App\Services\Strategies\RateStrategyInterface;
use App\Services\Strategies\StandardRateStrategy;
use App\ValueObjects\ZipCode;

final class ShippingRateService
{
    private RateStrategyInterface $strategy;
    private ?ZonePricingService $zonePricingService;

    public function __construct(
        private readonly RateRepositoryInterface $repository,
        ?RateStrategyInterface $strategy = null,
        ?ZonePricingService $zonePricingService = null
    ) {
        $this->strategy = $strategy ?? new StandardRateStrategy();
        $this->zonePricingService = $zonePricingService;
    }

    public function calculate(CalculateShippingRequest $request): ShippingRate
    {
        $weightKg = $request->weightKg();
        $distanceKm = $request->distanceKm();

        // Get base rates in cents from repository
        $baseRatePerKgCents = $this->repository->getBaseRatePerKg();
        $ratePerKmCents = $this->repository->getRatePerKm();

        // Calculate base amount: (weight * rate_per_kg) + (distance * rate_per_km)
        $baseAmountCents = (int) round(
            ($weightKg * $baseRatePerKgCents) + ($distanceKm * $ratePerKmCents)
        );

        // Apply strategy (standard, express, economy, etc.)
        $afterStrategyAmountCents = $this->strategy->apply($baseAmountCents);

        // Apply zone pricing if service is available
        $zone = 'standard'; // Default
        $finalAmountCents = $afterStrategyAmountCents;

        if ($this->zonePricingService !== null) {
            $originZip = ZipCode::fromString($request->originZip());
            $destinationZip = ZipCode::fromString($request->destinationZip());

            $zone = $this->zonePricingService->determineZone($originZip, $destinationZip);
            $finalAmountCents = $this->zonePricingService->applyZonePricing(
                $afterStrategyAmountCents,
                $zone
            );
        }

        return new ShippingRate(
            amountCents: $finalAmountCents,
            currency: 'USD',
            weightKg: $weightKg,
            distanceKm: $distanceKm,
            shippingType: $this->strategy->name(),
            zone: $zone
        );
    }
}