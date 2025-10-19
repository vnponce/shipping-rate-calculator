<?php

declare(strict_types=1);

namespace App\Http\Requests;

final class CalculateShippingRequest
{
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
}