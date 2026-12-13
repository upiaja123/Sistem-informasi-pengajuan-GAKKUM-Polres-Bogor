<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Hash Driver
    |--------------------------------------------------------------------------
    |
    | Use Argon2id for all password hashing across the application.
    |
    */

    'driver' => env('HASH_DRIVER', 'argon2id'),

    'bcrypt' => [
        'rounds' => env('BCRYPT_ROUNDS', 12),
        'verify' => true,
        'limit' => 72,
    ],

    'argon' => [
        'memory' => 19456,
        'threads' => 1,
        'time' => 2,
        'verify' => true,
    ],

    'rehash_on_login' => true,

];
