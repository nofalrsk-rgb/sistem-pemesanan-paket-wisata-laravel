<?php

namespace App\Domain\Booking;

interface Discountable
{
    public function discountFor(int $participants, float $subtotal): float;
}
