<?php

declare(strict_types=1);

namespace App\Http\Requests;

final class CalculateShippingRequest
{
    private const VALID_CARRIERS = ['fedex', 'ups', 'standard'];
    private const VALID_STRATEGIES = ['standard', 'express', 'economy'];

    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
        $this->validate();
    }

    private function validate(): void
    {
        $required = ['weight_kg', 'distance_km', 'origin_zip', 'destination_zip'];

        foreach ($required as $field) {
            if (!isset($this->data[$field])) {
                throw new \InvalidArgumentException("Field '{$field}' is required");
            }
        }

        if ($this->data['weight_kg'] <= 0) {
            throw new \InvalidArgumentException('Weight must be greater than 0');
        }

        if ($this->data['distance_km'] <= 0) {
            throw new \InvalidArgumentException('Distance must be greater than 0');
        }

        // Validate carrier if provided
        if (isset($this->data['carrier'])) {
            $carrier = strtolower($this->data['carrier']);
            if (!in_array($carrier, self::VALID_CARRIERS)) {
                throw new \InvalidArgumentException(
                    "Invalid carrier. Must be one of: " . implode(', ', self::VALID_CARRIERS)
                );
            }
        }

        // Validate strategy if provided
        if (isset($this->data['strategy'])) {
            $strategy = strtolower($this->data['strategy']);
            if (!in_array($strategy, self::VALID_STRATEGIES)) {
                throw new \InvalidArgumentException(
                    "Invalid strategy. Must be one of: " . implode(', ', self::VALID_STRATEGIES)
                );
            }
        }
    }

    public function weightKg(): float
    {
        return (float) $this->data['weight_kg'];
    }

    public function distanceKm(): float
    {
        return (float) $this->data['distance_km'];
    }

    public function originZip(): string
    {
        return (string) $this->data['origin_zip'];
    }

    public function destinationZip(): string
    {
        return (string) $this->data['destination_zip'];
    }

    public function carrier(): string
    {
        return strtolower($this->data['carrier'] ?? 'standard');
    }

    public function strategy(): string
    {
        return strtolower($this->data['strategy'] ?? 'standard');
    }
}