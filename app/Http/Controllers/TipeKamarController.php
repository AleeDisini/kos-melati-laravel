<?php
namespace App\Http\Controllers;
use App\Models\TipeKamar;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
class TipeKamarController extends Controller
{
    public function index()
    {
        return view('admin.kamar.index', ['daftarKamar' => TipeKamar::query()->orderBy('id')->get()]);
    }
    public function create()
    {
        return view('admin.kamar.form', ['kamar' => new TipeKamar(), 'judul' => 'Tambah Tipe Kamar', 'aksi' => route('admin.kamar.store'), 'metode' => 'POST']);
    }
    public function store(Request $request)
    {
        TipeKamar::create($this->validasi($request));
        return redirect()->route('admin.kamar.index')->with('status', 'Tipe kamar berhasil ditambahkan.');
    }
    public function edit(TipeKamar $tipeKamar)
    {
        return view('admin.kamar.form', ['kamar' => $tipeKamar, 'judul' => 'Edit Tipe Kamar', 'aksi' => route('admin.kamar.update', $tipeKamar), 'metode' => 'PUT']);
    }
    public function update(Request $request, TipeKamar $tipeKamar)
    {
        $tipeKamar->update($this->validasi($request));
        return redirect()->route('admin.kamar.index')->with('status', 'Perubahan tipe kamar berhasil disimpan.');
    }
    public function konfirmasiHapus(TipeKamar $tipeKamar)
    {
        return view('admin.kamar.hapus', ['kamar' => $tipeKamar]);
    }
    public function destroy(TipeKamar $tipeKamar)
    {
        try {
            $tipeKamar->delete();
        } catch (QueryException $exception) {
            if (($exception->errorInfo[1] ?? null) === 1451) {
                return redirect()->route('admin.kamar.index')->with('gagal', 'Tipe kamar tidak dapat dihapus karena masih digunakan oleh pemesanan.');
            }
            throw $exception;
        }
        return redirect()->route('admin.kamar.index')->with('status', 'Tipe kamar berhasil dihapus.');
    }
    private function validasi(Request $request): array
    {
        return $request->validate([
            'tipe' => ['required', 'string', 'max:50'],
            'ukuran' => ['required', 'string', 'max:30'],
            'harga' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'fasilitas' => ['required', 'string', 'max:65535'],
            'deskripsi' => ['required', 'string', 'max:65535'],
        ]);
    }
}