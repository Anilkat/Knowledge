<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$userId = auth()->id();
if(!$userId) {
    echo "Not logged in.";
} else {
    echo "Logged in as User ID: " . $userId . "<br>";
    $courses = \App\Models\Course::whereHas('staff', function($q) use ($userId) {
        $q->where('user_id', $userId);
    })->get();
    echo "Courses count: " . $courses->count() . "<br>";
    foreach($courses as $c) {
        echo $c->code . " - " . $c->name . "<br>";
    }
}
