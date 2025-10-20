<?php

declare(strict_types=1);

namespace App\Traits;

trait HasMoneyAmount
{
    /**
     * Convert cents to dollars
     */
    public function amountDollars(): float
    {
        return $this->amountCents / 100;
    }

    /**
     * Format amount as currency string
     */
    public function formatAmount(): string
    {
        return '$' . number_format($this->amountDollars(), 2);
    }
}