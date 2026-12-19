<?php

use Illuminate\Support\Facades\Route;

// All routes in this file are prefixed with 'staff' and have the 'staff.' name prefix.
// Middleware 'auth', 'approved' and 'staff' are applied via the route loading configuration.

Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('index');

// Quick Demo Seeder Route
Route::get('/demo-seed', function () {
    $user = \Illuminate\Support\Facades\Auth::user();
    
    // Create Faculty & Dept if not exist
    $faculty = \App\Models\Faculty::firstOrCreate(['name' => 'Science & Technology']);
    $dept = \App\Models\Department::firstOrCreate(['faculty_id' => $faculty->id, 'name' => 'Computer Science', 'code' => 'CS']);
    
    // Create Program & Semester
    $program = \App\Models\Program::firstOrCreate(['department_id' => $dept->id, 'name' => 'BSc. Computer Science', 'code' => 'BScCS', 'duration_years' => 4]);
    $semester = \App\Models\Semester::firstOrCreate(['name' => 'First Semester', 'order_index' => 1]);
    
    // Create a Course
    $course = \App\Models\Course::firstOrCreate([
        'program_id' => $program->id,
        'semester_id' => $semester->id,
        'name' => 'Introduction to Artificial Intelligence',
        'code' => 'CS101'
    ], ['credits' => 3]);
    
    // Assign course to logged in staff
    if (!$course->staff()->where('user_id', $user->id)->exists()) {
        $course->staff()->attach($user->id);
    }
    
    // Create some dummy students
    for($i = 1; $i <= 5; $i++) {
        $studentUser = \App\Models\User::firstOrCreate(
            ['email' => "student$i@example.com"],
            ['name' => "Student $i", 'password' => \Illuminate\Support\Facades\Hash::make('password')]
        );
        
        $role = \App\Models\Role::firstOrCreate(['name' => 'student']);
        if(!$studentUser->roles()->where('id', $role->id)->exists()){
            $studentUser->roles()->attach($role->id);
        }
        
        \App\Models\Student::firstOrCreate(
            ['user_id' => $studentUser->id],
            [
                'student_id' => "STU-24000$i",
                'name' => "Student $i",
                'department' => 'Computer Science',
                'faculty' => 'Science & Technology',
                'program_id' => $program->id,
                'semester' => 'First Semester',
                'email' => "student$i@example.com",
                'status' => 'active'
            ]
        );
    }
    
    return redirect()->route('staff.courses.index')->with('success', 'Demo data seeded successfully! You now have a course and 5 students.');
});

// Module 1: My Courses & Learning Resources
Route::get('/courses', [\App\Http\Controllers\Staff\CourseController::class, 'index'])->name('courses.index');
Route::post('/courses/assign', [\App\Http\Controllers\Staff\CourseController::class, 'assign'])->name('courses.assign');
Route::post('/courses/{course}/toggle', [\App\Http\Controllers\Staff\CourseController::class, 'toggleCourse'])->name('courses.toggle');

Route::get('/resources', [\App\Http\Controllers\Staff\ResourceController::class, 'index'])->name('resources.index');
Route::get('/resources/create', [\App\Http\Controllers\Staff\ResourceController::class, 'create'])->name('resources.create');
Route::post('/resources', [\App\Http\Controllers\Staff\ResourceController::class, 'store'])->name('resources.store');
Route::put('/resources/{resource}', [\App\Http\Controllers\Staff\ResourceController::class, 'update'])->name('resources.update');
Route::delete('/resources/{resource}', [\App\Http\Controllers\Staff\ResourceController::class, 'destroy'])->name('resources.destroy');
Route::get('/resources/{resource}/download', [\App\Http\Controllers\Staff\ResourceController::class, 'download'])->name('resources.download');

// Module 2: Assignments & Grading
Route::get('/assignments', [\App\Http\Controllers\Staff\AssignmentController::class, 'index'])->name('assignments.index');
Route::get('/assignments/create', [\App\Http\Controllers\Staff\AssignmentController::class, 'create'])->name('assignments.create');
Route::post('/assignments', [\App\Http\Controllers\Staff\AssignmentController::class, 'store'])->name('assignments.store');
Route::delete('/assignments/{assignment}', [\App\Http\Controllers\Staff\AssignmentController::class, 'destroy'])->name('assignments.destroy');
Route::get('/assignments/{assignment}/submissions', [\App\Http\Controllers\Staff\AssignmentController::class, 'submissions'])->name('assignments.submissions');


// Module 3: Student Management & Analytics
Route::get('/students', [\App\Http\Controllers\Staff\StudentManagementController::class, 'index'])->name('students.index');
Route::get('/attendance', [\App\Http\Controllers\Staff\StudentManagementController::class, 'attendance'])->name('students.attendance');
Route::get('/performance', [\App\Http\Controllers\Staff\StudentManagementController::class, 'performance'])->name('students.performance');

// Module 4: Communication & Utilities
Route::get('/question-bank', [\App\Http\Controllers\Staff\CommunicationController::class, 'questionBank'])->name('communication.question-bank');
Route::get('/announcements', [\App\Http\Controllers\Staff\CommunicationController::class, 'announcements'])->name('communication.announcements');
Route::get('/calendar', [\App\Http\Controllers\Staff\CommunicationController::class, 'calendar'])->name('communication.calendar');
Route::get('/messages', [\App\Http\Controllers\Staff\CommunicationController::class, 'messages'])->name('communication.messages');

// Module 5: Profile Management
Route::get('/profile', [\App\Http\Controllers\Staff\ProfileController::class, 'index'])->name('profile');
Route::post('/profile', [\App\Http\Controllers\Staff\ProfileController::class, 'update'])->name('profile.update');
Route::post('/profile/password', [\App\Http\Controllers\Staff\ProfileController::class, 'updatePassword'])->name('profile.password');
