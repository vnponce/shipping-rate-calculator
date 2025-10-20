<?php

declare(strict_types=1);

namespace App\Services\Strategies;

use App\Enums\ShippingType;

final class ExpressRateStrategy implements RateStrategyInterface
{
    public function apply(int $baseRateCents): int
    {
        // Express shipping: faster delivery
        return (int) round($baseRateCents * ShippingType::EXPRESS->multiplier());
    }

    public function name(): string
    {
        return ShippingType::EXPRESS->value;
    }
}