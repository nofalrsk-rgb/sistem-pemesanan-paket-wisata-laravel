<?php

namespace App\Services;

use App\Domain\Booking\Discountable;

class PriceCalculator implements Discountable
{
    public function discountFor(int $participants, float $subtotal): float
    {
        return $participants >= 5 ? $subtotal * 0.05 : 0.0;
    }

    public function total(float $unitPrice, int $participants): float
    {
        $subtotal = $unitPrice * $participants;
        return $subtotal - $this->discountFor($participants, $subtotal);
    }
}
