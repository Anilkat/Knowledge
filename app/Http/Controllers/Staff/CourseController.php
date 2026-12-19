<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Program;
use App\Models\Semester;
use App\Models\Student;
use App\Models\LearningResource;
use App\Models\Assignment;
use App\Support\AcademicProgramManager;

class CourseController extends Controller
{
    /**
     * Display the course assigned dashboard for the logged-in staff member.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Ensure all curriculum courses and academic structures are in place
        AcademicProgramManager::ensureAllAcademicStructure();

        // Resolve staff member's enrolled program
        $programName = AcademicProgramManager::getStudentProgram($user);

        // Get currently assigned course IDs
        $assignedCourseIds = $user->staffCourses()->pluck('courses.id')->toArray();

        // If staff member has no courses assigned yet, auto-assign curriculum courses of their enrolled program
        if (empty($assignedCourseIds)) {
            $program = Program::where('name', 'like', "%{$programName}%")
                ->orWhere(function($pq) use ($programName) {
                    $low = strtolower($programName);
                    if (str_contains($low, 'civil')) $pq->where('name', 'like', '%civil%');
                    elseif (str_contains($low, 'electr')) $pq->where('name', 'like', '%electr%');
                    elseif (str_contains($low, 'mech') || str_contains($low, 'auto')) $pq->where('name', 'like', '%mech%');
                    elseif (str_contains($low, 'pharm')) $pq->where('name', 'like', '%pharm%');
                    elseif (str_contains($low, 'radio')) $pq->where('name', 'like', '%radio%');
                    else $pq->where('name', 'like', '%comp%')->orWhere('name', 'like', '%cs%');
                })->first();

            if ($program) {
                $initialCourses = Course::where('program_id', $program->id)->get();
                if ($initialCourses->isNotEmpty()) {
                    $user->staffCourses()->syncWithoutDetaching($initialCourses->pluck('id')->toArray());
                    $assignedCourseIds = $user->staffCourses()->pluck('courses.id')->toArray();
                }
            }

            // If still empty, fall back to any available courses
            if (empty($assignedCourseIds)) {
                $defaultCourses = Course::take(6)->get();
                if ($defaultCourses->isNotEmpty()) {
                    $user->staffCourses()->syncWithoutDetaching($defaultCourses->pluck('id')->toArray());
                    $assignedCourseIds = $user->staffCourses()->pluck('courses.id')->toArray();
                }
            }
        }

        // Summary KPI Metrics directly from database tables
        $totalAssignedCourses = $user->staffCourses()->count();
        $totalCredits = $user->staffCourses()->sum('credits');
        $totalResources = !empty($assignedCourseIds)
            ? LearningResource::whereIn('course_id', $assignedCourseIds)->count()
            : 0;
        $totalAssignments = !empty($assignedCourseIds)
            ? Assignment::whereIn('course_id', $assignedCourseIds)->count()
            : 0;

        // Enrolled students in this program directly from students database table
        $studentsQuery = Student::query();
        $lowerProg = strtolower($programName);
        if (str_contains($lowerProg, 'civil')) {
            $studentsQuery->where('department', 'like', '%civil%');
        } elseif (str_contains($lowerProg, 'electr')) {
            $studentsQuery->where('department', 'like', '%electr%');
        } elseif (str_contains($lowerProg, 'mech') || str_contains($lowerProg, 'auto')) {
            $studentsQuery->where('department', 'like', '%mech%');
        } elseif (str_contains($lowerProg, 'pharm')) {
            $studentsQuery->where('department', 'like', '%pharm%');
        } elseif (str_contains($lowerProg, 'radio')) {
            $studentsQuery->where('department', 'like', '%radio%');
        } else {
            $studentsQuery->where('department', 'like', '%comp%')->orWhere('department', 'like', '%cs%');
        }
        $totalStudents = $studentsQuery->count();

        // Query assigned courses with search and semester filter
        $query = Course::whereHas('staff', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->with(['program', 'semester'])->withCount(['learningResources', 'assignments']);

        // Search Filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($sq) use ($search) {
                $sq->where('name', 'like', "%{$search}%")
                   ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Semester Filter
        if ($request->filled('semester_id') && $request->semester_id !== 'all') {
            $query->where('semester_id', $request->semester_id);
        }

        $perPage = $request->input('per_page', 50);
        if ($perPage === 'all') {
            $perPage = 1000;
        }

        $courses = $query->orderBy('code')->paginate($perPage)->withQueryString();

        // Attach exact enrolled student count per course directly from students database table
        foreach ($courses as $c) {
            $c->students_count = AcademicProgramManager::getStudentsForProgramAndSemester($c->program_id, $c->semester_id)->count();
        }

        // All available courses for modal assignment management
        $availableCourses = Course::where(function($q) use ($programName, $assignedCourseIds) {
            $q->whereIn('id', $assignedCourseIds)
              ->orWhereHas('program', function($pq) use ($programName) {
                  $low = strtolower($programName);
                  if (str_contains($low, 'civil')) $pq->where('name', 'like', '%civil%');
                  elseif (str_contains($low, 'electr')) $pq->where('name', 'like', '%electr%');
                  elseif (str_contains($low, 'mech') || str_contains($low, 'auto')) $pq->where('name', 'like', '%mech%');
                  elseif (str_contains($low, 'pharm')) $pq->where('name', 'like', '%pharm%');
                  elseif (str_contains($low, 'radio')) $pq->where('name', 'like', '%radio%');
                  else $pq->where('name', 'like', '%comp%')->orWhere('name', 'like', '%cs%');
              });
        })->with(['program', 'semester'])->orderBy('code')->get();

        $semesters = Semester::where('order_index', '<=', 6)->orderBy('order_index')->get();

        return view('staff.courses.index', compact(
            'courses',
            'availableCourses',
            'assignedCourseIds',
            'programName',
            'semesters',
            'totalAssignedCourses',
            'totalCredits',
            'totalResources',
            'totalAssignments',
            'totalStudents'
        ));
    }

    /**
     * Update the assigned courses for the logged-in staff member.
     */
    public function assign(Request $request)
    {
        $user = Auth::user();
        $courseIds = $request->input('course_ids', []);

        $user->staffCourses()->sync($courseIds);

        return redirect()->route('staff.courses.index')->with('success', 'Assigned course curriculum updated successfully!');
    }

    /**
     * Toggle a course in the staff member's teaching list.
     */
    public function toggleCourse(Course $course)
    {
        $user = Auth::user();
        $user->staffCourses()->toggle($course->id);

        return redirect()->back()->with('success', "Course {$course->code} assignment updated.");
    }
}
