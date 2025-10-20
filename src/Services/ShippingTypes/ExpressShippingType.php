<?php

declare(strict_types=1);

namespace App\Services\ShippingTypes;

use App\Enums\ShippingType;

final class ExpressShippingType implements ShippingTypeInterface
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