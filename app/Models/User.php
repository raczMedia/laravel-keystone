<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;

    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}


// 

// {
//     "identifiers": {
//         "is_keyboard": true,
//         "product_id": 171,
//         "vendor_id": 5426
//     },
//     "ignore": true,
//     "simple_modifications": [
//         {
//             "from": { "key_code": "left_command" },
//             "to": [{ "key_code": "up_arrow" }]
//         },
//         {
//             "from": { "key_code": "left_option" },
//             "to": [{ "key_code": "vk_none" }]
//         },
//         {
//             "from": { "key_code": "tab" },
//             "to": [{ "key_code": "left_control" }]
//         }
//     ]
// },