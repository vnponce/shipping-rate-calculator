<?php

declare(strict_types=1);

namespace App\Services;

use App\ValueObjects\ZipCode;

final class ZonePricingService
{
    private const ZONE_MULTIPLIERS = [
        'domestic' => 1.0,      // Same state
        'regional' => 1.2,      // Nearby states (within region)
        'national' => 1.5,      // Cross-country
        'international' => 2.5, // International shipping
    ];

    // Simplified regional groupings
    private const REGIONS = [
        'west' => ['CA', 'NV', 'AZ', 'OR', 'WA'],
        'east' => ['NY', 'NJ', 'PA', 'MA', 'CT'],
        'south' => ['TX', 'FL', 'GA', 'NC', 'SC'],
    ];

    /**
     * Determine shipping zone between two zip codes
     */
    public function determineZone(ZipCode $origin, ZipCode $destination): string
    {
        // Check if international
        if ($origin->isInternational() || $destination->isInternational()) {
            return 'international';
        }

        $originState = $origin->getState();
        $destinationState = $destination->getState();

        // Same state = domestic
        if ($originState === $destinationState) {
            return 'domestic';
        }

        // Check if states are in same region = regional
        if ($this->areInSameRegion($originState, $destinationState)) {
            return 'regional';
        }

        // Different regions = national
        return 'national';
    }

    /**
     * Get zone multiplier for pricing
     */
    public function getZoneMultiplier(string $zone): float
    {
        return self::ZONE_MULTIPLIERS[$zone] ?? 1.0;
    }

    /**
     * Apply zone pricing to base amount
     */
    public function applyZonePricing(int $baseAmountCents, string $zone): int
    {
        $multiplier = $this->getZoneMultiplier($zone);
        return (int) round($baseAmountCents * $multiplier);
    }

    /**
     * Check if two states are in the same region
     */
    private function areInSameRegion(string $state1, string $state2): bool
    {
        foreach (self::REGIONS as $states) {
            if (in_array($state1, $states) && in_array($state2, $states)) {
                return true;
            }
        }

        return false;
    }
}