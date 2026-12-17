<?php

namespace App\Domain\Booking;

class ManualBookingProcessor extends BookingProcessor
{
    public function channelName(): string { return 'Admin/Offline'; }
}
