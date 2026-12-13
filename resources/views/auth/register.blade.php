@extends('layouts.app')
@section('content')
<main class="panel-form">
    <h2>Daftar Pengguna</h2>
    <p>Buat akun dengan email dan kata sandi untuk melanjutkan pemesanan.</p>
    <form action="{{ route('register.store') }}" method="post">
        @csrf
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
        <label for="password">Kata sandi (minimal 8 karakter)</label>
        <div class="field-password">
            <input type="password" id="password" name="password" autocomplete="new-password" required>
            <button class="tombol-lihat-sandi" type="button" data-toggle-password="password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path class="garis-mata" d="m3 3 18 18"/></svg>
            </button>
        </div>
        <button type="submit">Daftar dan Pilih Kamar</button>
    </form>
    <p class="tautan-tengah">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
</main>
@endsection