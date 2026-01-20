<?php

use App\Mail\RegisterRequestEmail;
use App\Mail\LoginRequestEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules\Password;
use App\Http\Controllers\RegisterRequestController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LoginRequestController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::name('login')->group(function () {
    Route::post('/login', LoginController::class);
    
    Route::post('/login-request', LoginRequestController::class)
        ->name('.request');    
});

Route::name('register')->group(function () {
    Route::post('/register', RegisterController::class);
    
    Route::post('/register-request', RegisterRequestController::class)
        ->name('.request');
});
