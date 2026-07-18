<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payout;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'joki', 'fromRank', 'toRank', 'payment']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(15);
        $jokis  = User::where('role', 'joki')->get();

        return view('admin.orders.index', compact('orders', 'jokis'));
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'joki', 'fromRank', 'toRank', 'payment', 'review']);
        $jokis = User::where('role', 'joki')->get();
        return view('admin.orders.show', compact('order', 'jokis'));
    }

    public function assignJoki(Request $request, Order $order)
    {
        $request->validate(['joki_id' => 'required|exists:users,id']);

        $order->update([
            'joki_id' => $request->joki_id,
            'status'  => 'in_progress',
            'started_at' => now(),
        ]);

        return back()->with('success', 'Joki berhasil ditugaskan!');
    }

    public function cancel(Order $order)
    {
        $order->update(['status' => 'cancelled']);
        return back()->with('success', 'Order dibatalkan.');
    }

    public function destroy(Order $order)
    {
        Payout::where('order_id', $order->id)->delete();
        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Order berhasil dihapus.');
    }
}
