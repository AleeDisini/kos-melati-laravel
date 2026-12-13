@extends('layouts.app')
@section('content')
<main>
    @forelse ($daftarKamar as $kamar)
        <section class="detail-kamar">
            <h2>Kamar {{ $kamar->tipe }}</h2>
            <p>{{ $kamar->deskripsi }}</p>
            <p>Ukuran: {{ $kamar->ukuran }}</p>
            <p>Harga sewa dasar: Rp{{ number_format($kamar->harga, 0, ',', '.') }} per bulan</p>
            <p>Fasilitas dalam kamar: {{ $kamar->fasilitas }}</p>
        </section>
    @empty
        <p>Belum ada detail tipe kamar.</p>
    @endforelse
    <a href="{{ route('kamar.index') }}">Kembali ke daftar kamar</a>
</main>
@endsection