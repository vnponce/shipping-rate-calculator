<?php

declare(strict_types=1);

namespace App\Exceptions;

final class UnsupportedShippingTypeException extends \DomainException
{
    public static function notFound(string $shippingType, array $available): self
    {
        return new self(
            "Shipping type '{$shippingType}' is not supported. Available shipping types: " . implode(', ', $available)
        );
    }
}