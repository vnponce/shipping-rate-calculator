<?php

declare(strict_types=1);

namespace App\Services\Strategies;

final class StandardRateStrategy implements RateStrategyInterface
{
    public function apply(int $baseRateCents): int
    {
        // Standard rate: no modification (1x)
        return $baseRateCents;
    }

    public function name(): string
    {
        return 'standard';
    }
}