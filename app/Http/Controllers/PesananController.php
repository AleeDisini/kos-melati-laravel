<?php

namespace App\Http\Controllers;

use App\Models\PemesananKamar;
use App\Models\TipeKamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    public function create()
    {
        if (!Auth::check()) {
            return view('pesan.login-required');
        }
        return view('pesan.create', ['daftarTipe' => TipeKamar::query()->orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $pemesanan = PemesananKamar::create([
            'user_id' => Auth::id(),
            'email' => Auth::user()->email,
            'nama_kamar' => trim($data['nama_kamar']),
            'lantai' => (int) $data['lantai'],
            'tipe_kamar_id' => (int) $data['tipe_kamar_id'],
            'catatan' => trim($data['catatan'] ?? ''),
        ]);

        return redirect()->route('pesanan-saya.index')->with('status', 'Pemesanan kamar ' . $pemesanan->nama_kamar . ' berhasil disimpan.');
    }

    public function index()
    {
        // Jika staf (Admin atau Petugas), tampilkan SEMUA pesanan kamar dari MySQL
        if (in_array(Auth::user()->role, ['admin', 'petugas'])) {
            $daftarPesanan = PemesananKamar::query()->with('tipeKamar')->orderByDesc('dibuat_pada')->get();
        } else {
            // Jika user biasa (pelanggan), HANYA tampilkan pesanan miliknya sendiri
            $daftarPesanan = PemesananKamar::query()->with('tipeKamar')->where('user_id', Auth::id())->orderByDesc('dibuat_pada')->get();
        }

        return view('pesan.index', compact('daftarPesanan'));
    }

    public function edit(int $id)
    {
        $pemesanan = $this->pesananUntukDikelola($id);
        $daftarTipe = TipeKamar::query()->orderBy('id')->get();
        return view('pesan.edit', compact('pemesanan', 'daftarTipe'));
    }

    public function update(Request $request, int $id)
    {
        $pemesanan = $this->pesananUntukDikelola($id);
        $data = $this->validasi($request);
        $pemesanan->update([
            'email' => Auth::user()->email,
            'nama_kamar' => trim($data['nama_kamar']),
            'lantai' => (int) $data['lantai'],
            'tipe_kamar_id' => (int) $data['tipe_kamar_id'],
            'catatan' => trim($data['catatan'] ?? ''),
        ]);

        return redirect()->route('pesanan-saya.index')->with('status', 'Perubahan pesanan berhasil disimpan.');
    }

    public function destroy(int $id)
    {
        abort_unless(Auth::user()->role === 'admin', 403, 'Hanya Admin yang boleh menghapus pesanan.');

        $pemesanan = $this->pesananUntukDikelola($id);
        $pemesanan->delete();
        return redirect()->route('pesanan-saya.index')->with('status', 'Pesanan berhasil dibatalkan.');
    }

    private function pesananUntukDikelola(int $id): PemesananKamar
    {
        // Hanya Admin & Petugas yang dapat mengedit atau mengelola pesanan
        abort_unless(in_array(Auth::user()->role, ['admin', 'petugas'], true), 403, 'Hubungi Petugas atau Admin untuk mengubah pesanan.');

        return PemesananKamar::findOrFail($id);
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_kamar' => ['required', 'string', 'max:100'],
            'lantai' => ['required', 'integer', 'between:1,5'],
            'tipe_kamar_id' => ['required', 'integer', 'exists:tipe_kamar,id'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
