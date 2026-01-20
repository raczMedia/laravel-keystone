<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Mail\LoginRequestEmail;
use Illuminate\Support\Facades\Mail;

class LoginRequestController extends Controller
{
    public function __invoke(Request $request) {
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
    }
}
