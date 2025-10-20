<?php

declare(strict_types=1);

namespace App\Exceptions;

final class InvalidZipCodeException extends \DomainException
{
    public static function empty(string $field): self
    {
        return new self("Zip code cannot be empty for field: {$field}");
    }

    public static function invalidFormat(string $zipCode, string $field): self
    {
        return new self("Invalid zip code format for {$field}: '{$zipCode}'");
    }
}