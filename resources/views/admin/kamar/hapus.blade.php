@extends('layouts.app')
@section('content')
<main class="panel-form">
    <h2>Hapus Tipe Kamar</h2>
    <p>Yakin ingin menghapus tipe <strong>{{ $kamar->tipe }}</strong>?</p>
    <p>Jika tipe kamar masih digunakan oleh pemesanan, data tidak akan bisa dihapus.</p>
    <form action="{{ route('admin.kamar.destroy', $kamar) }}" method="post">
        @csrf
        @method('DELETE')
        <div class="baris-tombol"><button class="tombol-bahaya" type="submit">Ya, hapus</button><a href="{{ route('admin.kamar.index') }}">Batal</a></div>
    </form>
</main>
@endsection