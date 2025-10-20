<?php

declare(strict_types=1);

namespace App\Enums;

enum Carrier: string
{
    case FEDEX = 'fedex';
    case UPS = 'ups';
    case STANDARD = 'standard';

    /**
     * Get display name for UI
     */
    public function displayName(): string
    {
        return match($this) {
            self::FEDEX => 'FedEx',
            self::UPS => 'UPS',
            self::STANDARD => 'Standard',
        };
    }

    /**
     * Get all carrier values as array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Check if a string is a valid carrier
     */
    public static function isValid(string $value): bool
    {
        return in_array(strtolower($value), self::values());
    }

    /**
     * Get Carrier enum from string value
     */
    public static function fromValue(string $value): self
    {
        return self::from(strtolower($value));
    }
}