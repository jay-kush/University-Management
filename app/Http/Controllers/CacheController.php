<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Artisan;
use Illuminate\Http\Request;

class CacheController extends Controller
{
    public function caches()
    {
        Artisan::call('config:cache');
        echo "Config Cached! <br>";

        Artisan::call('route:clear');
        echo "Route Cleared! <br>";

        Artisan::call('view:clear');
        echo "View Cleared! <br>";

        Artisan::call('cache:clear');
        echo "Application Cache Cleared! <br>";
    }
}
