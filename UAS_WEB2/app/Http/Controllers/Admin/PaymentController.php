<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Payout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['order.customer', 'order.fromRank', 'order.toRank'])
            ->latest()
            ->paginate(15);

        return view('admin.payments.index', compact('payments'));
    }

    public function confirm(Payment $payment)
    {
        // Ensure payment is still pending
        if ($payment->status !== 'pending') {
            return back()->with('error', 'Pembayaran sudah dikonfirmasi atau ditolak sebelumnya.');
        }

        // Ensure the associated order has been completed by the Joki before admin can confirm
        if ($payment->order->status !== 'completed') {
            return back()->with('error', 'Order belum selesai oleh Joki. Tidak dapat konfirmasi pembayaran.');
        }
        $payment->update([
            'status'       => 'confirmed',
            'confirmed_at' => now(),
            'confirmed_by' => Auth::id(),
        ]);

        // Update order status to 'paid' after payment confirmation
        $payment->order->update(['status' => 'paid']);

        // Create a payout record for the joki (70% of payment amount) if joki assigned
        $jokiId = $payment->order->joki_id;
        if ($jokiId) {
            Payout::create([
                'joki_id'  => $jokiId,
                'order_id' => $payment->order->id,
                'amount'   => (int) round($payment->amount * 0.7),
                'status'   => 'pending',
                'notes'    => 'Auto-created on payment confirmation',
            ]);
        }

        return back()->with('success', 'Pembayaran dikonfirmasi! Order siap diassign ke Joki.' );
    }

    public function reject(Request $request, Payment $payment)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $payment->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', 'Pembayaran ditolak. Customer akan diberitahu.');
    }
}
