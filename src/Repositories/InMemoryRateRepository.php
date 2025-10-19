<?php

declare(strict_types=1);

namespace App\Repositories;

final class InMemoryRateRepository implements RateRepositoryInterface
{
    private int $baseRatePerKgCents = 200;  // $2.00 USD = 200 cents
    private int $ratePerKmCents = 50;       // $0.50 USD = 50 cents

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
        return 'Standard';
    }

    public function getEstimatedDeliveryDays(): int
    {
        return 4;
    }

    public function getServiceType(): string
    {
        return 'Standard';
    }
}