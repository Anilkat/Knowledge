<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\LearningResource;
use App\Models\Semester;
use App\Support\AcademicProgramManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudyResourceController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $student = AcademicProgramManager::resolveStudentProfile($user);
        $programName = AcademicProgramManager::getStudentProgram($user);
        $studentSemester = $student?->semester ?? '1st Semester';

        $type = $request->get('type', 'all');
        $semesterFilter = $request->get('semester', 'current');
        $search = $request->get('search');

        $query = LearningResource::with([
            'uploader',
            'course.semester',
            'course.program',
            'program',
            'semester'
        ]);

        // Strictly filter learning resources to the student's assigned program and semester
        AcademicProgramManager::applyStudentLearningResourceFilter($query, $user, $semesterFilter);

        // Filter by resource type if specified
        if ($type !== 'all' && !empty($type)) {
            $query->where('type', $type);
        }

        // Optional search within student's authorized resources
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('keywords', 'like', "%{$search}%");
            });
        }

        $resources = $query->latest('id')->paginate(12)->withQueryString();
        $semesters = Semester::orderBy('order_index')->get();

        return view('student.study-resources.index', compact(
            'resources',
            'type',
            'programName',
            'studentSemester',
            'semesterFilter',
            'search',
            'semesters'
        ));
    }

    public function show(LearningResource $resource)
    {
        $user = Auth::user();
        $programName = AcademicProgramManager::getStudentProgram($user);

        // Enforce program & visibility authorization
        if (!AcademicProgramManager::isLearningResourceForStudent($resource, $user)) {
            abort(403, "Access Denied: As an enrolled student in {$programName}, you can only access resources assigned to your program.");
        }

        // Increment view count
        $resource->increment('view_count');

        return view('student.study-resources.show', compact('resource', 'programName'));
    }
}

