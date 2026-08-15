<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::capture();
$response = $kernel->handle($request);

$book = \App\Models\Book::find(33);
echo "Book Cover: " . $book->cover_image . "\n";
echo "Updated at: " . $book->updated_at . "\n";
$fullPath = storage_path('app/public/' . $book->cover_image);
echo "File Exists: " . (file_exists($fullPath) ? 'Yes' : 'No') . "\n";
if (file_exists($fullPath)) {
    echo "File Size: " . filesize($fullPath) . "\n";
    echo "File Mime: " . \Illuminate\Support\Facades\File::mimeType($fullPath) . "\n";
}
