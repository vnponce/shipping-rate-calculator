<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\ShippingRateService;
use App\Services\ZonePricingService;
use App\Repositories\RateRepositoryInterface;
use App\Repositories\InMemoryRateRepository;
use App\Repositories\FedExRateRepository;
use App\Repositories\UPSRateRepository;
use App\Http\Requests\CalculateShippingRequest;
use App\Http\Resources\ShippingRateResource;
use App\Services\Strategies\RateStrategyInterface;
use App\Services\Strategies\StandardRateStrategy;
use App\Services\Strategies\ExpressRateStrategy;
use App\Services\Strategies\EconomyRateStrategy;

final class ShippingRateController
{
    private array $carriers;

    public function __construct(
        private readonly ZonePricingService $zonePricingService
    ) {
        $this->carriers = [
            'fedex' => new FedExRateRepository(),
            'ups' => new UPSRateRepository(),
            'standard' => new InMemoryRateRepository(),
        ];
    }

    /**
     * Calculate shipping rate for specified carrier and strategy
     */
    public function calculate(array $input): array
    {
        $request = new CalculateShippingRequest($input);

        $carrier = $this->getCarrier($request->carrier());
        $strategy = $this->getStrategy($request->strategy());

        $service = new ShippingRateService(
            $carrier,
            $strategy,
            $this->zonePricingService
        );

        $rate = $service->calculate($request);

        return ShippingRateResource::toArray($rate);
    }

    private function getCarrier(string $name): RateRepositoryInterface
    {
        return $this->carriers[$name];
    }

    private function getStrategy(string $name): RateStrategyInterface
    {
        return match($name) {
            'express' => new ExpressRateStrategy(),
            'economy' => new EconomyRateStrategy(),
            'standard' => new StandardRateStrategy(),
        };
    }
}