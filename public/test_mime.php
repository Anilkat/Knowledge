<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$fullPath = storage_path('app/public/covers/OdWpfPejYW9aP4HXHoR6HkcCDYzzd4ekI0fETRWs.webp');
try {
    $mimeType = \Illuminate\Support\Facades\File::mimeType($fullPath);
    echo "Mime: " . $mimeType;
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
