@extends('layouts.app')

@section('title', 'Dashboard Joki')

@section('content')
<div class="page-title">Dashboard Joki</div>
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">⚔️</div>
        <div class="stat-value">{{ $stats['active'] }}</div>
        <div class="stat-label">Order Aktif</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">✅</div>
        <div class="stat-value">{{ $stats['completed'] }}</div>
        <div class="stat-label">Order Selesai</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">⏳</div>
        <div class="stat-value">{{ $stats['pending'] }}</div>
        <div class="stat-label">Tersedia (Bisa Diambil)</div>
    </div>
    <div class="stat-card" style="border-color: var(--gold); background: rgba(245,197,24,.05);">
        <div class="stat-icon">💰</div>
        <div class="stat-value" style="color: var(--gold);">Rp {{ number_format($stats['earnings'], 0, ',', '.') }}</div>
        <div class="stat-label">Total Pendapatan (70%)</div>
    </div>
</div>

<div class="card">
    <div class="card-header">Order Aktif Terbaru</div>
    <div class="table-wrap">
        @if($activeOrders->isEmpty())
            <p style="color: var(--text-muted); text-align: center; padding: 2rem 0;">Tidak ada order aktif.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Dari Rank</th>
                        <th>Ke Rank</th>
                        <th>Bintang</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activeOrders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->customer->name }}</td>
                        <td>{{ $order->fromRank->name }} ({{ $order->from_star }}★)</td>
                        <td>{{ $order->toRank->name }} ({{ $order->to_star }}★)</td>
                        <td>{{ $order->to_star - $order->from_star }}★</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
