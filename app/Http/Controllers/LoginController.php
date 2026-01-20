<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Config;
use App\Models\User;
use App\Http\Controllers\Controller;

class LoginController extends Controller
{
    public function __invoke(Request $request) {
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
    }
}
