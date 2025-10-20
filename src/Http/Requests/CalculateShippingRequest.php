<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Exceptions\InvalidWeightException;
use App\Exceptions\InvalidDistanceException;
use App\Exceptions\InvalidZipCodeException;
use App\Exceptions\UnsupportedCarrierException;
use App\Exceptions\UnsupportedStrategyException;

final class CalculateShippingRequest
{
    private const MAX_WEIGHT_KG = 1000;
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

        // Validate weight
        $weight = (float) $this->data['weight_kg'];
        if ($weight <= 0) {
            throw InvalidWeightException::tooLow($weight);
        }
        if ($weight > self::MAX_WEIGHT_KG) {
            throw InvalidWeightException::tooHigh($weight, self::MAX_WEIGHT_KG);
        }

        // Validate distance
        $distance = (float) $this->data['distance_km'];
        if ($distance <= 0) {
            throw InvalidDistanceException::tooLow($distance);
        }

        // Validate origin zip
        $originZip = trim((string) $this->data['origin_zip']);
        if (empty($originZip)) {
            throw InvalidZipCodeException::empty('origin_zip');
        }
        if (!$this->isValidZipFormat($originZip)) {
            throw InvalidZipCodeException::invalidFormat($originZip, 'origin_zip');
        }

        // Validate destination zip
        $destZip = trim((string) $this->data['destination_zip']);
        if (empty($destZip)) {
            throw InvalidZipCodeException::empty('destination_zip');
        }
        if (!$this->isValidZipFormat($destZip)) {
            throw InvalidZipCodeException::invalidFormat($destZip, 'destination_zip');
        }

        // Validate carrier if provided
        if (isset($this->data['carrier'])) {
            $carrier = strtolower($this->data['carrier']);
            if (!in_array($carrier, self::VALID_CARRIERS)) {
                throw UnsupportedCarrierException::notFound($carrier, self::VALID_CARRIERS);
            }
        }

        // Validate strategy if provided
        if (isset($this->data['strategy'])) {
            $strategy = strtolower($this->data['strategy']);
            if (!in_array($strategy, self::VALID_STRATEGIES)) {
                throw UnsupportedStrategyException::notFound($strategy, self::VALID_STRATEGIES);
            }
        }
    }

    private function isValidZipFormat(string $zip): bool
    {
        // Alphanumeric, 5 digits
        return preg_match('/^[0-9]{5}$/', $zip) === 1;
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
        return trim((string) $this->data['origin_zip']);
    }

    public function destinationZip(): string
    {
        return trim((string) $this->data['destination_zip']);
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