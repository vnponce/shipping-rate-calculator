<?php

declare(strict_types=1);

namespace App\Enums;

enum Strategy: string
{
    case STANDARD = 'standard';
    case EXPRESS = 'express';
    case ECONOMY = 'economy';

    /**
     * Get multiplier for this strategy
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
     * Get all strategy values as array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Check if a string is a valid strategy
     */
    public static function isValid(string $value): bool
    {
        return in_array(strtolower($value), self::values());
    }

    /**
     * Get Strategy enum from string value
     */
    public static function fromValue(string $value): self
    {
        return self::from(strtolower($value));
    }
}