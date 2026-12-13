@extends('layouts.app')
@section('content')
<main>
    <div class="judul-aksi">
        <div><h2>Kelola Tipe Kamar</h2><p>Kelola ukuran, harga sewa, dan fasilitas setiap tipe kamar.</p></div>
        <a class="tombol" href="{{ route('admin.kamar.create') }}">+ Tambah Tipe Kamar</a>
    </div>
    <div class="tabel-bungkus">
        <table>
            <thead><tr><th>Tipe Kamar</th><th>Ukuran</th><th>Harga Sewa per Bulan</th><th>Fasilitas</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse ($daftarKamar as $kamar)
                <tr>
                    <td>{{ $kamar->tipe }}</td>
                    <td>{{ $kamar->ukuran }}</td>
                    <td>Rp{{ number_format($kamar->harga, 0, ',', '.') }}</td>
                    <td>{{ $kamar->fasilitas }}</td>
                    <td class="aksi">
                        <a href="{{ route('admin.kamar.edit', $kamar) }}">Edit</a>
                        @if(auth()->user()->role === 'admin')
                            <a class="tautan-bahaya" href="{{ route('admin.kamar.confirm-delete', $kamar) }}">Hapus</a>
                        @endif
                    </td>
            @empty
                <tr><td colspan="5" class="kosong">Belum ada tipe kamar. Klik Tambah Tipe Kamar untuk mulai.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <p>Harga di atas adalah harga sewa dasar per bulan.</p>
</main>
@endsection