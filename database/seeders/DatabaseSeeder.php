<?php

namespace Database\Seeders;

use App\Models\TipeKamar;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * Memakai updateOrCreate supaya aman dijalankan lebih dari sekali.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => Hash::make('password')]
        );

        TipeKamar::updateOrCreate(
            ['tipe' => 'Standar'],
            [
                'ukuran' => '3 x 3 meter',
                'harga' => 795000,
                'fasilitas' => 'Kasur, lemari, kipas angin,Tv kotak kecil',
                'deskripsi' => 'Kamar sederhana dengan fasilitas dasar dan kamar mandi luar.',
            ]
        );

        TipeKamar::updateOrCreate(
            ['tipe' => 'AC'],
            [
                'ukuran' => '3 x 4 meter',
                'harga' => 1200000,
                'fasilitas' => 'Kasur, lemari, AC, TV, kamar mandi dalam, WiFi, kulkas',
                'deskripsi' => 'Kamar lebih luas dengan AC dan kamar mandi dalam.',
            ]
        );
    }
}
