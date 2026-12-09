<?php

return [
    // Read from .env. Never hard-code admin credentials in the repository.
    'admin_email' => env('ADMIN_EMAIL'),
    'admin_password' => env('ADMIN_PASSWORD'),
];
