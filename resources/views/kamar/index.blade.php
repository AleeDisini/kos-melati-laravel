@extends('layouts.app')
@section('content')
<main>
    <h2>Daftar Kamar</h2>
    <div class="tabel-bungkus">
        <table>
            <thead><tr><th>Tipe Kamar</th><th>Ukuran</th><th>Harga Sewa per Bulan</th><th>Fasilitas</th></tr></thead>
            <tbody>
            @forelse ($daftarKamar as $kamar)
                <tr>
                    <td>{{ $kamar->tipe }}</td>
                    <td>{{ $kamar->ukuran }}</td>
                    <td>Rp{{ number_format($kamar->harga, 0, ',', '.') }}</td>
                    <td>{{ $kamar->fasilitas }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="kosong">Belum ada data tipe kamar.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <p>Harga di atas adalah harga sewa dasar per bulan.</p>
    <p><a href="{{ route('kamar.detail') }}">Lihat penjelasan kamar</a></p>
</main>
@endsection