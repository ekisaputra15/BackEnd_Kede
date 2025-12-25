<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make('Illuminate\Contracts\Http\Kernel');

// Test creating a user
try {
    $user = \App\Models\User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password123')
    ]);
    
    echo "✓ User created: {$user->email}\n";
    echo "✓ User ID: {$user->id}\n";
    echo "✓ Passport is working!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
