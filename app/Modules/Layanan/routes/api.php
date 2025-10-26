<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Layanan\Controllers\LayananController;

Route::prefix('layanans')->group(function () {
    Route::get('/', [LayananController::class, 'index']);
    Route::get('/{id}', [LayananController::class, 'show']);
    Route::post('/', [LayananController::class, 'store']);
    Route::put('/{id}', [LayananController::class, 'update']);
    Route::delete('/{id}', [LayananController::class, 'destroy']);
});
