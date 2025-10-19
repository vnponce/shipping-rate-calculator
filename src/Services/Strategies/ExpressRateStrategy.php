<?php

declare(strict_types=1);

namespace App\Services\Strategies;

final class ExpressRateStrategy implements RateStrategyInterface
{
    private const MULTIPLIER = 2.0;

    public function apply(int $baseRateCents): int
    {
        // Express shipping: 2x the standard rate
        return (int) round($baseRateCents * self::MULTIPLIER);
    }

    public function name(): string
    {
        return 'express';
    }
}