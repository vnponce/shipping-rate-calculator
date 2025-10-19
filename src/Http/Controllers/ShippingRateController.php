<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\ShippingRateService;
use App\Http\Requests\CalculateShippingRequest;
use App\Http\Resources\ShippingRateResource;

final class ShippingRateController
{
    public function __construct(
        private readonly ShippingRateService $service
    ) {}

    /**
     * Calculate shipping rate
     *
     * @param array $input Raw input data
     * @return array Formatted response
     */
    public function calculate(array $input): array
    {
        // Validate input (throws exception if invalid)
        $request = new CalculateShippingRequest($input);

        // Calculate rate via service
        $rate = $this->service->calculate($request);

        // Format response using Resource
        return ShippingRateResource::toArray($rate);
    }
}