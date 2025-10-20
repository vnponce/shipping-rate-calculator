<?php

declare(strict_types=1);

namespace App\Services\Strategies;

use App\Enums\Strategy;

final class ExpressRateStrategy implements RateStrategyInterface
{
    public function apply(int $baseRateCents): int
    {
        // Express shipping: faster delivery
        return (int) round($baseRateCents * Strategy::EXPRESS->multiplier());
    }

    public function name(): string
    {
        return Strategy::EXPRESS->value;
    }
}