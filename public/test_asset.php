<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::capture();
$response = $kernel->handle($request);

echo "Asset: " . asset('storage/covers/ZHrrM5Snz8pcxEmyMxKh6iAr7dECVWIeCbyheLuY.webp') . "\n";
echo "Storage URL: " . \Illuminate\Support\Facades\Storage::disk('public')->url('covers/ZHrrM5Snz8pcxEmyMxKh6iAr7dECVWIeCbyheLuY.webp') . "\n";
