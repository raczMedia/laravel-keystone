<?php

namespace App\Http\Controllers;

use App\Mail\RegisterRequestEmail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class RegisterRequestController extends Controller
{
    public function __invoke(Request $request) {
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
    }
}
