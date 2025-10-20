<?php

declare(strict_types=1);

namespace App\Exceptions;

final class UnsupportedCarrierException extends \DomainException
{
    public static function notFound(string $carrier, array $available): self
    {
        return new self(
            "Carrier '{$carrier}' is not supported. Available carriers: " . implode(', ', $available)
        );
    }
}