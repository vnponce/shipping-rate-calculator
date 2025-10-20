<?php

declare(strict_types=1);

namespace App\Services\Strategies;

use App\Enums\ShippingType;

final class EconomyRateStrategy implements RateStrategyInterface
{
    public function apply(int $baseRateCents): int
    {
        // Economy shipping: slower but cheaper
        return (int) round($baseRateCents * ShippingType::ECONOMY->multiplier());
    }

    public function name(): string
    {
        return ShippingType::ECONOMY->value;
    }
}