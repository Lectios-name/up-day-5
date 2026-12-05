<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('auth');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'regPost']);

    Route::get('/login', [AuthController::class, 'showAuth'])->name('auth');
    Route::post('/login', [AuthController::class, 'authPost']);
});
