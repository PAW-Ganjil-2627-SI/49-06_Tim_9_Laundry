<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DataController;
use App\Http\Controllers\Api\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::name('api.')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')->name('login');

    Route::apiResource('data', DataController::class)
    ->only(['index', 'store', 'show']);

    Route::middleware('auth:sanctum')->group(function () {
 Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
 Route::put('/data/{data}', [DataController::class, 'update'])
            ->middleware('role:admin,staff')
            ->can('update', 'data')
            ->name('data.update');

        Route::delete('/data/{data}', [DataController::class, 'destroy'])
            ->middleware('role:admin')
            ->can('delete', 'data')
            ->name('data.destroy');
 });

});