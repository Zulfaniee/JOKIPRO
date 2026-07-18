@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="page-title">Dashboard Admin</div>
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div class="stat-value">{{ $stats['total_orders'] }}</div>
            <div class="stat-label">Total Orders</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">⏳</div>
            <div class="stat-value">{{ $stats['pending_orders'] }}</div>
            <div class="stat-label">Pending Orders</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">⚙️</div>
            <div class="stat-value">{{ $stats['active_orders'] }}</div>
            <div class="stat-label">In‑Progress</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">✅</div>
            <div class="stat-value">{{ $stats['completed_orders'] }}</div>
            <div class="stat-label">Completed</div>
        </div>
        <div class="stat-card" style="grid-column: span 2;">
            <div class="stat-icon">💰</div>
            <div class="stat-value">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
            <div class="stat-label">Total Revenue (100%)</div>
        </div>
        <div class="stat-card" style="border-color: var(--success); background: rgba(34,197,94,.05);">
            <div class="stat-icon" style="color: var(--success);">📈</div>
            <div class="stat-value" style="color: var(--success);">Rp {{ number_format($stats['admin_profit'], 0, ',', '.') }}</div>
            <div class="stat-label">Admin Profit (30%)</div>
        </div>
        <div class="stat-card" style="border-color: var(--gold); background: rgba(245,197,24,.05);">
            <div class="stat-icon" style="color: var(--gold);">💸</div>
            <div class="stat-value" style="color: var(--gold);">Rp {{ number_format($stats['joki_payouts'], 0, ',', '.') }}</div>
            <div class="stat-label">Joki Payouts (70%)</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <span>Pendapatan Joki (Payouts)</span>
                <a href="{{ route('admin.payouts.index') }}" class="btn btn-sm btn-outline">Lihat Payouts</a>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Joki</th>
                        <th>Email</th>
                        <th>Total Order (Completed)</th>
                        <th>Total Pendapatan (70%)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jokiPayoutList as $joki)
                        <tr>
                            <td><strong>{{ $joki->name }}</strong></td>
                            <td>{{ $joki->email }}</td>
                            <td>Rp {{ number_format($joki->total_completed_amount, 0, ',', '.') }}</td>
                            <td style="color: var(--gold); font-weight: 700;">Rp {{ number_format($joki->total_earnings, 0, ',', '.') }}</td>
                            <td>
                                <button class="btn btn-sm btn-outline">Tandai Dibayar</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Recent Orders</div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->customer->name ?? '—' }}</td>
                            <td>
                                @php
                                    $status = $order->status;
                                @endphp
                                <span class="badge badge-{{ $status }}">
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </span>
                            </td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">No recent orders</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Pending Payments</div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Requested</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingPayments as $payment)
                        <tr>
                            <td>#{{ $payment->order->id ?? '—' }}</td>
                            <td>{{ $payment->order->customer->name ?? '—' }}</td>
                            <td>{{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td>{{ $payment->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">No pending payments</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
