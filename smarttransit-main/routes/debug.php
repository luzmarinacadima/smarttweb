<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/debug-reverb', function () {
    return response()->json([
        'reverb_config' => config('reverb'),
        'reverb_apps' => config('reverb.apps'),
        'env_values' => [
            'REVERB_APP_ID' => env('REVERB_APP_ID'),
            'REVERB_APP_KEY' => env('REVERB_APP_KEY'),
            'REVERB_APP_SECRET' => env('REVERB_APP_SECRET'),
            'REVERB_HOST' => env('REVERB_HOST'),
            'REVERB_PORT' => env('REVERB_PORT'),
            'REVERB_SCHEME' => env('REVERB_SCHEME'),
        ]
    ]);
});
