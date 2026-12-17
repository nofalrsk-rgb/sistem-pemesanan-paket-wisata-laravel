<?php

namespace App\Domain\Booking;

trait HasBookingCode
{
    public function bookingCode(): string
    {
        return 'WIS-' . now()->format('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }
}
