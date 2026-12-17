<?php

namespace App\Services;

use App\Domain\Booking\Discountable;
use App\Domain\Booking\BookingException;

class PriceCalculator implements Discountable
{
    public function discountFor(int $participants, float $subtotal): float
    {
        return $participants >= 5 ? $subtotal * 0.05 : 0;
    }

    public function total(float $unitPrice, int $participants): float
    {
        if ($unitPrice <= 0) {
            throw new BookingException('Harga paket tidak valid.');
        }

        if ($participants < 1 || $participants > 20) {
            throw new BookingException('Jumlah peserta harus 1 sampai 20 orang.');
        }

        $subtotal = $unitPrice * $participants;

        $discount = $this->discountFor(
            $participants,
            $subtotal
        );

        return $subtotal - $discount;
    }
}
