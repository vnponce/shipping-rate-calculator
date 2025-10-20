<?php

declare(strict_types=1);

namespace App\Services\Strategies;

use App\Enums\Strategy;

final class EconomyRateStrategy implements RateStrategyInterface
{
    public function apply(int $baseRateCents): int
    {
        // Economy shipping: slower but cheaper
        return (int) round($baseRateCents * Strategy::ECONOMY->multiplier());
    }

    public function name(): string
    {
        return Strategy::ECONOMY->value;
    }
}