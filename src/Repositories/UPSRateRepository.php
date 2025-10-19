<?php

declare(strict_types=1);

namespace App\Repositories;

final class UPSRateRepository implements RateRepositoryInterface
{
    // UPS: Mid-tier pricing - balanced rates and speed
    private int $baseRatePerKgCents = 220;  // $2.20 USD per kg
    private int $ratePerKmCents = 55;       // $0.55 USD per km

    public function getBaseRatePerKg(): int
    {
        return $this->baseRatePerKgCents;
    }

    public function getRatePerKm(): int
    {
        return $this->ratePerKmCents;
    }

    public function getCarrierName(): string
    {
        return 'UPS';
    }

    public function getEstimatedDeliveryDays(): int
    {
        return 3; // Mid-range delivery
    }

    public function getServiceType(): string
    {
        return 'Ground';
    }
}