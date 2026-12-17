<?php

namespace App\Domain\Booking;

abstract class BookingProcessor
{
    use HasBookingCode;

    abstract public function channelName(): string;

    public function createCode(): string
    {
        return $this->bookingCode();
    }
}
