<?php

return [

    'defaults' => [
        'guard' => 'web',  // Pastikan default guard tetap 'web'
        'passwords' => 'users',
    ],

    'guards' => [
        // Guard untuk pengguna biasa
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        // Guard tambahan untuk admin
        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\Admin::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
