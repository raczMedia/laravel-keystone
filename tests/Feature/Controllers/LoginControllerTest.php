<?php

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

it('returns unprocessable if required field is missing', function ($payload, $missingField) {
    User::create([
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'email' => 'jane@example.com',
        'password' => Hash::make('password'),
    ]);

    $this->postJson(route('login'), $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors([$missingField]);
})->with([
    'missing email' => [
        ['password' => 'password', 'device_name' => 'device_name'], 'email'
    ],
    'missing password' => [
        ['email' => 'jane@example.com', 'device_name' => 'device_name'], 'password'
    ],
    'missing device_name' => [
        ['email' => 'jane@example.com', 'password' => 'password'], 'device_name'
    ],
    'missing token' => [
        ['email' => 'jane@example.com', 'password' => 'password', 'device_name' => 'device_name'], 'token'
    ],
    'missing all' => [
        [], 'email'
    ],
]);

it('returns unprocessable if required token is missing when 2FA is enabled', function () {  
    User::create([
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'email' => 'jane@example.com',
        'password' => Hash::make('password'),
    ]);

    $this->postJson(route('login'), [
        'email' => 'jane@example.com',
        'password' => 'password',
        'device_name' => 'device_name',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['token']);
});

it('returns unprocessable if credentials are incorrect', function () {
    User::create([
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'email' => 'jane@example.com',
        'password' => Hash::make('password'),
    ]);

    $this->postJson(route('login'), [
        'email' => 'jane@example.com',
        'password' => 'wrongpassword',
        'device_name' => 'device_name',
        'token' => '123456',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);
});

it('returns unprocessable if user does not exist', function () {
    $this->postJson(route('login'), [
        'email' => 'nonexistent@example.com',
        'password' => 'password',
        'device_name' => 'device_name',
        'token' => '123456',
    ])
        ->assertNotFound();
});

it('returns unprocessable if token is incorrect when 2FA is enabled', function () {
    Config::set('auth.2fa.enabled', true);
    
    User::create([
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'email' => 'jane@example.com',
        'password' => Hash::make('password'),
    ]);

    $this->postJson(route('login'), [
        'email' => 'jane@example.com',
        'password' => 'password',
        'device_name' => 'device_name',
        'token' => '123456',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['token']);
});

it('returns unprocessable if email is incorrect when 2FA is enabled', function () {
    Config::set('auth.2fa.enabled', true);
    
    User::create([
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'email' => 'jane@example.com',
        'password' => Hash::make('password'),
    ]);

    User::create([
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'email' => 'jane2@example.com',
        'password' => Hash::make('password'),
    ]);

    $token = Str::random(6);
    Cache::put($token, [
        'email' => 'jane@example.com',
    ], 60 * 5);

    $this->postJson(route('login'), [
        'email' => 'jane2@example.com',
        'password' => 'password',
        'device_name' => 'device_name',
        'token' => $token,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);
});

it('returns token when successfully logged in without 2FA', function () {
    Config::set('auth.2fa.enabled', false);
    
    $user = User::create([
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'email' => 'jane@example.com',
        'password' => Hash::make('password'),
    ]);

    $response = $this->postJson(route('login'), [
        'email' => 'jane@example.com',
        'password' => 'password',
        'device_name' => 'device_name',
    ])
        ->assertOk()
        ->assertJsonStructure([
            'token',
            'user_id',
        ]);

    expect($response->json('user_id'))->toBe($user->id);
});

it('returns token when successfully logged in with 2FA', function () {
    Config::set('auth.2fa.enabled', true);
    
    $user = User::create([
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'email' => 'jane@example.com',
        'password' => Hash::make('password'),
    ]);

    $token = Str::random(6);
    Cache::put($token, [
        'email' => 'jane@example.com',
    ], 60 * 5);

    $response = $this->postJson(route('login'), [
        'email' => 'jane@example.com',
        'password' => 'password',
        'device_name' => 'device_name',
        'token' => $token,
    ])
        ->assertOk()
        ->assertJsonStructure([
            'token',
            'user_id',
        ]);

    expect($response->json('user_id'))->toBe($user->id);
    expect(Cache::has($token))->toBeFalse();
});
