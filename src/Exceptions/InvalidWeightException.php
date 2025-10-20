<?php

declare(strict_types=1);

namespace App\Exceptions;

final class InvalidWeightException extends \DomainException
{
    public static function tooLow(float $weight): self
    {
        return new self("Weight must be greater than 0, got: {$weight} kg");
    }

    public static function tooHigh(float $weight, float $max): self
    {
        return new self("Weight cannot exceed {$max} kg, got: {$weight} kg");
    }
}