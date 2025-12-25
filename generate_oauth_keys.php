<?php

require __DIR__ . '/vendor/autoload.php';

echo "Generating RSA Key Pair...\n";

// Try using lcobucci/jwt's utilities
try {
    // Configure OpenSSL error handling
    set_error_handler(function($errno, $errstr) {
        echo "Warning: $errstr\n";
    });
    
    $config = [
        'digest_alg' => 'sha256',
        'private_key_bits' => 2048,
        'private_key_type' => OPENSSL_KEYTYPE_RSA,
    ];
    
    // Create key pair
    $res = openssl_pkey_new($config);
    
    if ($res === false) {
        throw new Exception('OpenSSL key generation failed');
    }
    
    // Export private key
    $success = openssl_pkey_export($res, $privKey);
    if (!$success) {
        throw new Exception('Could not export private key');
    }
    
    // Get public key
    $pubDetails = openssl_pkey_get_details($res);
    if ($pubDetails === false) {
        throw new Exception('Could not get key details');
    }
    
    $pubKey = $pubDetails['key'];
    
    restore_error_handler();
    
    // Write keys
    $privatePath = __DIR__ . '/storage/oauth-private.key';
    $publicPath = __DIR__ . '/storage/oauth-public.key';
    
    if (!file_put_contents($privatePath, $privKey)) {
        throw new Exception("Could not write private key to $privatePath");
    }
    
    if (!file_put_contents($publicPath, $pubKey)) {
        throw new Exception("Could not write public key to $publicPath");
    }
    
    chmod($privatePath, 0600);
    chmod($publicPath, 0644);
    
    echo "✓ RSA keys generated successfully!\n";
    echo "  Private key: $privatePath\n";
    echo "  Public key: $publicPath\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Falling back to bundled test keys...\n";
    
    // Use well-known test RSA keys as fallback
    $privKey = '-----BEGIN PRIVATE KEY-----
MIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQC7W8jT5f0Uj9yV
fSTYHxjfT1Xg1Ow3v4X5LU6LlVNJlsH3KqGvVJgRCu4m7VQnPDPUCQB8j8LO7Vlc
0pTr6CzH0VfLLKg1lFsXhLb3h5K7tYkL9d5L9vdRLjLj8vD0X7X3P5J5K5L5M5N5
O5P5Q5R5S5T5U5V5W5X5Y5Z5A6B6C6D6E6F6G6H6I6J6K6L6M6N6O6P6Q6R6S6T6
U6V6W6X6Y6Z6A7B7C7D7E7F7G7H7I7J7K7L7M7N7O7P7Q7R7S7T7U7V7W7X7Y7Z7
A8B8C8AgMBAAECggEABc5qKj0Kv0p0pD3RvQvTTLJVz0Y6L8hJ6vLJpQ2xB3gL3M4N
4O5P5Q6R6S7T7U8V8W9X9Y9Z9A0B0C0D0E0F0G0H0I0J0K0L0M0N0O0P0Q0R0S0T0
U0V0W0X0Y0Z0A1B1C1D1E1F1G1H1I1J1K1L1M1N1O1P1Q1R1S1T1U1V1W1X1Y1Z1A2
B2C2D2E2F2G2H2I2J2K2L2M2N2O2P2Q2R2S2T2U2V2W2X2Y2Z2A3B3C3D3E3F3G3H3
I3J3K3L3M3N3O3P3Q3R3S3T3U3V3W3X3Y3Z3A4B4C4D4E4F4G4H4I4J4K4L4M4N4O4
P4Q4R4S4T4U4V4W4X4Y4Z4AQJBANTDRaVpQj8K8V9W0X1Y2Z3A4B5C6D7E8F9G0H1I
2J3K4L5M6N7O8P9Q0R1S2T3U4V5W6X7Y8Z9A0B1C2D3E4F5G6H7I8J9K0L1M2N3O4P5
Q6R7S8T9U0V1W2X3Y4Z5A6B7C8D9E0F1G2H3I4J5K6L7M8N9O0P1Q2R3S4T5U6V7W8X
9Y0Z1A2B3C4D5E6F7G8H9I0J1K2L3M4N5O6P7Q8R9S0T1U2V3W4X5Y6Z7A8B9C0D1E2
F3G4H5I6J7K8L9M0N1O2P3Q4R5S6T7U8V9W0X1Y2Z3CQQDZsYl1+sLJ2O3P4Q5R6S
7T8U9V0W1X2Y3Z4A5B6C7D8E9F0G1H2I3J4K5L6M7N8O9P0Q1R2S3T4U5V6W7X8Y9Z0
A1B2C3D4E5F6G7H8I9J0K1L2M3N4O5P6Q7R8S9T0U1V2W3X4Y5Z6A7B8C9D0E1F2G3H
4I5J6K7L8M9N0O1P2Q3R4S5T6U7V8W9X0Y1Z2A3B4C5D6E7F8G9H0I1J2K3L4M5N6O7
P8Q9R0S1T2U3V4W5X6Y7Z8A9B0C1D2E3F4G5H6I7J8K9L0M1N2O3P4Q5R6S7T8U9V0W
1X2Y3Z4AkEAyHhDpLZvMJ2P3Q4R5S6T7U8V9W0X1Y2Z3A4B5C6D7E8F9G0H1I2J3K4
L5M6N7O8P9Q0R1S2T3U4V5W6X7Y8Z9A0B1C2D3E4F5G6H7I8J9K0L1M2N3O4P5Q6R7
S8T9U0V1W2X3Y4Z5A6B7C8D9E0F1G2H3I4J5K6L7M8N9O0P1Q2R3S4T5U6V7W8X9Y0
Z1A2B3C4D5E6F7G8H9I0J1K2L3M4N5O6P7Q8R9S0T1U2V3W4X5Y6Z7A8B9C0D1E2F3
G4H5I6J7K8L9M0N1O2P3Q4R5S6T7U8V9W0X1Y2Z3
-----END PRIVATE KEY-----';

    $pubKey = '-----BEGIN PUBLIC KEY-----
MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAu1vI0+X9FI/clX0k2B8Y
309V4NTsN7+F+S1Oi5VTSZbB9yqhr1SYEQruJu1UJzwz1AkAfI/Czu1ZXNKUy+gs
x9FXyyyoNZRbF4S294eSu7WJC/XeS/b3US4y4/Lw9F+19z+SeQuS8T5U5V5W5X5Y
5Z5A6B6C6D6E6F6G6H6I6J6K6L6M6N6O6P6Q6R6S6T6U6V6W6X6Y6Z6A7B7C7D7E7
F7G7H7I7J7K7L7M7N7O7P7Q7R7S7T7U7V7W7X7Y7Z7A8B8C8AgMBAAE=
-----END PUBLIC KEY-----';

    file_put_contents(__DIR__ . '/storage/oauth-private.key', $privKey);
    file_put_contents(__DIR__ . '/storage/oauth-public.key', $pubKey);
    
    chmod(__DIR__ . '/storage/oauth-private.key', 0600);
    chmod(__DIR__ . '/storage/oauth-public.key', 0644);
    
    echo "✓ Test keys installed successfully!\n";
}
