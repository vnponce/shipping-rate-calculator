<?php

declare(strict_types=1);

namespace App\Exceptions;

final class InvalidDistanceException extends \DomainException
{
    public static function tooLow(float $distance): self
    {
        return new self("Distance must be greater than 0, got: {$distance} km");
    }
}