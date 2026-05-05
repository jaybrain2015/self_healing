<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response() -> json([
        'app' => 'Labas SMK Health App',
        'status' => 'running',
        'version' => '1.0.0',
        'time' => now()->toIso8601String()
    ]);
});

Route::get('/health', function () {
    return response()->json([
        'status'    => 'ok',
        'timestamp' => now()->toIso8601String(),
        'host'      => gethostname(),
        'uptime'    => shell_exec('uptime -p') ?? 'unknown',
    ], 200);
});
