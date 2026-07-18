@extends('layouts.guest')

@section('title', 'Daftar Akun Baru')

@section('content')
<h2>Buat Akun Baru</h2>
<p class="sub">Bergabung dengan ML Joki Pro hari ini</p>

@if (session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

<form method="POST" action="{{ route('register') }}">
    @csrf
    
    <div class="form-group">
        <label class="form-label" for="name">Nama Lengkap</label>
        <input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="John Doe" required autofocus>
        @error('name')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="form-group">
        <label class="form-label" for="email">Email</label>
        <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="john@example.com" required>
        @error('email')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="form-group">
        <label class="form-label" for="phone">No. Telepon (opsional)</label>
        <input id="phone" type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="081234567890">
        @error('phone')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="form-group">
        <label class="form-label" for="password">Kata Sandi</label>
        <input id="password" type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
        @error('password')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="form-group" style="margin-bottom: 2rem;">
        <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi</label>
        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" placeholder="Ketik ulang kata sandi" required>
    </div>
    
    <button type="submit" class="btn-submit">Daftar Akun</button>
</form>
@endsection

@section('footer')
Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
@endsection
