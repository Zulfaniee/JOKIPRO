@extends('layouts.app')

@section('title', 'Detail Order Joki')

@section('content')
<div class="page-title">Detail Order Joki</div>
<div class="card">
    <div class="order-info mb-6">
        <p><strong>Order ID:</strong> {{ $order->id }}</p>
        <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
        <p><strong>Customer:</strong> {{ $order->customer->name }} ({{ $order->customer->email }})</p>
        <p><strong>From Rank:</strong> {{ $order->fromRank->name }} ({{ $order->from_star }}★)</p>
        <p><strong>To Rank:</strong> {{ $order->toRank->name }} ({{ $order->to_star }}★)</p>
        <p><strong>Total Harga:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
        @if($order->note)
            <p><strong>Catatan:</strong> {{ $order->note }}</p>
        @endif
    </div>

    @if($order->status === 'in_progress')
        <div class="status-update mb-4">
            <h3 class="section-title">Update Status Order</h3>
            <form method="POST" action="{{ route('joki.orders.status', $order) }}">
                @csrf
                <div class="form-group mb-2">
                    <label for="status" class="form-label">Ubah Status menjadi:</label>
                    <select id="status" name="status" class="form-control" required>
                        <option value="completed">Selesai (completed)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="joki_note" class="form-label">Catatan Joki (opsional)</label>
                    <textarea id="joki_note" name="joki_note" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-gold mt-2">Update</button>
            </form>
        </div>

        <form method="POST" action="{{ route('joki.orders.complete', $order) }}" class="inline-block mt-2">
            @csrf
            <button type="submit" class="btn btn-gold">Konfirmasi Selesai</button>
        </form>
    @endif

    @if($order->payment)
        <div class="payment-details">
            <h3 class="section-title">Detail Pembayaran</h3>
            <p><strong>Metode:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment->method)) }}</p>
            <p><strong>Status:</strong> {{ ucfirst($order->payment->status) }}</p>
            <p><strong>Bukti:</strong></p>
            <img src="{{ asset('storage/' . $order->payment->proof_image) }}" alt="Bukti Pembayaran" style="max-width:100%; height:auto; border:1px solid #ccc;" />
        </div>
    @endif
</div>
@endsection
