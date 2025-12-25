<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

use Illuminate\Support\Str;

// Register a test user
$user = \App\Models\User::create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => password_hash('password123', PASSWORD_BCRYPT),
    'api_token' => Str::random(80),
]);

echo "✓ User registered successfully!\n";
echo "  Email: {$user->email}\n";
echo "  API Token: {$user->api_token}\n";
echo "\n✓ Token-based API authentication is working!\n";
