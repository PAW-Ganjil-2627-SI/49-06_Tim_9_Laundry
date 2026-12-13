<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DataController;
use App\Http\Controllers\Api\MesinApiController;
use App\Http\Controllers\Api\LayananController;
use App\Http\Controllers\BahanPembersihApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Endpoint API Bahan Pembersih (pastikan controller-nya sudah disalin)
Route::get('/bahan', [BahanPembersihApiController::class, 'index']);
Route::get('/bahan/{id}', [BahanPembersihApiController::class, 'show']);
Route::post('/bahan', [BahanPembersihApiController::class, 'store']);
Route::put('/bahan/{id}', [BahanPembersihApiController::class, 'update']);
Route::patch('/bahan/{id}', [BahanPembersihApiController::class, 'update']);
Route::delete('/bahan/{id}', [BahanPembersihApiController::class, 'destroy']);

Route::name('api.')->group(function () {
    // Tanpa token
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')->name('login');

    Route::apiResource('layanan', LayananController::class);

    Route::apiResource('mesin', MesinApiController::class)
        ->only(['index', 'store', 'show']);

    // Aktifkan blok 'data' di bawah jika DataController & Policy-nya sudah tersedia
    Route::apiResource('data', DataController::class)
        ->only(['index', 'store', 'show']);

    // Wajib token
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::apiResource('mesin', MesinApiController::class)
            ->only(['update', 'destroy']);

        Route::put('/data/{data}', [DataController::class, 'update'])
            ->middleware('role:admin,petugas')
            ->can('update', 'data')
            ->name('data.update');

        Route::delete('/data/{data}', [DataController::class, 'destroy'])
            ->middleware('role:admin')
            ->can('delete', 'data')
            ->name('data.destroy');
    });
});
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Api\MesinApiController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Route::apiResource('mesin', MesinApiController::class);