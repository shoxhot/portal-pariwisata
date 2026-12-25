<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Akun bawaan hasil seeder
    |--------------------------------------------------------------------------
    |
    | Kredensial dibaca dari .env melalui config agar tidak ditulis di kode.
    | Seeder hanya membuat akun jika email dan password tersedia.
    |
    */

    'admin' => [
        'name' => 'Administrator',
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'editor' => [
        'name' => 'Editor',
        'email' => env('EDITOR_EMAIL'),
        'password' => env('EDITOR_PASSWORD'),
    ],

];
