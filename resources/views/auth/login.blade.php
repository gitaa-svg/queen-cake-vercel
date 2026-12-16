@extends('layouts.app')

@section('title', 'Masuk — Queen Cake')

@section('content')
<div style="max-width:440px; margin:24px auto;">
    <div class="card">
        <h2>Masuk ke Sistem Queen Cake</h2>
        <p class="text-muted">Masuk sebagai Pemilik/Admin atau Pelanggan.</p>

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="form-row">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="form-row">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-row">
                <label style="display:flex; align-items:center; gap:6px; font-weight:500;">
                    <input type="checkbox" name="remember" style="width:auto;"> Ingat saya
                </label>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Masuk</button>
        </form>

        <hr style="border:none; border-top:1px solid var(--border); margin:18px 0;">
        <div style="background:#f8fafc; padding:10px 12px; border-radius:6px; font-size:12.5px;">
            <strong>Akun Demo (Seeder):</strong><br>
            Pemilik/Admin: <code>admin@queencake.local</code> / <code>password</code><br>
            Pelanggan: <code>pelanggan@queencake.local</code> / <code>password</code>
        </div>
        <p class="text-muted mt-3" style="text-align:center;">
            Belum punya akun pelanggan? <a href="{{ route('register') }}">Daftar di sini</a>
        </p>
    </div>
</div>
@endsection
