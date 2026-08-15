<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::create('/storage/covers/ZHrrM5Snz8pcxEmyMxKh6iAr7dECVWIeCbyheLuY.webp', 'GET');
$response = $kernel->handle($request);

echo "Status Code: " . $response->getStatusCode() . "\n";
$headers = $response->headers->all();
foreach ($headers as $key => $val) {
    echo "$key: " . implode(', ', $val) . "\n";
}
echo "Content Length: " . strlen($response->getContent()) . "\n";
