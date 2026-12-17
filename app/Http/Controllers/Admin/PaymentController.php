<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index() { $payments = Payment::with('booking.user','booking.package')->latest()->paginate(15); return view('admin.payments.index',compact('payments')); }
    public function confirm(Payment $payment)
    {
        if ($payment->status !== 'unpaid') return back()->withErrors(['payment'=>'Pembayaran sudah diproses.']);
        DB::transaction(function () use ($payment) {
            $payment->update(['status'=>'paid','paid_at'=>now()]);
            $payment->booking()->update(['status'=>'confirmed']);
        });
        return back()->with('success','Pembayaran dikonfirmasi.');
    }
}
