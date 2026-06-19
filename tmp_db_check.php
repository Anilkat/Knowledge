<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo 'DB=' . DB::connection()->getDatabaseName() . "\n";
$users = DB::table('users')->select('id','email')->get();
echo 'USERS=' . $users->count() . "\n";
foreach ($users as $user) {
    echo "USER={$user->id}|{$user->email}\n";
}
$roles = DB::table('roles')->select('id','name')->get();
echo 'ROLES=' . $roles->count() . "\n";
foreach ($roles as $role) {
    echo "ROLE={$role->id}|{$role->name}\n";
}
$link = DB::table('role_user')->get();
echo 'ROLE_USER=' . $link->count() . "\n";
foreach ($link as $row) {
    echo "LINK={$row->user_id}|{$row->role_id}\n";
}
