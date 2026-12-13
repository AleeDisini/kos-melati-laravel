@extends('layouts.app')
@section('content')
<main class="panel-form">
    <h2>{{ $judul }}</h2>
    <p>Lengkapi semua data tipe kamar.</p>
    <form action="{{ $aksi }}" method="post">
        @csrf
        @if ($metode !== 'POST') @method($metode) @endif
        <label for="tipe">Tipe kamar</label>
        <input id="tipe" name="tipe" maxlength="50" value="{{ old('tipe', $kamar->tipe) }}" required>
        <label for="ukuran">Ukuran ruangan</label>
        <input id="ukuran" name="ukuran" maxlength="30" value="{{ old('ukuran', $kamar->ukuran) }}" required>
        <label for="harga">Harga sewa per bulan (Rp)</label>
        <input type="number" id="harga" name="harga" min="0" step="1" value="{{ old('harga', $kamar->harga) }}" required>
        <small>Masukkan angka tanpa Rp atau titik, misalnya 650000.</small>
        <label for="fasilitas">Fasilitas dalam kamar</label>
        <textarea id="fasilitas" name="fasilitas" rows="3" required>{{ old('fasilitas', $kamar->fasilitas) }}</textarea>
        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $kamar->deskripsi) }}</textarea>
        <div class="baris-tombol"><button type="submit">Simpan</button><a href="{{ route('admin.kamar.index') }}">Batal</a></div>
    </form>
</main>
@endsection