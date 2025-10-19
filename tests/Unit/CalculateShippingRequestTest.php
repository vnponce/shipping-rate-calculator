<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Http\Requests\CalculateShippingRequest;

final class CalculateShippingRequestTest extends TestCase
{
    /** @test */
    public function it_creates_request_with_valid_data(): void
    {
        // Arrange & Act
        $request = new CalculateShippingRequest([
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ]);

        // Assert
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

        new CalculateShippingRequest([
            'distance_km' => 100,
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ]);
    }

    /** @test */
    public function it_throws_exception_when_distance_is_missing(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Field 'distance_km' is required");

        new CalculateShippingRequest([
            'weight_kg' => 10,
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ]);
    }

    /** @test */
    public function it_throws_exception_when_weight_is_zero(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Weight must be greater than 0');

        new CalculateShippingRequest([
            'weight_kg' => 0,
            'distance_km' => 100,
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ]);
    }

    /** @test */
    public function it_throws_exception_when_weight_is_negative(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Weight must be greater than 0');

        new CalculateShippingRequest([
            'weight_kg' => -5,
            'distance_km' => 100,
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ]);
    }

    /** @test */
    public function it_throws_exception_when_distance_is_negative(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Distance must be greater than 0');

        new CalculateShippingRequest([
            'weight_kg' => 10,
            'distance_km' => -100,
            'origin_zip' => '12345',
            'destination_zip' => '67890'
        ]);
    }

    /** @test */
    public function it_throws_exception_when_origin_zip_is_missing(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Field 'origin_zip' is required");

        new CalculateShippingRequest([
            'weight_kg' => 10,
            'distance_km' => 100,
            'destination_zip' => '67890'
        ]);
    }

    /** @test */
    public function it_throws_exception_when_destination_zip_is_missing(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Field 'destination_zip' is required");

        new CalculateShippingRequest([
            'weight_kg' => 10,
            'distance_km' => 100,
            'origin_zip' => '12345'
        ]);
    }
}