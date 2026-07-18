@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
    <div class="page-title">Kelola Pengguna</div>
    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Phone</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>#{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span class="role-badge role-{{ $user->role }}">{{ $user->role }}</span></td>
                            <td>{{ $user->phone ?? '-' }}</td>
                            <td>
                                <form action="{{ route('admin.users.role', $user) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <select name="role" required class="form-control" style="display:inline;width:auto;">
                                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="joki" {{ $user->role === 'joki' ? 'selected' : '' }}>Joki</option>
                                        <option value="customer" {{ $user->role === 'customer' ? 'selected' : '' }}>Customer</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline">Ubah</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">Tidak ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $users->links() }}
        </div>
    </div>
@endsection
