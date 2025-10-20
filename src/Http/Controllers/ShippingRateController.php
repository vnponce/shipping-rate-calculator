<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Carrier;
use App\Enums\ShippingType;
use App\Services\ShippingRateService;
use App\Services\ZonePricingService;
use App\Repositories\RateRepositoryInterface;
use App\Repositories\StandardCarrierRepository;
use App\Repositories\FedExRateRepository;
use App\Repositories\UPSRateRepository;
use App\Http\Requests\CalculateShippingRequest;
use App\Http\Resources\ShippingRateResource;
use App\Services\ShippingTypes\ShippingTypeInterface;
use App\Services\ShippingTypes\StandardShippingType;
use App\Services\ShippingTypes\ExpressShippingType;
use App\Services\ShippingTypes\EconomyShippingType;

final class ShippingRateController
{
    private array $carriers;

    public function __construct(
        private readonly ZonePricingService $zonePricingService
    ) {
        $this->carriers = [
            Carrier::FEDEX->value => new FedExRateRepository(),
            Carrier::UPS->value => new UPSRateRepository(),
            Carrier::STANDARD->value => new StandardCarrierRepository(),
        ];
    }

    public function calculate(array $input): array
    {
        $request = new CalculateShippingRequest($input);

        $carrier = $this->getCarrier($request->carrier());
        $shippingType = $this->getShippingType($request->shippingType());

        $service = new ShippingRateService(
            $carrier,
            $shippingType,
            $this->zonePricingService
        );

        $rate = $service->calculate($request);

        return ShippingRateResource::toArray($rate);
    }

    private function getCarrier(string $name): RateRepositoryInterface
    {
        return $this->carriers[$name];
    }

    private function getShippingType(string $name): ShippingTypeInterface
    {
        $shippingType = ShippingType::fromValue($name);
        
        return match($shippingType) {
            ShippingType::EXPRESS => new ExpressShippingType(),
            ShippingType::ECONOMY => new EconomyShippingType(),
            ShippingType::STANDARD => new StandardShippingType(),
        };
    }
}