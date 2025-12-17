<?php

use App\Mail\RegisterRequestEmail;

it('returns unprocessable if required field is missing', function ($payload, $missingField) {
    $this->postJson(route('register.request'), $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors([$missingField]);
})->with([
    'missing email' => [
        ['first_name' => 'Jane', 'last_name' => 'Doe'], 'email'
    ],
    'missing first_name' => [
        ['email' => 'jane@example.com', 'last_name' => 'Doe'], 'first_name'
    ],
    'missing last_name' => [
        ['email' => 'jane@example.com', 'first_name' => 'Jane'], 'last_name'
    ],
    'missing all' => [
        [], 'email' // Laravel will only return the first error by default, "email" comes first
    ]
]);

it('sends mail to the user when successfully registered', function () {
    Mail::fake();

    $this->postJson(route('register.request'), [
        'email' => 'jane@example.com',
        'first_name' => 'Jane',
        'last_name' => 'Doe',
    ])
        ->assertOk()
        ->assertJson([
            'message' => 'Registration request sent',
        ]);

    Mail::assertSent(RegisterRequestEmail::class);
});
