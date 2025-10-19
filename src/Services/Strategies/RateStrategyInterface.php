<?php

declare(strict_types=1);

namespace App\Services\Strategies;

interface RateStrategyInterface
{
    /**
     * Apply strategy multiplier to base rate
     *
     * @param int $baseRateCents Base rate in cents
     * @return int Final rate in cents after strategy applied
     */
    public function apply(int $baseRateCents): int;

    /**
     * Get strategy name
     */
    public function name(): string;
}