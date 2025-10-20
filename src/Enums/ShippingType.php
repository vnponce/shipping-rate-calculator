<?php

declare(strict_types=1);

namespace App\Enums;

enum ShippingType: string
{
    case STANDARD = 'standard';
    case EXPRESS = 'express';
    case ECONOMY = 'economy';

    /**
     * Get multiplier for this shipping type
     */
    public function multiplier(): float
    {
        return match($this) {
            self::STANDARD => 1.0,
            self::EXPRESS => 2.0,
            self::ECONOMY => 0.7,
        };
    }

    /**
     * Get all shipping type values as array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Check if a string is a valid shipping type
     */
    public static function isValid(string $value): bool
    {
        return in_array(strtolower($value), self::values());
    }

    /**
     * Get ShippingType enum from string value
     */
    public static function fromValue(string $value): self
    {
        return self::from(strtolower($value));
    }
}