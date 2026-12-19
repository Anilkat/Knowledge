<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssignmentController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $student = \App\Support\AcademicProgramManager::resolveStudentProfile($user);
        $programName = \App\Support\AcademicProgramManager::getStudentProgram($user);
        $studentSemester = $student?->semester ?? '1st Semester';
        
        $query = Assignment::with(['course.program', 'program', 'semester', 'creator', 'submissions' => function($q) use ($user) {
            $q->where('student_id', $user->id);
        }])->orderBy('due_date', 'asc');
        
        // Strictly filter assignments to student's enrolled program and semester
        \App\Support\AcademicProgramManager::applyStudentAssignmentFilter($query, $user);
        
        $assignments = $query->get();
        
        return view('student.assignments.index', compact('assignments', 'programName', 'studentSemester'));
    }
    
    public function show(Assignment $assignment)
    {
        $user = Auth::user();

        // Ensure academic programs and assignments data are up-to-date
        \App\Support\AcademicProgramManager::ensureCivilEngineeringProgram();
        $assignment->refresh();

        // Ensure questions field is populated for this assignment
        if (empty($assignment->questions)) {
            if (stripos($assignment->title, 'Surveying') !== false) {
                $assignment->questions = "Q1. [Numerical Problem - 12 Marks]\nThe following consecutive readings were taken with a 4m levelling staff and a Dumpy Level on a continuously sloping ground at regular 20-meter intervals:\n0.855, 1.545, 2.335, 3.115, 0.415, 1.825, 2.765, 3.825, 0.525, 1.710, 2.585.\nThe instrument was shifted after the 4th and 8th readings. The initial bench mark (BM) reduced level (RL) is 100.000 m.\n(a) Tabulate the staff readings in a standard Level Field Book format.\n(b) Calculate the Reduced Levels (RL) of all stations using both the Height of Collimation (H.I.) method and Rise & Fall method.\n(c) Apply the standard arithmetic checks: [∑BS - ∑FS = ∑Rise - ∑Fall = Last RL - First RL].\n\nQ2. [Theory & Concept - 8 Marks]\nWhat is a contour line and contour interval? Enumerate five key characteristics of contour lines on a civil topographical survey map, explaining how contour lines depict:\n(a) A steep slope vs. a gentle slope\n(b) A uniform slope\n(c) A ridge line vs. a valley line\n\nQ3. [Practical Definitions - 5 Marks]\nDefine and distinguish with a simple diagram:\n(a) Back Sight (BS)\n(b) Fore Sight (FS)\n(c) Intermediate Sight (IS)\n(d) Change Point / Turning Point (CP)";
                $assignment->save();
            } elseif (!empty($assignment->description)) {
                $assignment->questions = $assignment->description;
                $assignment->save();
            }
        }

        // Enforce program and semester access authorization
        if (!\App\Support\AcademicProgramManager::isAssignmentForStudent($assignment, $user)) {
            $prog = \App\Support\AcademicProgramManager::getStudentProgram($user);
            abort(403, "Access Denied: As an enrolled student in {$prog}, you can only access assignments assigned to your program and semester.");
        }

        return view('student.assignments.show', compact('assignment'));
    }
}
