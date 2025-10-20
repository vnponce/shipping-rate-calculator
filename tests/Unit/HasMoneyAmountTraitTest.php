<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Traits\HasMoneyAmount;

final class HasMoneyAmountTraitTest extends TestCase
{
    private function createTestObject(int $amountCents): object
    {
        return new class($amountCents) {
            use HasMoneyAmount;

            public function __construct(
                public readonly int $amountCents
            ) {}
        };
    }

    /** @test */
    public function it_converts_cents_to_dollars(): void
    {
        $object = $this->createTestObject(2599);

        $this->assertEquals(25.99, $object->amountDollars());
    }

    /** @test */
    public function it_converts_zero_cents(): void
    {
        $object = $this->createTestObject(0);

        $this->assertEquals(0.00, $object->amountDollars());
    }

    /** @test */
    public function it_converts_large_amounts(): void
    {
        $object = $this->createTestObject(123456);

        $this->assertEquals(1234.56, $object->amountDollars());
    }

    /** @test */
    public function it_formats_amount_as_currency(): void
    {
        $object = $this->createTestObject(2599);

        $this->assertEquals('$25.99', $object->formatAmount());
    }

    /** @test */
    public function it_formats_zero_amount(): void
    {
        $object = $this->createTestObject(0);

        $this->assertEquals('$0.00', $object->formatAmount());
    }

    /** @test */
    public function it_formats_amount_with_thousands(): void
    {
        $object = $this->createTestObject(123456);

        $this->assertEquals('$1,234.56', $object->formatAmount());
    }

    /** @test */
    public function it_handles_rounding_correctly(): void
    {
        $object = $this->createTestObject(33);

        $this->assertEquals(0.33, $object->amountDollars());
        $this->assertEquals('$0.33', $object->formatAmount());
    }
}