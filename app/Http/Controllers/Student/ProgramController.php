<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Course;
use App\Models\Department;
use App\Models\LearningResource;
use App\Models\Assignment;
use App\Support\AcademicProgramManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgramController extends Controller
{
    /**
     * Display the student's enrolled academic program.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $student = $user->student;

        // Ensure Civil Engineering is present in database
        AcademicProgramManager::ensureCivilEngineeringProgram();

        $isCivil = $user->isCivilEngineeringStudent();

        if ($isCivil) {
            // Strictly resolve Civil Engineering Program
            $program = $student?->enrolledProgram() 
                ?? Program::where('name', 'like', '%Diploma in Civil%')->first()
                ?? Program::where('name', 'like', '%Civil%')->first();
        } else {
            $program = $student?->enrolledProgram() ?? Program::first();
        }

        if (!$program) {
            return redirect()->route('dashboard')->with('error', 'No academic program found for your profile.');
        }

        return $this->renderProgramView($program, $isCivil);
    }

    /**
     * Display a specific program detail, with strict access control.
     */
    public function show(Program $program)
    {
        $user = Auth::user();
        $isCivil = $user->isCivilEngineeringStudent();

        // Access Control: Civil Engineering student cannot access non-civil programs
        if ($isCivil && !str_contains(strtolower($program->name), 'civil')) {
            abort(403, 'Access Denied: As an enrolled Civil Engineering student, you are only allowed to access the Civil Engineering program.');
        }

        return $this->renderProgramView($program, $isCivil);
    }

    /**
     * Render the rich program view.
     */
    protected function renderProgramView(Program $program, bool $isCivil)
    {
        $program->load(['department', 'courses.semester']);

        // Group courses by semester
        $coursesBySemester = $program->courses->groupBy(function($course) {
            return $course->semester?->name ?? 'General';
        });

        // Get total credits
        $totalCredits = $program->courses->sum('credits');
        $totalCourses = $program->courses->count();

        // Get related study resources strictly for this program
        $resourcesQuery = LearningResource::where(function($q) use ($program) {
            $q->where('program_id', $program->id)
              ->orWhere('department_id', $program->department_id);
        });
        if ($isCivil) {
            $resourcesQuery->where(function($q) {
                $q->where('subject', 'like', '%civil%')
                  ->orWhere('subject', 'like', '%survey%')
                  ->orWhere('subject', 'like', '%building%')
                  ->orWhere('subject', 'like', '%concrete%')
                  ->orWhere('subject', 'like', '%structure%')
                  ->orWhere('keywords', 'like', '%civil%')
                  ->orWhere('resource_code', 'like', 'CE-%');
            });
        }
        $studyResources = $resourcesQuery->latest()->take(6)->get();

        // Get assignments strictly for this program
        $courseIds = $program->courses->pluck('id');
        $assignments = Assignment::whereIn('course_id', $courseIds)
            ->orWhere('department_id', $program->department_id)
            ->latest('due_date')
            ->take(6)
            ->get();

        // Teachers / Instructors assigned to this program's courses
        $instructors = \App\Models\User::whereHas('staffCourses', function($q) use ($courseIds) {
            $q->whereIn('courses.id', $courseIds);
        })->get();

        return view('student.program.index', compact(
            'program',
            'coursesBySemester',
            'totalCredits',
            'totalCourses',
            'studyResources',
            'assignments',
            'instructors',
            'isCivil'
        ));
    }
}
