<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Http\Requests\CalculateShippingRequest;
use App\Exceptions\InvalidWeightException;
use App\Exceptions\InvalidDistanceException;

final class CalculateShippingRequestTest extends TestCase
{
    /**
     * Create valid input with defaults
     */
    private function validInput(array $overrides = []): array
    {
        return array_merge([
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ], $overrides);
    }

    /**
     * Create input without a specific field
     */
    private function inputWithout(string $field): array
    {
        $input = $this->validInput();
        unset($input[$field]);
        return $input;
    }

    /** @test */
    public function it_creates_request_with_valid_data(): void
    {
        $request = new CalculateShippingRequest($this->validInput());

        $this->assertEquals(10.0, $request->weightKg());
        $this->assertEquals(100.0, $request->distanceKm());
        $this->assertEquals('12345', $request->originZip());
        $this->assertEquals('67890', $request->destinationZip());
    }

    /** @test */
    public function it_throws_exception_when_weight_is_missing(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Field 'weight_kg' is required");

        new CalculateShippingRequest($this->inputWithout('weight_kg'));
    }

    /** @test */
    public function it_throws_exception_when_distance_is_missing(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Field 'distance_km' is required");

        new CalculateShippingRequest($this->inputWithout('distance_km'));
    }

    /** @test */
    public function it_throws_exception_when_weight_is_zero(): void
    {
        $this->expectException(InvalidWeightException::class);
        $this->expectExceptionMessage('Weight must be greater than 0');

        new CalculateShippingRequest($this->validInput(['weight_kg' => 0]));
    }

    /** @test */
    public function it_throws_exception_when_weight_is_negative(): void
    {
        $this->expectException(InvalidWeightException::class);
        $this->expectExceptionMessage('Weight must be greater than 0');

        new CalculateShippingRequest($this->validInput(['weight_kg' => -5]));
    }

    /** @test */
    public function it_throws_exception_when_distance_is_negative(): void
    {
        $this->expectException(InvalidDistanceException::class);
        $this->expectExceptionMessage('Distance must be greater than 0');

        new CalculateShippingRequest($this->validInput(['distance_km' => -100]));
    }

    /** @test */
    public function it_throws_exception_when_origin_zip_is_missing(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Field 'origin_zip' is required");

        new CalculateShippingRequest($this->inputWithout('origin_zip'));
    }

    /** @test */
    public function it_throws_exception_when_destination_zip_is_missing(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Field 'destination_zip' is required");

        new CalculateShippingRequest($this->inputWithout('destination_zip'));
    }
}