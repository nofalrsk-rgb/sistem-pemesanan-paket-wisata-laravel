<?php

namespace App\Domain\Booking;

class OnlineBookingProcessor extends BookingProcessor
{
    public function channelName(): string { return 'Website'; }
}
