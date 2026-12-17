<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Package;
use App\Models\User;
use App\Models\Payment;
use App\Domain\Booking\BookingCode;
use App\Domain\Booking\BookingException;
use App\Domain\Booking\BookingRequest;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public function __construct(private PriceCalculator $calculator) {}

    public function book(User $user, Package $package, array $data): Booking
    {
        $request = new BookingRequest((int) $data['participants'], $data['travel_date']);

        if (!$package->is_active) {
            throw new BookingException('Paket wisata sedang tidak tersedia.');
        }
        if ($request->getTravelDate() < now()->toDateString()) {
            throw new BookingException('Tanggal keberangkatan tidak boleh di masa lalu.');
        }

        return DB::transaction(function () use ($user, $package, $data, $request) {
            $lockedPackage = Package::whereKey($package->id)->lockForUpdate()->firstOrFail();
            $alreadyBooked = $lockedPackage->bookings()
                ->whereIn('status', ['pending', 'confirmed'])->sum('participants');

            if ($alreadyBooked + $request->getParticipants() > $lockedPackage->quota) {
                throw new BookingException('Kuota paket tidak mencukupi.');
            }

            $total = $this->calculator->total((float) $lockedPackage->price, $request->getParticipants());
            $booking = Booking::create([
                'user_id' => $user->id,
                'package_id' => $lockedPackage->id,
                'booking_code' => BookingCode::generate(),
                'travel_date' => $request->getTravelDate(),
                'participants' => $request->getParticipants(),
                'total_price' => $total,
                'status' => 'pending',
                'notes' => $data['notes'] ?? null,
            ]);

            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $total,
                'method' => $data['method'] ?? 'transfer',
                'status' => 'unpaid',
            ]);

            return $booking;
        });
    }
}
