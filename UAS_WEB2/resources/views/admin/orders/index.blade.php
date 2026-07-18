@extends('layouts.app')

@section('title', 'Kelola Order')

@section('content')
    <div class="page-title">Kelola Order</div>
    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Joki</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->customer->name ?? '—' }}</td>
                            <td>{{ $order->joki->name ?? '—' }}</td>
                            <td>
                                @php $status = $order->status; @endphp
                                <span class="badge badge-{{ $status }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                            </td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline">Detail</a>
                                @if($order->status === 'pending')
                                    <form action="{{ route('admin.orders.assign', $order) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        <select name="joki_id" required class="form-control" style="display:inline;width:auto;">
                                            @foreach($jokis as $joki)
                                                <option value="{{ $joki->id }}">{{ $joki->name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-success">Assign</button>
                                    </form>
                                    <form action="{{ route('admin.orders.cancel', $order) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Batalkan order?')">Cancel</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus order ini?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">Tidak ada order.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $orders->links() }}
        </div>
    </div>
@endsection
