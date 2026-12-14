@extends('layouts.app')
@section('title', 'Profil Saya')
@section('breadcrumb', 'Profil')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">Pengaturan Akun</p>
        <h1>Profil Saya</h1>
        <p>Kelola informasi akun dan ubah kata sandi Anda.</p>
    </div>
</div>

<form class="card form-card" method="POST" action="{{ route('profile.password.update') }}">
    @csrf
    @method('PUT')
    
    <div class="form-grid">
        <!-- Tampilkan Nama (Read Only / Disabled) -->
        <div class="field full">
            <label for="name">Nama Pengguna</label>
            <input id="name" type="text" value="{{ Auth::user()->name }}" disabled style="background-color: #f0f2f0; color: #69756d; cursor: not-allowed;">
            <span class="hint">Nama pengguna ditetapkan oleh sistem dan tidak dapat diubah di sini.</span>
        </div>

        <div class="field full">
            <h3 style="margin: 15px 0 5px; font-size: 16px; color: var(--green);">Ubah Kata Sandi</h3>
        </div>

        <!-- Form Ubah Password -->
        <div class="field full">
            <label for="current_password">Kata Sandi Saat Ini *</label>
            <input id="current_password" type="password" name="current_password" required>
            <span class="error">@error('current_password'){{ $message }}@enderror</span>
        </div>

        <div class="field">
            <label for="password">Kata Sandi Baru *</label>
            <input id="password" type="password" name="password" required>
            <span class="error">@error('password'){{ $message }}@enderror</span>
        </div>

        <div class="field">
            <label for="password_confirmation">Konfirmasi Kata Sandi Baru *</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Update Password</button>
        </div>
    </div>
</form>
@endsection