@extends('layouts.app')
@section('content')
<main class="panel-form">
    <h2>Edit Pesanan Kamar</h2><p>Ubah rincian pesanan kamar milik akunmu.</p>
    <form method="post" action="{{ route('pesanan-saya.update', $pemesanan->id) }}">
        @csrf @method('PUT')
        <label for="nama_kamar">Nama / Nomor Kamar</label>
        <input id="nama_kamar" name="nama_kamar" maxlength="100" value="{{ old('nama_kamar', $pemesanan->nama_kamar) }}" required>
        <label for="lantai">Lantai (1 sampai 5)</label>
        <input type="number" id="lantai" name="lantai" min="1" max="5" step="1" value="{{ old('lantai', $pemesanan->lantai) }}" required>
        <label for="tipe_kamar_id">Tipe Kamar</label>
        <select id="tipe_kamar_id" name="tipe_kamar_id" required><option value="">-- Pilih tipe kamar --</option>
            @foreach ($daftarTipe as $tipe)
                <option value="{{ $tipe->id }}" @selected((string) old('tipe_kamar_id', $pemesanan->tipe_kamar_id) === (string) $tipe->id)>{{ $tipe->tipe }} — Rp{{ number_format($tipe->harga, 0, ',', '.') }}/bulan</option>
            @endforeach
        </select>
        <label for="catatan">Catatan <span>(opsional)</span></label>
        <textarea id="catatan" name="catatan" rows="3" maxlength="1000">{{ old('catatan', $pemesanan->catatan) }}</textarea>
        <div class="baris-tombol"><button type="submit">Simpan Perubahan</button><a href="{{ route('pesanan-saya.index') }}">Batal</a></div>
    </form>
</main>
@endsection