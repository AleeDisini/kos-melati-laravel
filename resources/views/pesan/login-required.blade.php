@extends('layouts.app')
@section('content')
<main class="panel-form">
    <h2>Pesan Kamar</h2>
    <p>Anda belum login ke akun. Silakan login terlebih dahulu untuk masuk ke akun dan mengisi pemesanan kamar.</p>
    <p class="tautan-tengah"><a href="{{ route('login') }}">Ke Halaman Login</a></p>
    <p class="tautan-tengah">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>, lalu login untuk memesan kamar.</p>
</main>
@endsection