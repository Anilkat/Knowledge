<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\User;

class StudentManagementController extends Controller
{
    public function index(Request $request)
    {
        // Ensure Programs exist
        $programs = \App\Models\Program::all();
        if ($programs->isEmpty()) {
            $deptId = \App\Models\Department::first()?->id ?? 1;
            \App\Models\Program::create(['department_id' => $deptId, 'name' => 'B.Tech Computer Science & Engineering', 'code' => 'BTECH-CS']);
            \App\Models\Program::create(['department_id' => $deptId, 'name' => 'B.Tech Information Technology', 'code' => 'BTECH-IT']);
            \App\Models\Program::create(['department_id' => $deptId, 'name' => 'B.Sc Software Engineering', 'code' => 'BSC-SE']);
            \App\Models\Program::create(['department_id' => $deptId, 'name' => 'BBA Business Administration', 'code' => 'BBA-BA']);
            $programs = \App\Models\Program::all();
        }

        // Ensure Semesters exist
        $semesters = \App\Models\Semester::all();
        if ($semesters->isEmpty()) {
            for ($i = 1; $i <= 8; $i++) {
                \App\Models\Semester::create(['name' => "Semester {$i}", 'order_index' => $i]);
            }
            $semesters = \App\Models\Semester::all();
        }

        // Fetch 10 courses for selection
        $courses = Course::take(10)->get();

        if ($courses->count() < 10) {
            $programId = $programs->first()->id;
            $semesterId = $semesters->first()->id;

            $defaultCourses = [
                ['code' => 'CS-101', 'name' => 'Computer Science & Software Systems', 'credits' => 4],
                ['code' => 'IT-201', 'name' => 'Information Technology & Data Science', 'credits' => 4],
                ['code' => 'SE-301', 'name' => 'Software Engineering & Architecture', 'credits' => 3],
                ['code' => 'AI-401', 'name' => 'Artificial Intelligence & Machine Learning', 'credits' => 4],
                ['code' => 'CE-102', 'name' => 'Civil Engineering & Environmental Design', 'credits' => 3],
                ['code' => 'ME-205', 'name' => 'Mechanical Engineering & Robotics', 'credits' => 3],
                ['code' => 'EE-304', 'name' => 'Electrical Engineering & Embedded Systems', 'credits' => 4],
                ['code' => 'BA-105', 'name' => 'Business Administration & Analytics', 'credits' => 3],
                ['code' => 'LS-101', 'name' => 'Library & Information Science Systems', 'credits' => 3],
                ['code' => 'NE-202', 'name' => 'Network Engineering & Cyber Security', 'credits' => 4],
            ];

            foreach ($defaultCourses as $c) {
                Course::firstOrCreate(
                    ['code' => $c['code']],
                    [
                        'name' => $c['name'],
                        'credits' => $c['credits'],
                        'program_id' => $programId,
                        'semester_id' => $semesterId,
                    ]
                );
            }
            $courses = Course::take(10)->get();
        }

        $programId = $request->input('program_id', $programs->first()?->id);
        $semesterId = $request->input('semester_id', $semesters->first()?->id);
        $courseId = $request->input('course_id', $courses->first()?->id);

        $selectedProgram = \App\Models\Program::find($programId);
        $selectedSemester = \App\Models\Semester::find($semesterId);

        $students = User::where(function($q) {
            $q->whereHas('roles', function($r) {
                $r->where('name', 'student');
            })->orWhereHas('student');
        })->paginate(15);

        return view('staff.students.index', compact('programs', 'semesters', 'courses', 'students', 'programId', 'semesterId', 'courseId'));
    }

    public function attendance(Request $request)
    {
        $courses = Course::whereHas('staff', function ($q) {
            $q->where('user_id', Auth::id());
        })->get();

        return view('staff.students.attendance', compact('courses'));
    }

    public function performance(Request $request)
    {
        $courses = Course::whereHas('staff', function ($q) {
            $q->where('user_id', Auth::id());
        })->get();
        
        return view('staff.students.performance', compact('courses'));
    }
}
