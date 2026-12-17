<?php

namespace Tests\Unit;

use App\Domain\Booking\BookingException;
use App\Services\PriceCalculator;
use PHPUnit\Framework\TestCase;

class PriceCalculatorTest extends TestCase
{
    public function test_it_calculates_total_with_discount(): void
    {
        $calculator = new PriceCalculator();

        $this->assertSame(475000.0, $calculator->total(100000.0, 5));
    }

    public function test_it_calculates_total_without_discount(): void
    {
        $calculator = new PriceCalculator();

        $this->assertSame(400000.0, $calculator->total(100000.0, 4));
    }

    public function test_it_rejects_invalid_unit_price(): void
    {
        $this->expectException(BookingException::class);

        (new PriceCalculator())->total(0.0, 1);
    }

    public function test_it_rejects_invalid_participant_count(): void
    {
        $this->expectException(BookingException::class);

        (new PriceCalculator())->total(100000.0, 21);
    }
}
