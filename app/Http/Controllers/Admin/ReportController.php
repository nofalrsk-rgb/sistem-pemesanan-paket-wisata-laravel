<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->date_from;
        $to = $request->date_to;
        $payments = Payment::where('status','paid')->when($from,fn($q)=>$q->whereDate('paid_at','>=',$from))->when($to,fn($q)=>$q->whereDate('paid_at','<=',$to));
        $revenue = (clone $payments)->sum('amount');
        $paidCount = (clone $payments)->count();
        $bookings = Booking::with(['user','package'])->when($from,fn($q)=>$q->whereDate('created_at','>=',$from))->when($to,fn($q)=>$q->whereDate('created_at','<=',$to))->latest()->paginate(15)->withQueryString();
        return view('admin.reports.index',compact('revenue','paidCount','bookings','from','to'));
    }
}
