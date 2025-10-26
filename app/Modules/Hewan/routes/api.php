<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Hewan\Controllers\HewanController;

Route::prefix('hewans')->group(function () {
    Route::get('/', [HewanController::class, 'index']);
    Route::get('/{id}', [HewanController::class, 'show']);
    Route::post('/', [HewanController::class, 'store']);
    Route::put('/{id}', [HewanController::class, 'update']);
    Route::delete('/{id}', [HewanController::class, 'destroy']);
});
