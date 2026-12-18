<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Public registration
    |--------------------------------------------------------------------------
    |
    | An admin panel usually has no public sign up: admins create accounts
    | from the Users page. Set ADMIN_REGISTRATION=true to turn the
    | register page back on. New sign ups get the default role below.
    |
    */

    'registration' => (bool) env('ADMIN_REGISTRATION', false),

    'default_role' => env('ADMIN_DEFAULT_ROLE', 'user'),

    /*
    |--------------------------------------------------------------------------
    | First super admin
    |--------------------------------------------------------------------------
    |
    | Used by `php artisan db:seed`. Change the password right after the
    | first login, or set these values in .env before seeding.
    |
    */

    'seed' => [
        'name' => env('ADMIN_NAME', 'Super Admin'),
        'email' => env('ADMIN_EMAIL', 'admin@example.com'),
        'password' => env('ADMIN_PASSWORD', 'password'),
    ],

    'per_page' => 10,

];
