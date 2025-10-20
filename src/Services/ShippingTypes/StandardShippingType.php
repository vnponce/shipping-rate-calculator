<?php

declare(strict_types=1);

namespace App\Services\ShippingTypes;

use App\Enums\ShippingType;

final class StandardShippingType implements ShippingTypeInterface
{
    public function apply(int $baseRateCents): int
    {
        // Standard shipping: no modification
        return (int) round($baseRateCents * ShippingType::STANDARD->multiplier());
    }

    public function name(): string
    {
        return ShippingType::STANDARD->value;
    }
}