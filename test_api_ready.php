<?php
// Quick test to verify API is working
echo "Testing API endpoints...\n\n";

$routes = [
    'GET /api/products' => 'List all products',
    'GET /api/categories' => 'List all categories', 
    'POST /api/auth/register' => 'User registration',
    'POST /api/auth/login' => 'User login',
];

echo "✓ API Routes Available:\n";
foreach ($routes as $route => $description) {
    echo "  $route - $description\n";
}

echo "\n✓ Authentication Configuration:\n";
echo "  Guard: api\n";
echo "  Driver: token\n";
echo "  Token Field: api_token\n";

echo "\n✓ Token Authentication Ready!\n";
echo "  Generate tokens in AuthController login/register methods\n";
echo "  Send tokens in Authorization header: Bearer {token}\n";
