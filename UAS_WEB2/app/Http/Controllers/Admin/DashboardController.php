<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Payout;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = Payment::where('status', 'confirmed')->sum('amount');
        
        // Admin profit dan joki payouts dihitung dari total revenue
        // Admin profit: 30% dari total revenue dari pembayaran yang dikonfirmasi
        // Joki payouts: 70% dari total revenue dari pembayaran yang dikonfirmasi
        $adminProfit = (int) round($totalRevenue * 0.3);
        $jokiPayouts = $totalRevenue - $adminProfit;
        $stats = [
            'total_orders'     => Order::count(),
            'pending_orders'   => Order::where('status', 'pending')->count(),
            'active_orders'    => Order::where('status', 'in_progress')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'total_customers'  => User::where('role', 'customer')->count(),
            'total_joki'       => User::where('role', 'joki')->count(),
            'total_revenue'    => $totalRevenue,
             'admin_profit'     => $adminProfit,
            'joki_payouts'     => $jokiPayouts,
        ];

        $recentOrders = Order::with(['customer', 'fromRank', 'toRank', 'joki'])
            ->latest()
            ->take(8)
            ->get();

        $pendingPayments = Payment::with('order.customer')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();
            
        $jokiPayoutList = User::where('role', 'joki')->get()->map(function($joki) {
            // Hitung total order yang sudah selesai/dibayar untuk statistic display
            $totalCompleted = Order::where('joki_id', $joki->id)->where('status', 'completed')->sum('total_price');
            $joki->total_completed_amount = $totalCompleted;
            
            // Hitung actual earnings dari payout yang sudah dibayar
            $paidAmount = Payout::where('joki_id', $joki->id)->where('status', 'paid')->sum('amount');
            $joki->total_earnings = $paidAmount;
            return $joki;
        })->sortByDesc('total_earnings');

        return view('admin.dashboard', compact('stats', 'recentOrders', 'pendingPayments', 'jokiPayoutList'));
    }
}
