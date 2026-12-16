@extends('layouts.app')

@section('title', 'Daftar Pelanggan — Queen Cake')

@section('content')
<div style="max-width:460px; margin:24px auto;">
    <div class="card">
        <h2>Daftar Akun Pelanggan</h2>
        <p class="text-muted">Untuk memantau riwayat pesanan dan pelunasan Queen Cake.</p>

        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <div class="form-row">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="form-row">
                <label for="no_whatsapp">Nomor WhatsApp</label>
                <input type="text" id="no_whatsapp" name="no_whatsapp" value="{{ old('no_whatsapp') }}" placeholder="08xxxxxxxxxx" required>
            </div>
            <div class="form-row">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-row">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-row">
                <label for="password_confirmation">Ulangi Kata Sandi</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Daftar Sekarang</button>
        </form>
    </div>
</div>
@endsection
