@extends('layouts.app')
@section('content')
<main>
    @php($staf = in_array(auth()->user()->role, ['admin', 'petugas'], true))
    <div class="judul-aksi">
        <div>
            <h2>{{ $staf ? 'Daftar Pesanan Kamar' : 'Pesanan Kamar Saya' }}</h2>
            <p>{{ $staf ? 'Daftar pesanan pelanggan yang dapat dikelola oleh Petugas dan Admin.' : 'Untuk perubahan pesanan, silakan hubungi Petugas atau Admin Kos Melati.' }}</p>
        </div>
        <a class="tombol" href="{{ route('pesan.create') }}">+ Pesan Kamar</a>
    </div>
    <div class="tabel-bungkus"><table>
        <thead><tr><th>Nama Kamar</th><th>Lantai</th><th>Tipe Kamar</th><th>Catatan</th><th>Waktu Pesan</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($daftarPesanan as $pesanan)
            <tr>
                <td>{{ $pesanan->nama_kamar }}</td><td>{{ $pesanan->lantai }}</td>
                <td>{{ $pesanan->tipeKamar?->tipe ?? 'Tipe kamar tidak tersedia' }}</td>
                <td>{{ $pesanan->catatan ?: '-' }}</td><td>{{ $pesanan->dibuat_pada }}</td>
                <td class="aksi">
                    @if ($staf)
                        <a href="{{ route('pesanan-saya.edit', $pesanan->id) }}">Edit</a>
                    @else
                        <span>Hubungi Admin atau Petugas jika ingin mengubah detail pesanan atau membatalkan pesanan kamar.</span>
                    @endif

                    @if (auth()->user()->role === 'admin')
                        <form action="{{ route('pesanan-saya.destroy', $pesanan->id) }}" method="post" onsubmit="return confirm('Yakin ingin membatalkan pesanan kamar ini?')">
                            @csrf @method('DELETE')
                            <button class="tombol-bahaya tombol-aksi" type="submit">Batalkan</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="kosong">Kamu belum memiliki pesanan kamar.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</main>
@endsection
