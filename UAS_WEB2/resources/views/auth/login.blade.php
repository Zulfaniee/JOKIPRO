@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<h2>Welcome Back!</h2>
<p class="sub">Masuk ke akun Anda untuk melanjutkan</p>

@if (session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf
    
    <div class="form-group">
        <label class="form-label" for="email">Email</label>
        <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="admin@mljoki.com" required autofocus>
        @error('email')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="form-group">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <label class="form-label" for="password" style="margin: 0;">Kata Sandi</label>
            <a href="#" style="font-size: 0.8rem; color: #f5c518; text-decoration: none;">Lupa Password?</a>
        </div>
        <input id="password" type="password" name="password" class="form-control" placeholder="••••••••" style="margin-top: 0.4rem;" required>
        @error('password')
            <div class="form-error">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="form-group" style="display: flex; align-items: center; margin-bottom: 1.5rem;">
        <input id="remember" type="checkbox" name="remember" style="accent-color: #f5c518; width: 16px; height: 16px;">
        <label for="remember" style="margin-left: 0.5rem; font-size: 0.85rem; color: #8888aa; cursor: pointer;">Ingat Saya</label>
    </div>
    
    <button type="submit" class="btn-submit">Sign In</button>
</form>
@endsection

@section('footer')
Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a>

<div style="margin-top: 2rem; padding: 1rem; background: rgba(255,255,255,0.05); border-radius: 10px; font-size: 0.8rem; text-align: left;">
    <strong style="color: #f5c518; display: block; margin-bottom: 0.5rem;">Demo Credentials:</strong>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
        <div>
            <span style="color: #fff;">Admin:</span><br>
            admin@mljoki.com<br>
            <span style="color: #8888aa;">admin123</span>
        </div>
        <div>
            <span style="color: #fff;">Joki:</span><br>
            joki1@mljoki.com<br>
            <span style="color: #8888aa;">joki123</span>
        </div>
        <div style="grid-column: span 2;">
            <span style="color: #fff;">Customer:</span><br>
            customer@mljoki.com<br>
            <span style="color: #8888aa;">customer123</span>
        </div>
    </div>
</div>
@endsection
