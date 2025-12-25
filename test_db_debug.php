<?php
echo "Testing Database Connection...\n";

$configs = [
    'IPv4 (127.0.0.1)' => '127.0.0.1',
    'Localhost (localhost)' => 'localhost',
];

$user = 'root';
$pass = '';
$dbname = 'restapi-kede';
$port = 3306;

foreach ($configs as $label => $host) {
    echo "\nTrying connection via $label ...\n";
    try {
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "SUCCESS: Connected successfully to $label\n";
    } catch (PDOException $e) {
        echo "FAILED: Could not connect to $label\n";
        echo "Error: " . $e->getMessage() . "\n";
    }
}
