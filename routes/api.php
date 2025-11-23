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

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        'device_name' => 'required',
        'token' => Config::get('auth.2fa.enabled') ? 'required|size:6' : 'nullable',
    ]);

    $user = User::query()->where('email', $request->email)->firstOrFail();

    if (!Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect.'],
        ]);
    }

    if (Config::get('auth.2fa.enabled')) {
        $loginRequest = Cache::get($request->token);
        
        if (!$loginRequest) {
            throw ValidationException::withMessages([
                'token' => ['The provided token is incorrect.'],
            ]);
        }

        if ($loginRequest['email'] !== $request->email) {
            throw ValidationException::withMessages([
                'email' => ['The provided email is incorrect.'],
            ]);
        }

        Cache::forget($request->token);
    }

    return response()->json([
        'token' => $user->createToken($request->device_name)->plainTextToken,
        'user_id' => $user->getKey(),
    ], 200);
});

Route::post('/login-request', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::query()->where('email', $request->email)->firstOrFail();

    if (!Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect.'],
        ]);
    }
    
    $token = Str::random(6);
     
    Cache::put(
        $token, [
            'email' => $request->email,
        ], 60 * 5
    );

    Mail::to($request->email)->send(new LoginRequestEmail($token, $user->first_name));

    return response()->json([
        'message' => 'Login request sent',
    ], 200);
});

Route::post('/register', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'token' => 'required|size:6',
        'password' => [
            'required', 
            'string', 
            Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols()
                ->uncompromised()
        ],
        'confirm_password' => ['required','same:password'],
    ]);

    $registrationRequest = Cache::get($request->token);
    if (!$registrationRequest) {
        throw ValidationException::withMessages([
            'token' => ['The provided token is incorrect.'],
        ]);
    }

    if ($registrationRequest['email'] !== $request->email) {
        throw ValidationException::withMessages([
            'email' => ['The provided email is incorrect.'],
        ]);
    }

    User::create([
        'first_name' => $registrationRequest['first_name'],
        'last_name' => $registrationRequest['last_name'],
        'email' => $registrationRequest['email'],
        'password' => Hash::make($request->password),
    ]);

    Cache::forget($request->token);

    return response()->json([
        'message' => 'Registration successful',
    ], 200);
});

Route::post('/register-request', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'first_name' => 'required',
        'last_name' => 'required',
    ]);
    
    $token = Str::random(6);
     
    Cache::put(
        $token, [
            'email' => $request->email,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
        ], 60 * 5
    );

    Mail::to($request->email)->send(new RegisterRequestEmail($token, "$request->first_name $request->last_name"));

    return response()->json([
        'message' => 'Registration request sent',
    ], 200);
});