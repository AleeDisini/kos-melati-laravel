<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>{{ $judul ?? 'Kos Melati' }}</title><link rel="stylesheet" href="{{ asset('css/kos.css') }}"></head>
<body class="{{ $kelasBody ?? '' }}">
    <header class="kepala-situs"><h1>{{ $judulHeader ?? 'Master Kamar Kos' }}</h1><p>{{ $subjudul ?? 'Data tipe kamar di Kos Melati' }}</p></header>
    <nav class="navigasi">
        <a href="{{ route('kamar.index') }}">Daftar Kamar</a><a href="{{ route('kamar.detail') }}">Detail Kamar</a><a href="{{ route('pesan.create') }}">Pesan Kamar</a>
        @auth
            <a href="{{ route('pesanan-saya.index') }}">Pesanan Saya</a><span class="email-login">Login sebagai {{ auth()->user()->email }}</span>
            <form action="{{ route('logout') }}" method="post" class="form-keluar">@csrf<button type="submit" class="tautan-nav">Keluar</button></form>
        @else
            <a href="{{ route('login') }}">Login</a><a href="{{ route('register') }}">Daftar</a>
        @endauth
    </nav>
    @if (session('status'))<div class="pesan status" role="status">{{ session('status') }}</div>@endif
    @if (session('gagal'))<div class="pesan gagal" role="alert">{{ session('gagal') }}</div>@endif
    @if ($errors->any())<div class="pesan gagal" role="alert"><strong>Periksa kembali isianmu.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
    <footer class="kaki-situs"><h2>Identitas Mahasiswa</h2><p>Nama: Basmal Syafitnala</p><p>NIM: 102022500204</p><p>Kelas: SI-49-06</p><p>Kelompok: Kelompok 7 - Sistem Manajemen Kos &amp; Properti</p><p>Modul: Individu A - Master Kamar</p></footer>
<script>
document.querySelectorAll('[data-toggle-password]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.togglePassword);
        const reveal = input.type === 'password';
        input.type = reveal ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(reveal));
        button.setAttribute('aria-label', reveal ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
});
</script>
</body></html>