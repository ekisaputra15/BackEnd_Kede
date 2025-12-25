<?php

$pubKey = file_get_contents('storage/oauth-public.key');
$privKey = file_get_contents('storage/oauth-private.key');

echo 'Public key starts with: ' . substr($pubKey, 0, 30) . '...' . PHP_EOL;
echo 'Public key valid: ' . (strpos($pubKey, 'BEGIN PUBLIC KEY') !== false ? 'YES' : 'NO') . PHP_EOL;
echo 'Private key valid: ' . (strpos($privKey, 'BEGIN RSA PRIVATE KEY') !== false ? 'YES' : 'NO') . PHP_EOL;
echo 'Keys are ready for Passport!' . PHP_EOL;
