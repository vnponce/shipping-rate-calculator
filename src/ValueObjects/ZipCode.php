<?php

declare(strict_types=1);

namespace App\ValueObjects;

final readonly class ZipCode
{
    private function __construct(
        private string $code
    ) {
        $this->validate();
    }

    public static function fromString(string $code): self
    {
        return new self($code);
    }

    private function validate(): void
    {
        if (empty($this->code)) {
            throw new \InvalidArgumentException('Zip code cannot be empty');
        }
    }

    public function toString(): string
    {
        return $this->code;
    }

    /**
     * Detect state from US zip code (simplified mapping)
     */
    public function getState(): string
    {
        // Simplified state detection based on zip code ranges
        $zipPrefix = (int) substr($this->code, 0, 2);

        return match(true) {
            // California: 90000-96699
            $zipPrefix >= 90 && $zipPrefix <= 96 => 'CA',

            // Nevada: 89000-89999
            $zipPrefix === 89 => 'NV',

            // Arizona: 85000-86599
            $zipPrefix === 85 || $zipPrefix === 86 => 'AZ',

            // New York: 10000-14999
            $zipPrefix >= 10 && $zipPrefix <= 14 => 'NY',

            // Florida: 32000-34999
            $zipPrefix >= 32 && $zipPrefix <= 34 => 'FL',

            // Texas: 75000-79999, 88500-88599
            $zipPrefix >= 75 && $zipPrefix <= 79 => 'TX',

            default => 'OTHER'
        };
    }

    /**
     * Check if this is an international zip code (non-US)
     */
    public function isInternational(): bool
    {
        // Mexican zip codes are 5 digits starting with 0
        // This is a simplified check
        if (preg_match('/^0[0-9]{4}$/', $this->code)) {
            return true;
        }

        return false;
    }
}