<?php

declare(strict_types=1);

namespace App\Exceptions;

final class UnsupportedStrategyException extends \DomainException
{
    public static function notFound(string $strategy, array $available): self
    {
        return new self(
            "Strategy '{$strategy}' is not supported. Available strategies: " . implode(', ', $available)
        );
    }
}