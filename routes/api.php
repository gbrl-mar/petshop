<?php

use Illuminate\Support\Facades\File;

$modulesPath = base_path('app/Modules');

foreach (File::directories($modulesPath) as $module) {
    $routeFile = $module . '/Route/api.php';
    if (File::exists($routeFile)) {
        require $routeFile;
    }
}

