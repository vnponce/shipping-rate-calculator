<?php

declare(strict_types=1);

namespace App\Models;

final class ShippingRate
{
    public function __construct(
        public readonly int $amountCents,
        public readonly string $currency,
        public readonly float $weightKg,
        public readonly float $distanceKm,
        public readonly string $strategy = 'standard',
        public readonly string $zone = 'standard'
    ) {}

    public function amountDollars(): float
    {
        return $this->amountCents / 100;
    }
}