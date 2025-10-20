<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\ShippingRate;

final class ShippingRateResource
{
    /**
     * Transform ShippingRate model to array response
     */
    public static function toArray(ShippingRate $rate): array
    {
        return [
            'amount_cents' => $rate->amountCents,
            'amount_dollars' => $rate->amountDollars(),
            'currency' => $rate->currency,
            'weight_kg' => self::formatNumber($rate->weightKg),
            'distance_km' => self::formatNumber($rate->distanceKm),
            'shipping_type' => $rate->shippingType,
            'zone' => $rate->zone,
        ];
    }

    /**
     * Format number: show as int if whole number, float otherwise
     */
    private static function formatNumber(float $value): int|float
    {
        return $value == (int)$value ? (int)$value : $value;
    }
}