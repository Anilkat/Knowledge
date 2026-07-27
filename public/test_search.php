<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$query = 'clean code';
$books = \App\Models\Book::with(['author', 'subject', 'category', 'location'])
    ->where('title', 'like', "%{$query}%")
    ->orWhere('subtitle', 'like', "%{$query}%")
    ->orWhere('isbn', 'like', "%{$query}%")
    ->orWhere('keywords', 'like', "%{$query}%")
    ->orWhereHas('author', function($q) use ($query) {
        $q->where('name', 'like', "%{$query}%");
    })
    ->orWhereHas('subject', function($q) use ($query) {
        $q->where('name', 'like', "%{$query}%");
    })
    ->get();

echo json_encode($books->map(function($b) { return ['id' => $b->id, 'title' => $b->title]; }));
