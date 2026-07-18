@extends('layouts.app')

@section('title', 'Daftar Order Joki')

@section('content')
<div class="page-title">Order yang Saya Kerjakan</div>

<div class="card">
    <div class="card-header">Daftar Order</div>
    <div class="table-wrap">
        @if($myOrders->isEmpty())
            <p style="color: var(--text-muted); text-align: center; padding: 2rem 0;">Belum ada order yang ditugaskan kepada Anda.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>ID Order</th>
                        <th>Customer</th>
                        <th>Rank Awal</th>
                        <th>Rank Tujuan</th>
                        <th>Target Bintang</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($myOrders as $order)
                    <tr>
                        <td><strong>#{{ $order->id }}</strong></td>
                        <td>{{ $order->customer->name }}</td>
                        <td>{{ $order->fromRank->name }} ({{ $order->from_star }}★)</td>
                        <td>{{ $order->toRank->name }} ({{ $order->to_star }}★)</td>
                        <td style="color: var(--gold); font-weight: bold;">
                            +{{ $order->calculateTotalStars() }}★
                        </td>
                        <td>
                            @php
                                $status = $order->status;
                            @endphp
                            <span class="badge badge-{{ $status }}">
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.5rem; align-items: center;">
                                <a href="{{ route('joki.orders.show', $order) }}" class="btn btn-sm btn-outline">Detail</a>
                                
                                @if($order->status === 'in_progress')
                                    <!-- Tombol Selesaikan -->
                                    <form method="POST" action="{{ route('joki.orders.complete', $order) }}" style="margin: 0;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm" style="background-color: var(--success); color: white;">
                                            ✅ Tandai Selesai
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    
    @if($myOrders->hasPages())
        <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--border-color);">
            {{ $myOrders->links() }}
        </div>
    @endif
</div>
@endsection
