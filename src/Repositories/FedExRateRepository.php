<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\Carrier;

final class FedExRateRepository implements RateRepositoryInterface
{
    private const BASE_RATE_PER_KG_USD = 2.50;
    private const RATE_PER_KM_USD = 0.60;
    private const CENTS_PER_DOLLAR = 100;
    private const ESTIMATED_DELIVERY_DAYS = 2;

    private int $baseRatePerKgCents;
    private int $ratePerKmCents;

    public function __construct()
    {
        $this->baseRatePerKgCents = (int) (self::BASE_RATE_PER_KG_USD * self::CENTS_PER_DOLLAR);
        $this->ratePerKmCents = (int) (self::RATE_PER_KM_USD * self::CENTS_PER_DOLLAR);
    }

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
        return Carrier::FEDEX->displayName();
    }

    public function getEstimatedDeliveryDays(): int
    {
        return self::ESTIMATED_DELIVERY_DAYS;
    }
}