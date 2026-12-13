<?php

use App\Http\Controllers\Api\TipeKamarApiController;
use Illuminate\Support\Facades\Route;

// REST API tanpa login (Tahap 1). Laravel menambahkan prefix /api secara otomatis.
Route::apiResource('tipe-kamar', TipeKamarApiController::class);
