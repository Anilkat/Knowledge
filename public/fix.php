<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$books = \App\Models\Book::all();
file_put_contents(__DIR__.'/dump.json', $books->toJson());
echo "Dumped.";
