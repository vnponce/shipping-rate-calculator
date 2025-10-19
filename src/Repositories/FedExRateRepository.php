<?php

declare(strict_types=1);

namespace App\Repositories;

final class FedExRateRepository implements RateRepositoryInterface
{
    // FedEx: Premium pricing - higher rates, fastest delivery
    private int $baseRatePerKgCents = 250;  // $2.50 USD per kg
    private int $ratePerKmCents = 60;       // $0.60 USD per km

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
        return 'FedEx';
    }

    public function getEstimatedDeliveryDays(): int
    {
        return 2; // Fastest delivery
    }

    public function getServiceType(): string
    {
        return 'Express';
    }
}