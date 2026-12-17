<?php

namespace App\Domain\Booking;

final class BookingPolicy
{
    public const MIN_PARTICIPANTS = 1;
    public const MAX_PARTICIPANTS = 20;

    public static function validParticipants(int $count): bool
    {
        return $count >= self::MIN_PARTICIPANTS && $count <= self::MAX_PARTICIPANTS;
    }
}
