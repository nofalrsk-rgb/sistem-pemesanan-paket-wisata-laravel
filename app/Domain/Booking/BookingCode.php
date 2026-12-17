<?php

namespace App\Domain\Booking;

final class BookingCode
{
    public static function generate(): string
    {
        return 'WIS-' . now()->format('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }
}
