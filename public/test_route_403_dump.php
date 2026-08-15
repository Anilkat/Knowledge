<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::create('/storage/covers/ZHrrM5Snz8pcxEmyMxKh6iAr7dECVWIeCbyheLuY.webp', 'GET');
$response = $kernel->handle($request);

file_put_contents(__DIR__ . '/403_error.html', $response->getContent());
echo "Wrote 403_error.html\n";
