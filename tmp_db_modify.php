<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Role;
use App\Models\User;
use App\Models\Staff;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

function createRole($name, $displayName) {
    return Role::firstOrCreate(['name' => $name], ['display_name' => $displayName, 'description' => "Role for $displayName"]);
}

$adminRole = createRole('admin', 'Super Admin');
$librarianRole = createRole('librarian', 'Librarian');
$studentRole = createRole('student', 'Student Member');
$facultyRole = createRole('faculty', 'Faculty Member');
$guestRole = createRole('guest', 'Guest Visitor');

function createDemoUser($email, $name, $role, $extraProfile = null) {
    $user = User::firstOrCreate(
        ['email' => $email],
        ['name' => $name, 'password' => Hash::make('password123')]
    );
    $user->roles()->syncWithoutDetaching([$role->id]);
    if ($extraProfile === 'staff' && ! $user->staff) {
        Staff::firstOrCreate(['user_id' => $user->id], [
            'staff_id' => 'LIB-001',
            'name' => $name,
            'role' => 'Chief Librarian',
            'email' => $email,
            'phone' => '+977-9851012345'
        ]);
    }
    if ($extraProfile === 'student' && ! $user->student) {
        Student::firstOrCreate(['user_id' => $user->id], [
            'student_id' => 'STU-101',
            'name' => $name,
            'department' => 'Computer Science & Engineering',
            'faculty' => 'Science & Technology',
            'semester' => '6th',
            'email' => $email,
            'status' => 'active'
        ]);
    }
    return $user;
}

$adminUser = createDemoUser('admin@library.com', 'Admin User', $adminRole);
$librarianUser = createDemoUser('librarian@library.com', 'Librarian User', $librarianRole, 'staff');
$studentUser = createDemoUser('student@library.com', 'Student User', $studentRole, 'student');

echo "Created roles and demo users:\n";
echo " - admin@library.com -> admin\n";
echo " - librarian@library.com -> librarian\n";
echo " - student@library.com -> student\n";
