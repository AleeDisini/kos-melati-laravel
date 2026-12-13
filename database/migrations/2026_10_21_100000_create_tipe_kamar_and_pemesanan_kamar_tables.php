<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tipe_kamar')) {
            Schema::create('tipe_kamar', function (Blueprint $table) {
                $table->id();
                $table->string('tipe', 50);
                $table->string('ukuran', 30);
                $table->unsignedInteger('harga');
                $table->text('fasilitas');
                $table->text('deskripsi');
            });
        }

        if (! Schema::hasTable('pemesanan_kamar')) {
            Schema::create('pemesanan_kamar', function (Blueprint $table) {
                $table->id();
                $table->string('nama_kamar', 100);
                $table->unsignedTinyInteger('lantai');
                $table->foreignId('tipe_kamar_id')->constrained('tipe_kamar')->restrictOnDelete();
                $table->text('catatan')->nullable();
                $table->timestamp('dibuat_pada')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan_kamar');
        Schema::dropIfExists('tipe_kamar');
    }
};
