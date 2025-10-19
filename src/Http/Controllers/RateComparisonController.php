<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\ShippingRateService;
use App\Services\ZonePricingService;
use App\Repositories\FedExRateRepository;
use App\Repositories\UPSRateRepository;
use App\Http\Requests\CalculateShippingRequest;
use App\Http\Resources\RateComparisonResource;
use App\Services\Strategies\StandardRateStrategy;
use App\Models\CarrierRate;

final class RateComparisonController
{
    private array $carriers;

    public function __construct(
        private readonly ZonePricingService $zonePricingService
    ) {
        // Initialize all carrier repositories
        $this->carriers = [
            new FedExRateRepository(),
            new UPSRateRepository(),
        ];
    }

    /**
     * Compare rates from all carriers
     */
    public function compare(array $input): array
    {
        $request = new CalculateShippingRequest($input);

        $rates = [];

        // Calculate rate for each carrier
        foreach ($this->carriers as $carrierRepository) {
            $service = new ShippingRateService(
                $carrierRepository,
                new StandardRateStrategy(),
                $this->zonePricingService
            );

            $rate = $service->calculate($request);

            $rates[] = new CarrierRate(
                carrier: $carrierRepository->getCarrierName(),
                amountCents: $rate->amountCents,
                currency: $rate->currency,
                estimatedDays: $carrierRepository->getEstimatedDeliveryDays(),
                serviceType: $carrierRepository->getServiceType(),
                weightKg: $rate->weightKg,
                distanceKm: $rate->distanceKm,
                zone: $rate->zone
            );
        }

        // Format response using Resource
        return RateComparisonResource::toArray($rates);
    }
}