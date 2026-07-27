<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$books = \App\Models\Book::where('title', 'LIKE', '%clean%')->get();
echo json_encode($books->map(function($b) { return ['id' => $b->id, 'title' => $b->title]; }));
