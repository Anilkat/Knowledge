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
        $studentDept = $user->student ? $user->student->department : null;
        
        $query = Assignment::with(['course', 'creator', 'submissions' => function($q) use ($user) {
            $q->where('student_id', $user->id);
        }])->orderBy('due_date', 'asc');
        
        // Try to filter by department if possible
        if ($studentDept) {
            $dept = Department::where('name', $studentDept)->first();
            if ($dept) {
                $query->where(function($q) use ($dept) {
                    $q->where('department_id', $dept->id)
                      ->orWhereNull('department_id'); // Global assignments
                });
            }
        }
        
        $assignments = $query->get();
        
        return view('student.assignments.index', compact('assignments'));
    }
    
    public function show(Assignment $assignment)
    {
        return view('student.assignments.show', compact('assignment'));
    }
}
