<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$publicPath = __DIR__ . '/../storage/app/public';
if (!is_dir($publicPath)) {
    mkdir($publicPath, 0777, true);
    echo "Created storage/app/public directory.\n";
}

\Illuminate\Support\Facades\Artisan::call('storage:link');
echo \Illuminate\Support\Facades\Artisan::output();
