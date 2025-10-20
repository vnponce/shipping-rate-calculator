<?php

declare(strict_types=1);

namespace App\Services\ShippingTypes;

use App\Enums\ShippingType;

final class EconomyShippingType implements ShippingTypeInterface
{
    public function apply(int $baseRateCents): int
    {
        // Economy shipping: slower but cheaper
        return (int) round($baseRateCents * ShippingType::ECONOMY->multiplier());
    }

    public function name(): string
    {
        return ShippingType::ECONOMY->value;
    }
}