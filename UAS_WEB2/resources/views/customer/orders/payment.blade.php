@extends('layouts.app')

@section('title', 'Upload Pembayaran')

@section('content')
<div class="page-title">Upload Bukti Pembayaran</div>
<div class="card">
    <div class="order-info">
        <p><strong>Order ID:</strong> {{ $order->id }}</p>
        <p><strong>Total Harga:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
    </div>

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
</div>
@endsection
