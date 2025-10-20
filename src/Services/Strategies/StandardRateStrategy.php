<?php

declare(strict_types=1);

namespace App\Services\Strategies;

use App\Enums\Strategy;

final class StandardRateStrategy implements RateStrategyInterface
{
    public function apply(int $baseRateCents): int
    {
        // Standard rate: no modification
        return (int) round($baseRateCents * Strategy::STANDARD->multiplier());
    }

    public function name(): string
    {
        return Strategy::STANDARD->value;
    }
}