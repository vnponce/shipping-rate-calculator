<?php

declare(strict_types=1);

namespace App\Services\ShippingTypes;

interface ShippingTypeInterface
{
    /**
     * Apply shipping type multiplier to base rate
     *
     * @param int $baseRateCents Base rate in cents
     * @return int Final rate in cents after shipping type applied
     */
    public function apply(int $baseRateCents): int;

    /**
     * Get shipping type name
     */
    public function name(): string;
}