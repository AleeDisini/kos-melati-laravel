@extends('layouts.app')
@section('content')
<main class="panel-form">
    <h2>Tambah Pemesanan Kamar</h2>
    <p class="pengantar">Isi kamar yang ingin kamu pesan.</p>
    @if ($daftarTipe->isEmpty())
        <p class="pesan gagal">Belum ada tipe kamar yang tersedia untuk dipesan.</p>
    @else
        <form method="post" action="{{ route('pesan.store') }}">
            @csrf
            <label for="nama_kamar">Nama / Nomor Kamar</label>
            <input id="nama_kamar" name="nama_kamar" maxlength="100" value="{{ old('nama_kamar') }}" required>
            <label for="lantai">Lantai (1 sampai 5)</label>
            <input type="number" id="lantai" name="lantai" min="1" max="5" step="1" value="{{ old('lantai') }}" required>
            <label for="tipe_kamar_id">Tipe Kamar</label>
            <select id="tipe_kamar_id" name="tipe_kamar_id" required>
                <option value="">-- Pilih tipe kamar --</option>
                @foreach ($daftarTipe as $tipe)
                    <option value="{{ $tipe->id }}" @selected((string) old('tipe_kamar_id') === (string) $tipe->id)>{{ $tipe->tipe }} — Rp{{ number_format($tipe->harga, 0, ',', '.') }}/bulan</option>
                @endforeach
            </select>
            <label for="catatan">Catatan <span>(opsional)</span></label>
            <textarea id="catatan" name="catatan" rows="3" maxlength="1000">{{ old('catatan') }}</textarea>
            <button type="submit">Simpan Pemesanan</button>
        </form>
    @endif
    <p class="tautan-tengah"><a href="{{ route('kamar.detail') }}">Lihat fasilitas tipe kamar</a></p>
</main>
@endsection