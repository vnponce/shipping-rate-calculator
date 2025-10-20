<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\HasMoneyAmount;
use App\Enums\Strategy;

final class ShippingRate
{
    use HasMoneyAmount;

    public function __construct(
        public readonly int $amountCents,
        public readonly string $currency,
        public readonly float $weightKg,
        public readonly float $distanceKm,
        public readonly string $strategy = Strategy::STANDARD->value,
        public readonly string $zone = 'standard'
    ) {}
}