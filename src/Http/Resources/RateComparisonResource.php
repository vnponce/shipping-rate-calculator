<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\CarrierRate;

final class RateComparisonResource
{
    /**
     * Transform array of CarrierRate models to comparison response
     *
     * @param CarrierRate[] $rates
     */
    public static function toArray(array $rates): array
    {
        $formattedRates = array_map(
            fn(CarrierRate $rate) => self::formatRate($rate),
            $rates
        );

        return [
            'rates' => $formattedRates,
            'cheapest' => self::formatRate(self::findCheapest($rates)),
            'fastest' => self::formatRate(self::findFastest($rates)),
        ];
    }

    /**
     * Format individual carrier rate
     */
    private static function formatRate(CarrierRate $rate): array
    {
        return [
            'carrier' => $rate->carrier,
            'amount_cents' => $rate->amountCents,
            'amount_dollars' => $rate->amountDollars(),
            'currency' => $rate->currency,
            'estimated_days' => $rate->estimatedDays,
            'service_type' => $rate->serviceType,
            'weight_kg' => self::formatNumber($rate->weightKg),
            'distance_km' => self::formatNumber($rate->distanceKm),
            'zone' => $rate->zone,
        ];
    }

    /**
     * Find cheapest rate
     */
    private static function findCheapest(array $rates): CarrierRate
    {
        return array_reduce(
            $rates,
            fn($cheapest, $current) =>
            $cheapest === null || $current->amountCents < $cheapest->amountCents
                ? $current
                : $cheapest
        );
    }

    /**
     * Find fastest rate
     */
    private static function findFastest(array $rates): CarrierRate
    {
        return array_reduce(
            $rates,
            fn($fastest, $current) =>
            $fastest === null || $current->estimatedDays < $fastest->estimatedDays
                ? $current
                : $fastest
        );
    }

    /**
     * Format number: show as int if whole number, float otherwise
     */
    private static function formatNumber(float $value): int|float
    {
        return $value == (int)$value ? (int)$value : $value;
    }
}