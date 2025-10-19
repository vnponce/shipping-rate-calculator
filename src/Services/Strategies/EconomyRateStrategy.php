<?php

declare(strict_types=1);

namespace App\Services\Strategies;

final class EconomyRateStrategy implements RateStrategyInterface
{
    private const MULTIPLIER = 0.7;

    public function apply(int $baseRateCents): int
    {
        // Economy shipping: 70% of standard rate
        return (int) round($baseRateCents * self::MULTIPLIER);
    }

    public function name(): string
    {
        return 'economy';
    }
}