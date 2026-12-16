<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Initial Admin Account
    |--------------------------------------------------------------------------
    | Used by AdminUserSeeder to create the portfolio owner's admin login.
    */
    'admin' => [
        'name' => env('ADMIN_NAME', 'Ataur Rahman'),
        'email' => env('ADMIN_EMAIL', 'admin@ataurrahman.dev'),
        'password' => env('ADMIN_PASSWORD', 'ChangeMe123!'),
    ],
];
