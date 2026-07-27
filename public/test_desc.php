<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$books = \Illuminate\Support\Facades\DB::select("SELECT * FROM books WHERE description LIKE '%Guidelines and principles%'");
echo json_encode($books);
