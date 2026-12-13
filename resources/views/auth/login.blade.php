@extends('layouts.app')
@section('content')
<main class="panel-form">
    <h2>Login Pengguna</h2>
    <p>Login menggunakan email dan kata sandi sebelum memesan kamar.</p>
    <form action="{{ route('login.store') }}" method="post">
        @csrf
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
        <label for="password">Kata sandi</label>
        <div class="field-password">
            <input type="password" id="password" name="password" autocomplete="current-password" required>
            <button class="tombol-lihat-sandi" type="button" data-toggle-password="password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path class="garis-mata" d="m3 3 18 18"/></svg>
            </button>
        </div>
        <label class="label-ingat"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
        <button type="submit">Masuk dan Pilih Kamar</button>
    </form>
    <p class="tautan-tengah">Belum punya akun? <a href="{{ route('register') }}">Daftar dengan email</a></p>
</main>
@endsection