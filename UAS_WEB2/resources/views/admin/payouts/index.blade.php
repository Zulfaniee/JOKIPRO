@extends('layouts.app')

@section('title', 'Payouts Joki')

@section('content')
<div class="page-title">Payouts Joki</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Joki</th>
                    <th>Order</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Paid At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payouts as $payout)
                <tr>
                    <td>{{ $payout->id }}</td>
                    <td>{{ $payout->joki->name ?? '-' }} ({{ $payout->joki->email ?? '' }})</td>
                    <td>
                        @if($payout->order)
                            <a href="{{ route('admin.orders.show', $payout->order) }}">#{{ $payout->order->id }}</a>
                        @else
                            -
                        @endif
                    </td>
                    <td>Rp {{ number_format($payout->amount, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($payout->status) }}</td>
                    <td>{{ $payout->paid_at ? $payout->paid_at->format('Y-m-d H:i') : '-' }}</td>
                    <td>
                        @if($payout->status === 'pending')
                        <form method="POST" action="{{ route('admin.payouts.pay', $payout) }}">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">Tandai Dibayar</button>
                        </form>
                        @else
                            —
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $payouts->links() }}
    </div>
</div>
@endsection
