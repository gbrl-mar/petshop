<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

$modulesPath = base_path('app/Modules');

if (File::exists($modulesPath)) {
    foreach (File::directories($modulesPath) as $module) {
        $apiRoute = $module . '/routes/api.php';
        if (File::exists($apiRoute)) {
            Route::prefix('api')
                ->middleware('api')
                ->group($apiRoute);
        }
    }
}
