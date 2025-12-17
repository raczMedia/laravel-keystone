<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules\Password;
use App\Models\User;
use App\Http\Controllers\Controller;

class RegisterController extends Controller
{
    public function __invoke(Request $request) {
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
    }
}
