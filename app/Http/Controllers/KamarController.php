<?php
namespace App\Http\Controllers;
use App\Models\TipeKamar;
class KamarController extends Controller
{
    public function index()
    {
        return view('kamar.index', ['namaKos' => 'Kos Melati', 'daftarKamar' => TipeKamar::query()->orderBy('id')->get()]);
    }
    public function detail()
    {
        return view('kamar.detail', ['namaKos' => 'Kos Melati', 'daftarKamar' => TipeKamar::query()->orderBy('id')->get()]);
    }
}