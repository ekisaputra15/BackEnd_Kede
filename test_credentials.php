<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::first();

echo "=== TEST USER CREDENTIALS ===\n";
echo "Email: " . $user->email . "\n";
echo "Password: password\n";
echo "User ID: " . $user->id . "\n";
echo "\nDatabase Status:\n";
echo "Total Users: " . \App\Models\User::count() . "\n";
echo "Personal Access Clients: " . \Laravel\Passport\Client::where('personal_access_client', true)->count() . "\n";
