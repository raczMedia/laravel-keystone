<?php

use App\Mail\LoginRequestEmail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

it('returns unprocessable if required field is missing', function ($payload, $missingField) {
    $this->postJson(route('login.request'), $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors([$missingField]);
})->with([
    'missing email' => [
        ['password' => 'password'], 'email'
    ],
    'missing password' => [
        ['email' => 'jane@example.com'], 'password'
    ],
    'missing all' => [
        [], 'email'
    ],
]);

it('returns unprocessable if credentials are incorrect', function () {
    User::create([
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'email' => 'jane@example.com',
        'password' => Hash::make('password'),
    ]);

    $this->postJson(route('login.request'), [
        'email' => 'jane@example.com',
        'password' => 'wrongpassword',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);
});

it('returns not found if user does not exist', function () {
    $this->postJson(route('login.request'), [
        'email' => 'nonexistent@example.com',
        'password' => 'password',
    ])
        ->assertNotFound();
});

it('sends mail to the user when successfully requested', function () {
    Mail::fake();

    $user = User::create([
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'email' => 'jane@example.com',
        'password' => Hash::make('password'),
    ]);

    $this->postJson(route('login.request'), [
        'email' => 'jane@example.com',
        'password' => 'password',
    ])
        ->assertOk()
        ->assertJson([
            'message' => 'Login request sent',
        ]);

    Mail::assertSent(LoginRequestEmail::class, function ($mail) use ($user) {
        return $mail->hasTo($user->email);
    });
});
