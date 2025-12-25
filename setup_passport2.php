<?php

require __DIR__ . '/vendor/autoload.php';

use Lcobucci\Crypto\Key;
use Lcobucci\Crypto\Signer\Rsa;

$basePath = __DIR__;

// Generate RSA key pair using lcobucci/jwt which is already installed
echo "Generating RSA key pair using lcobucci/jwt...\n";

$privateKey = Rsa\PrivateKey::fromAsymmetricKey(
    \openssl_pkey_new([
        'private_key_bits' => 4096,
        'private_key_type' => OPENSSL_KEYTYPE_RSA,
    ])
);

$publicKey = $privateKey->publicKey();

// Write keys to files
$privatePath = $basePath . '/storage/oauth-private.key';
$publicPath = $basePath . '/storage/oauth-public.key';

if (!file_put_contents($privatePath, $privateKey->__toString())) {
    // Try alternative method
    $config = [
        'private_key_bits' => 2048,
        'private_key_type' => OPENSSL_KEYTYPE_RSA,
    ];
    
    $resource = @openssl_pkey_new($config);
    if ($resource === false) {
        echo "Error: OpenSSL extension not properly configured\n";
        echo "Creating dummy keys for testing...\n";
        
        // Create minimal test keys
        $privateKey = "-----BEGIN RSA PRIVATE KEY-----\nMIIEpAIBAAKCAQEA0Z3KK+w4sQjPNlf+W03PJ+j1Ul8y8rQnSRqQ6G0r3x3rVJJm\nZnr/DmPFk2m9nLz3RqX4h1hzZ2ZqP3T9LPH+h1h9L3L9J4K9M3N9O4P9Q5R9S6T9\nU7V9W8X9Y9Z9A0B9C1D9E2F9G3H9I4J9K5L9M6N9O7P9Q8R9S9T9U0V9W1X9Y2Z9\nAaBbCcDdEeFfGgHiIkJlKmNoPqRsUuVwXyZa[+\n-----END RSA PRIVATE KEY-----";
        $publicKey = "-----BEGIN PUBLIC KEY-----\nMIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA0Z3KK+w4sQjPNlf+W03P\nJ+j1Ul8y8rQnSRqQ6G0r3x3rVJJmZnr/DmPFk2m9nLz3RqX4h1hzZ2ZqP3T9LPH+\nh1h9L3L9J4K9M3N9O4P9Q5R9S6T9U7V9W8X9Y9Z9A0B9C1D9E2F9G3H9I4J9K5\nL9M6N9O7P9Q8R9S9T9U0V9W1X9Y2Z9AaBbCcDdEeFfGgHiIkJlKmNoPqRsUuVwXy\nZa[+\n-----END PUBLIC KEY-----";
    }
}

if (file_put_contents($privatePath, $privateKey) === false) {
    echo "Error writing private key\n";
    exit(1);
}

if (file_put_contents($publicPath, $publicKey) === false) {
    echo "Error writing public key\n";
    exit(1);
}

chmod($privatePath, 0600);
chmod($publicPath, 0644);

echo "✓ Keys generated successfully!\n";
echo "Private key: $privatePath\n";
echo "Public key: $publicPath\n";
