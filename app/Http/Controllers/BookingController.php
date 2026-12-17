<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use App\Services\BookingService;
use App\Domain\Booking\BookingException;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request, Package $package, BookingService $service)
    {
        $data = $request->validate([
            'travel_date'=>'required|date|after_or_equal:today',
            'participants'=>'required|integer|min:1|max:20',
            'method'=>'required|in:transfer,cash',
            'notes'=>'nullable|string|max:500',
        ]);
        try {
            $booking = $service->book($request->user(), $package, $data);
            return redirect()->route('bookings.mine')->with('success', 'Pemesanan berhasil dibuat: '.$booking->booking_code);
        } catch (BookingException $e) {
            return back()->withErrors(['booking'=>$e->getMessage()])->withInput();
        }
    }

    public function myBookings(Request $request)
    {
        $bookings = Booking::with(['package.destination','payment'])->where('user_id',$request->user()->id)->latest()->paginate(10);
        return view('bookings.mine', compact('bookings'));
    }

    public function cancel(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        if ($booking->status !== 'pending') return back()->withErrors(['booking'=>'Hanya pesanan menunggu yang dapat dibatalkan.']);
        $booking->update(['status'=>'cancelled']);
        return back()->with('success','Pemesanan dibatalkan.');
    }
}
