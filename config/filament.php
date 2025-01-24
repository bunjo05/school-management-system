<?php

return [

    'title' => env('APP_NAME', 'My Application'),

    'prefix' => 'admin',

    'path' => 'admin',

    'middleware' => ['web', 'auth'],

    'auth' => [
        'guard' => 'admin', // Specify the custom guard
        'pages' => [
            'login' => \Filament\Http\Livewire\Auth\Login::class,
        ],
        // 'providers' => [
        //     'admins' => [
        //         'driver' => 'eloquent',
        //         'model' => App\Models\Admin::class, // Use the Admin model
        //     ],
        // ],
        // 'pages' => [
        //     'login' => \Filament\Http\Livewire\Auth\Login::class,
        //     'register' => Register::class, // Add this line
        // ],
    ],

    'dark_mode' => false, // Set to true to enable dark mode
];
