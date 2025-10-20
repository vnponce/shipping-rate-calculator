<?php

declare(strict_types=1);

namespace App\Services;

use App\Http\Requests\CalculateShippingRequest;
use App\Models\ShippingRate;
use App\Repositories\RateRepositoryInterface;
use App\Services\ShippingTypes\ShippingTypeInterface;
use App\Services\ShippingTypes\StandardShippingType;
use App\ValueObjects\ZipCode;

final class ShippingRateService
{
    private ShippingTypeInterface $shippingType;
    private ?ZonePricingService $zonePricingService;

    public function __construct(
        private readonly RateRepositoryInterface $repository,
        ?ShippingTypeInterface $shippingType = null,
        ?ZonePricingService $zonePricingService = null
    ) {
        $this->shippingType = $shippingType ?? new StandardShippingType();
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

        // Apply shipping type (standard, express, economy, etc.)
        $afterShippingTypeAmountCents = $this->shippingType->apply($baseAmountCents);

        // Apply zone pricing if service is available
        $zone = 'standard'; // Default
        $finalAmountCents = $afterShippingTypeAmountCents;

        if ($this->zonePricingService !== null) {
            $originZip = ZipCode::fromString($request->originZip());
            $destinationZip = ZipCode::fromString($request->destinationZip());

            $zone = $this->zonePricingService->determineZone($originZip, $destinationZip);
            $finalAmountCents = $this->zonePricingService->applyZonePricing(
                $afterShippingTypeAmountCents,
                $zone
            );
        }

        return new ShippingRate(
            amountCents: $finalAmountCents,
            currency: 'USD',
            weightKg: $weightKg,
            distanceKm: $distanceKm,
            shippingType: $this->shippingType->name(),
            zone: $zone
        );
    }
}