<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\BahanPembersihApiController;

// API bahan pembersih tanpa login (Tahap 1).
Route::get('/bahan', [BahanPembersihApiController::class, 'index']);
Route::get('/bahan/{id}', [BahanPembersihApiController::class, 'show']);
Route::post('/bahan', [BahanPembersihApiController::class, 'store']);
Route::put('/bahan/{id}', [BahanPembersihApiController::class, 'update']);
Route::patch('/bahan/{id}', [BahanPembersihApiController::class, 'update']);
Route::delete('/bahan/{id}', [BahanPembersihApiController::class, 'destroy']);

// Endpoint bawaan Laravel tetap dilindungi autentikasi API.
Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
