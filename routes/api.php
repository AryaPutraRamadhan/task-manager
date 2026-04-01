<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Contoh route API sederhana
Route::middleware('auth:sanctum')->group(function () {

    // Data user yang sedang login
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // API Tasks (opsional, bisa ditambah nanti)
    // Route::apiResource('tasks', TaskApiController::class);

});
