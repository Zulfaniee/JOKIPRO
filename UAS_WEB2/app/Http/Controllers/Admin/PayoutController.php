<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Payout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PayoutController extends Controller
{
    public function index()
    {
        $this->syncConfirmedPayments();

        $payouts = Payout::with(['joki', 'order', 'paidBy'])->latest()->paginate(20);
        return view('admin.payouts.index', compact('payouts'));
    }

    protected function syncConfirmedPayments()
    {
        $confirmedPayments = Payment::where('status', 'confirmed')
            ->whereHas('order', fn($query) => $query->whereNotNull('joki_id'))
            ->whereDoesntHave('order.payout')
            ->with('order')
            ->get();

        foreach ($confirmedPayments as $payment) {
            Payout::create([
                'joki_id'  => $payment->order->joki_id,
                'order_id' => $payment->order->id,
                'amount'   => (int) round($payment->amount * 0.7),
                'status'   => 'pending',
                'notes'    => 'Auto-created from confirmed payment',
            ]);
        }
    }

    public function markPaid(Payout $payout)
    {
        if ($payout->status !== 'pending') {
            return back()->with('error', 'Payout sudah ditandai dibayar.');
        }

        $payout->update([
            'status'  => 'paid',
            'paid_at' => now(),
            'paid_by' => Auth::id(),
        ]);

        return back()->with('success', 'Payout ditandai sebagai dibayar.');
    }
}
