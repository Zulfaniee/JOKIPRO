@extends('layouts.app')

@section('title', 'Detail Order')

@section('content')
<div class="page-title">Detail Order</div>
<div class="card">
    <div class="order-info">
        <p><strong>Order ID:</strong> {{ $order->id }}</p>
        <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
        <p><strong>From Rank:</strong> {{ $order->fromRank->name }} ({{ $order->from_star }}★)</p>
        <p><strong>To Rank:</strong> {{ $order->toRank->name }} ({{ $order->to_star }}★)</p>
        <p><strong>Total Bintang:</strong> {{ $order->calculateTotalStars() }}★</p>
<p><strong>Total Harga:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
        @if($order->note)
            <p><strong>Catatan:</strong> {{ $order->note }}</p>
        @endif
    </div>

    @if($order->status === 'pending' && !$order->payment)
        <div class="payment-section">
            <h3 class="section-title">Upload Bukti Pembayaran</h3>
            <form method="POST" action="{{ route('customer.orders.uploadPayment', $order) }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="method" class="form-label">Metode Pembayaran</label>
                    <select id="method" name="method" class="form-control" required>
                        <option value="" disabled selected>-- Pilih Metode --</option>
                        <option value="transfer_bank">Transfer Bank</option>
                        <option value="dana">Dana</option>
                        <option value="ovo">OVO</option>
                        <option value="gopay">GoPay</option>
                        <option value="qris">QRIS</option>
                    </select>
                    @error('method')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="proof_image" class="form-label">Bukti Pembayaran (gambar)</label>
                    <input type="file" id="proof_image" name="proof_image" accept="image/*" class="form-control" required>
                    @error('proof_image')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-gold w-full mt-4">Kirim Bukti</button>
            </form>
        </div>
    @elseif($order->payment)
        <div class="payment-details">
            <h3 class="section-title">Detail Pembayaran</h3>
            <p><strong>Metode:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment->method)) }}</p>
            <p><strong>Status:</strong> {{ ucfirst($order->payment->status) }}</p>
            <p><strong>Bukti:</strong></p>
            <img src="{{ asset('storage/' . $order->payment->proof_image) }}" alt="Bukti Pembayaran" style="max-width: 100%; height: auto; border: 1px solid #ccc;" />
        </div>
    @endif
</div>
@endsection
