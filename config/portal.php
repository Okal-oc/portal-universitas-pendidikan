<?php

return [
    'admin' => [
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],
    'editor' => [
        'email' => env('EDITOR_EMAIL', 'editor@example.com'),
        'password' => env('EDITOR_PASSWORD'),
    ],
];
