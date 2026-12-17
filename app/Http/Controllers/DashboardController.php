<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Destination;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        if ($request->user()->role === 'admin') {
            $stats = [
                'packages'=>Package::count(),
                'destinations'=>Destination::count(),
                'bookings'=>Booking::count(),
                'revenue'=>Payment::where('status','paid')->sum('amount'),
            ];
            $recent = Booking::with(['user','package'])->latest()->take(8)->get();
        } else {
            $stats = ['packages'=>Package::where('is_active',true)->count(),'destinations'=>Destination::count(),'bookings'=>$request->user()->bookings()->count(),'revenue'=>0];
            $recent = $request->user()->bookings()->with('package')->latest()->take(8)->get();
        }
        return view('dashboard', compact('stats','recent'));
    }
}
