<?php

namespace App\Http\Controllers\Joki;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEarnings = Payout::where('joki_id', Auth::id())
            ->whereIn('status', ['pending', 'paid'])
            ->sum('amount');

        $stats = [
            'active'    => Order::where('joki_id', Auth::id())->where('status', 'in_progress')->count(),
            'completed' => Order::where('joki_id', Auth::id())->where('status', 'completed')->count(),
            'pending'   => Order::where('status', 'paid')->whereNull('joki_id')->count(),
            'earnings'  => $totalEarnings,
        ];

        $activeOrders = Order::where('joki_id', Auth::id())
            ->whereIn('status', ['in_progress'])
            ->with(['customer', 'fromRank', 'toRank'])
            ->latest()
            ->take(5)
            ->get();

        return view('joki.dashboard', compact('stats', 'activeOrders'));
    }

    public function orders()
    {
        $myOrders = Order::where('joki_id', Auth::id())
            ->with(['customer', 'fromRank', 'toRank'])
            ->latest()
            ->paginate(10);

        return view('joki.orders.index', compact('myOrders'));
    }

    public function show(Order $order)
    {
        abort_if($order->joki_id !== Auth::id(), 403);
        $order->load(['customer', 'fromRank', 'toRank', 'payment']);
        return view('joki.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        abort_if($order->joki_id !== Auth::id(), 403);

        $request->validate([
            'status'    => 'required|in:in_progress,completed',
            'joki_note' => 'nullable|string|max:500',
        ]);

        $data = ['status' => $request->status];

        if ($request->status === 'in_progress' && !$order->started_at) {
            $data['started_at'] = now();
        }

        if ($request->status === 'completed') {
            $data['completed_at'] = now();
        }

        if ($request->filled('joki_note')) {
            $data['joki_note'] = $request->joki_note;
        }

        $order->update($data);

        // Update joki profile stats
        if ($request->status === 'completed') {
            $order->joki->jokiProfile?->increment('total_completed');
        }

        return back()->with('success', 'Status order berhasil diupdate!');
    }

    /**
     * Mark order as completed (confirmation by joki)
     */
    public function completeOrder(Request $request, Order $order)
    {
        // Allow any Joki to complete the order, even if not yet assigned
        if ($order->joki_id && $order->joki_id !== Auth::id()) {
            abort(403);
        }
        // Ensure order is currently in progress and not already completed
        if ($order->status !== 'in_progress') {
            return back()->with('error', 'Order cannot be completed at this stage.');
        }
        $order->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
        // Increment joki profile completed count
        $order->joki?->jokiProfile?->increment('total_completed');
        return back()->with('success', 'Order berhasil ditandai selesai!');
    }

}
