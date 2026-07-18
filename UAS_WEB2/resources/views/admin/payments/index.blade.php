@extends('layouts.app')

@section('title', 'Kelola Pembayaran')

@section('content')
    <div class="page-title">Kelola Pembayaran</div>
    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Requested</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>#{{ $payment->id }}</td>
                            <td>#{{ $payment->order->id ?? '—' }}</td>
                            <td>{{ $payment->order->customer->name ?? '—' }}</td>
                            <td>{{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td>
                                @php $status = $payment->status; @endphp
                                <span class="badge badge-{{ $status }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                            </td>
                            <td>{{ $payment->created_at->format('d M Y') }}</td>
                            <td>
                                @if($payment->status === 'pending' && $payment->order && $payment->order->status === 'completed')
                                    <form action="{{ route('admin.payments.confirm', $payment) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Confirm</button>
                                    </form>
                                    <form action="{{ route('admin.payments.reject', $payment) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <input type="text" name="rejection_reason" placeholder="Alasan" required class="form-control" style="display:inline;width:auto;">
                                        <button type="submit" class="btn btn-sm btn-danger">Reject</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Tidak ada pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $payments->links() }}
        </div>
    </div>
@endsection
