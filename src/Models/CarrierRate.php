<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\HasMoneyAmount;

final class CarrierRate
{
    use HasMoneyAmount;

    public function __construct(
        public readonly string $carrier,
        public readonly int $amountCents,
        public readonly string $currency,
        public readonly int $estimatedDays,
        public readonly string $serviceType,
        public readonly float $weightKg,
        public readonly float $distanceKm,
        public readonly string $zone
    ) {}
}