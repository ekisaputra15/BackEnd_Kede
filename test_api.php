<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make('Illuminate\Contracts\Http\Kernel');

// Simulate a GET request to /api/products
$request = new \Illuminate\Http\Request();
$request->setMethod('GET');
$request->setPathInfo('/api/products');

try {
    $response = $kernel->handle($request);
    echo "Status: " . $response->getStatusCode() . "\n";
    echo "Content Type: " . $response->headers->get('content-type') . "\n";
    echo "Response:\n";
    echo $response->getContent();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
