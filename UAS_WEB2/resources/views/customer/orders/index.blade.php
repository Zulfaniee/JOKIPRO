@extends('layouts.app')

@section('title', 'Daftar Order Saya')

@section('content')
    <div class="page-title">Order Saya</div>
    <div class="card">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Semua Order</h2>
            <a href="{{ route('customer.orders.create') }}" class="btn btn-gold">Buat Order Baru</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Status</th>
                        <th>Rank Awal → Target</th>
                        <th>Harga</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>
                                @php $status = $order->status; @endphp
                                <span class="badge badge-{{ $status }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                            </td>
                            <td>{{ $order->fromRank->name ?? '-' }} (★{{ $order->from_star }}) → {{ $order->toRank->name ?? '-' }} (★{{ $order->to_star }})</td>
                            <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-sm btn-outline">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">Belum ada order.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $orders->links() }}
        </div>
    </div>
@endsection
