<?php

$basePath = __DIR__;
require $basePath . '/vendor/autoload.php';

$app = require_once $basePath . '/bootstrap/app.php';

// Configure Laravel Passport without the problematic initialization
$app->singleton('config', function () {
    return new \Illuminate\Config\Repository([
        'app' => [
            'name' => 'Laravel',
            'env' => 'local',
            'debug' => true,
            'url' => 'http://localhost',
        ],
        'passport' => [
            'private_key' => null,
            'public_key' => null,
        ],
    ]);
});

// Create the keys directory if it doesn't exist
if (!is_dir($basePath . '/storage')) {
    mkdir($basePath . '/storage', 0755, true);
}

// Generate keys
$config = [
    'private_key_bits' => 4096,
    'private_key_type' => OPENSSL_KEYTYPE_RSA,
];

echo "Generating RSA key pair...\n";

$res = openssl_pkey_new($config);
if ($res === false) {
    echo "Error: Could not generate key pair\n";
    echo "OpenSSL Error: " . openssl_error_string() . "\n";
    exit(1);
}

$privKey = '';
$pubKey = '';

if (!openssl_pkey_export($res, $privKey)) {
    echo "Error: Could not export private key\n";
    echo "OpenSSL Error: " . openssl_error_string() . "\n";
    exit(1);
}

$details = openssl_pkey_get_details($res);
if ($details === false) {
    echo "Error: Could not get key details\n";
    exit(1);
}

$pubKey = $details['key'];

// Write keys to files
$privatePath = $basePath . '/storage/oauth-private.key';
$publicPath = $basePath . '/storage/oauth-public.key';

if (!file_put_contents($privatePath, $privKey)) {
    echo "Error: Could not write private key to $privatePath\n";
    exit(1);
}

if (!file_put_contents($publicPath, $pubKey)) {
    echo "Error: Could not write public key to $publicPath\n";
    exit(1);
}

chmod($privatePath, 0600);
chmod($publicPath, 0644);

echo "✓ OAuth keys generated successfully!\n";
echo "  Private key: $privatePath\n";
echo "  Public key: $publicPath\n";

echo "\nRunning migrations...\n";

// Run artisan migrate for OAuth tables
passthru('php artisan migrate --path=database/migrations --step 2>&1');

echo "\n✓ Passport setup complete!\n";
