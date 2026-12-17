<?php

namespace App\Domain\Booking;

class BookingRequest
{
    private int $participants;
    protected string $travelDate;

    public function __construct(int $participants, string $travelDate)
    {
        $this->setParticipants($participants);
        $this->travelDate = $travelDate;
    }

    public function getParticipants(): int { return $this->participants; }
    public function setParticipants(int $participants): void
    {
        if (!BookingPolicy::validParticipants($participants)) {
            throw new BookingException('Jumlah peserta harus antara 1 sampai 20 orang.');
        }
        $this->participants = $participants;
    }
    public function getTravelDate(): string { return $this->travelDate; }
}
