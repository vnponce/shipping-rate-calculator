<?php

declare(strict_types=1);

namespace App\ValueObjects;

use App\Exceptions\InvalidZipCodeException;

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
            throw InvalidZipCodeException::empty('unknown');
        }

        // US and Mexico: 5 digits
        if (!preg_match('/^[0-9]{5}$/', $this->code)) {
            throw InvalidZipCodeException::invalidFormat($this->code, 'unknown');
        }
    }

    public function toString(): string
    {
        return $this->code;
    }

    /**
     * Detect state from US zip code
     */
    public function getState(): string
    {
        $zipPrefix = (int) substr($this->code, 0, 2);

        return match(true) {
            $zipPrefix >= 90 && $zipPrefix <= 96 => 'CA',
            $zipPrefix === 89 => 'NV',
            $zipPrefix === 85 || $zipPrefix === 86 => 'AZ',
            $zipPrefix >= 10 && $zipPrefix <= 14 => 'NY',
            $zipPrefix >= 32 && $zipPrefix <= 34 => 'FL',
            $zipPrefix >= 75 && $zipPrefix <= 79 => 'TX',
            default => 'OTHER'
        };
    }

    /**
     * Check if international (Mexican zips start with 0)
     */
    public function isInternational(): bool
    {
        return str_starts_with($this->code, '0');
    }
}