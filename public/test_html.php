<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::create('/books', 'GET');
$response = $kernel->handle($request);
$content = $response->getContent();

preg_match_all('/<img src="([^"]+)"[^>]*alt="Cover"/', $content, $matches);
print_r($matches[1]);
