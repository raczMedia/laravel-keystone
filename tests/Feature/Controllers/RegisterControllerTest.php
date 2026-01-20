<?php

it('returns unprocessable if required field is missing', function ($payload, $missingField) {
    $this->postJson(route('register'), $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors([$missingField]);
})->with([
    'missing email' => [
        ['token' => '123456', 'password' => 'password', 'confirm_password' => 'password', 'device_name' => 'device_name'], 'email'
    ],
    'missing token' => [
        ['email' => 'jane@example.com', 'password' => 'password', 'confirm_password' => 'password', 'device_name' => 'device_name'], 'token'
    ],
    'missing password' => [
        ['email' => 'jane@example.com', 'token' => '123456', 'confirm_password' => 'password', 'device_name' => 'device_name'], 'password'
    ],
    'missing confirm_password' => [
        ['email' => 'jane@example.com', 'token' => '123456', 'password' => 'password', 'device_name' => 'device_name'], 'confirm_password'
    ],
    'missing all' => [
        [], 'email'
    ],
    'mismatched passwords' => [
        ['email' => 'jane@example.com', 'token' => '123456', 'password' => 'password', 'confirm_password' => 'password2', 'device_name' => 'device_name'], 'confirm_password'
    ],
]);

it('returns unprocessable if token is incorrect', function () {
    $this->postJson(route('register'), [
        'email' => 'jane@example.com',
        'token' => '123456',
        'password' => 'Holyshitjustacceptmyfuckingpassword1234567890!',
        'confirm_password' => 'Holyshitjustacceptmyfuckingpassword1234567890!',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['token']);
});

it('returns unprocessable if email is incorrect', function () {
    $token = Str::random(6);
    Cache::put($token, [
        'email' => 'jane@example.com',
        'first_name' => 'Jane',
        'last_name' => 'Doe',
    ], 60 * 5);

    $this->postJson(route('register'), [
        'email' => 'jane2@example.com',
        'token' => $token,
        'password' => 'Holyshitjustacceptmyfuckingpassword1234567890!',
        'confirm_password' => 'Holyshitjustacceptmyfuckingpassword1234567890!',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);
});

it('creates user when successfully registered', function () {
    $token = Str::random(6);
    Cache::put($token, [
        'email' => 'jane@example.com',
        'first_name' => 'Jane',
        'last_name' => 'Doe',
    ], 60 * 5);
    
    $this->postJson(route('register'), [
        'email' => 'jane@example.com',
        'token' => $token,
        'password' => 'Holyshitjustacceptmyfuckingpassword1234567890!',
        'confirm_password' => 'Holyshitjustacceptmyfuckingpassword1234567890!',
    ])
        ->assertOk()
        ->assertJson([
            'message' => 'Registration successful',
        ]);

    $this->assertDatabaseHas('users', [
        'email' => 'jane@example.com',
    ]);
});