<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('migrations', function () {
    Artisan::call('migrate', ['--force' => true]);
    return response()->json(['status' => 'ok']);
});

Route::get('migrations/rollback', function () {
    Artisan::call('migrate:rollback', ['--force' => true]);
    return response()->json(['status' => 'ok']);
});

Route::get('seeders', function () {
    Artisan::call('db:seed');
    return response()->json(['status' => 'ok']);
});
