<?php

use Illuminate\Support\Facades\Route;
use App\Modules\DetailProduct\Controllers\DetailTransaksiProductController;

Route::prefix('detailproducts')->group(function () {
    Route::get('/', [DetailTransaksiProductController::class, 'index']);
    Route::get('/{id}', [DetailTransaksiProductController::class, 'show']);
    Route::post('/', [DetailTransaksiProductController::class, 'store']);
    Route::put('/{id}', [DetailTransaksiProductController::class, 'update']);
    Route::delete('/{id}', [DetailTransaksiProductController::class, 'destroy']);
});
