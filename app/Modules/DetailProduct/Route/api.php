<?php

use Illuminate\Support\Facades\Route;
use App\Modules\DetailProduct\Controllers\DetailTransaksiProductController;

Route::prefix('detail-product')->group(function () {
    Route::get('/', [DetailTransaksiProductController::class, 'index']);
    Route::post('/', [DetailTransaksiProductController::class, 'store']);
    Route::get('/{id}', [DetailTransaksiProductController::class, 'show']);
    Route::put('/{id}', [DetailTransaksiProductController::class, 'update']);
    Route::delete('/{id}', [DetailTransaksiProductController::class, 'destroy']);
});
