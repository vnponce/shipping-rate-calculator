<?php

declare(strict_types=1);

namespace App\Repositories;

interface RateRepositoryInterface
{
    /**
     * Get base rate per kg in cents
     */
    public function getBaseRatePerKg(): int;

    /**
     * Get rate per km in cents
     */
    public function getRatePerKm(): int;

    /**
     * Get carrier name
     */
    public function getCarrierName(): string;

    /**
     * Get estimated delivery days
     */
    public function getEstimatedDeliveryDays(): int;

    /**
     * Get service type
     */
    public function getServiceType(): string;
}