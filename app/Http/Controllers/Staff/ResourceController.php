<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\LearningResource;
use App\Models\Course;
use App\Models\Department;
use App\Models\Program;
use App\Models\Semester;

class ResourceController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $baseQuery = LearningResource::where('uploaded_by', $userId);

        // Calculate KPI summary metrics
        $totalResources = (clone $baseQuery)->count();
        $totalViews = (clone $baseQuery)->sum('view_count');
        $totalDownloads = (clone $baseQuery)->sum('download_count');
        $totalStorageKb = (clone $baseQuery)->sum('file_size');
        $totalStorageMb = $totalStorageKb > 0 ? round($totalStorageKb / 1024, 2) : 0;

        // Group counts by type for quick filter tabs
        $typeCounts = (clone $baseQuery)
            ->selectRaw('type, count(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();

        // Building the filtered query
        $query = LearningResource::where('uploaded_by', $userId)->with(['course', 'program', 'semester']);

        // Filter by Type
        $selectedType = $request->input('type', 'All');
        if ($request->filled('type') && !in_array($request->type, ['All', 'All Resources', ''])) {
            $query->where('type', $request->type);
        }

        // Filter by Course
        $selectedCourseId = $request->input('course_id');
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        // Filter by Search Query
        $search = $request->input('search');
        if ($request->filled('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('resource_code', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhereHas('course', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%")
                         ->orWhere('code', 'like', "%{$search}%");
                  });
            });
        }

        // Sorting
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->oldest('id');
                break;
            case 'views':
                $query->orderByDesc('view_count');
                break;
            case 'downloads':
                $query->orderByDesc('download_count');
                break;
            case 'size':
                $query->orderByDesc('file_size');
                break;
            case 'title':
                $query->orderBy('title', 'asc');
                break;
            case 'newest':
            default:
                $query->latest('id');
                break;
        }

        $resources = $query->paginate(12)->withQueryString();

        // Fetch courses assigned to staff (with fallback to all courses if none specifically assigned)
        $userCourses = Course::with(['program', 'semester'])->whereHas('staff', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->get();

        $courses = $userCourses->isNotEmpty() ? $userCourses : Course::with(['program', 'semester'])->orderBy('code')->get();

        $programs = Program::orderBy('name')->get();
        $semesters = Semester::orderBy('order_index')->get();

        $types = ['Notes', 'Lab Manuals', 'Presentations', 'Question Papers', 'Syllabus', 'Assignments', 'Videos', 'Reference Material'];

        return view('staff.resources.index', compact(
            'resources',
            'courses',
            'programs',
            'semesters',
            'types',
            'typeCounts',
            'selectedType',
            'selectedCourseId',
            'search',
            'sort',
            'totalResources',
            'totalViews',
            'totalDownloads',
            'totalStorageMb'
        ));
    }

    public function create()
    {
        $userId = Auth::id();
        $userCourses = Course::with(['program', 'semester'])->whereHas('staff', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->get();

        $courses = $userCourses->isNotEmpty() ? $userCourses : Course::with(['program', 'semester'])->orderBy('code')->get();
        $departments = Department::all();
        $programs = Program::orderBy('name')->get();
        $semesters = Semester::orderBy('order_index')->get();
        
        $types = ['Notes', 'Lab Manuals', 'Presentations', 'Question Papers', 'Syllabus', 'Assignments', 'Videos', 'Reference Material'];

        return view('staff.resources.upload', compact('courses', 'departments', 'programs', 'semesters', 'types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string',
            'course_id' => 'nullable|exists:courses,id',
            'program_id' => 'nullable|exists:programs,id',
            'semester_id' => 'nullable|exists:semesters,id',
            'description' => 'nullable|string',
            'visibility' => 'nullable|string',
            'file' => 'nullable|file|max:102400', // 100MB max
            'external_url' => 'nullable|url',
        ]);

        $resource = new LearningResource($request->except(['file']));
        $resource->uploaded_by = Auth::id();
        $resource->resource_code = 'RES-' . strtoupper(Str::random(6));

        // Auto link program and semester from course if not explicitly set
        if ($resource->course_id) {
            $course = Course::with('program')->find($resource->course_id);
            if ($course) {
                if (!$resource->program_id) {
                    $resource->program_id = $course->program_id;
                }
                if (!$resource->semester_id) {
                    $resource->semester_id = $course->semester_id;
                }
                if ($course->program && $course->program->department_id) {
                    $resource->department_id = $course->program->department_id;
                }
            }
        }

        if ($resource->program_id && !$resource->department_id) {
            $program = Program::find($resource->program_id);
            if ($program && $program->department_id) {
                $resource->department_id = $program->department_id;
            }
        }

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('learning_resources', 'public');
            $resource->file_path = $path;
            $resource->file_type = strtolower($file->getClientOriginalExtension());
            $resource->file_size = round($file->getSize() / 1024, 2); // KB
        }

        $resource->save();

        return redirect()->route('staff.resources.index')->with('success', 'Resource "' . $resource->title . '" uploaded successfully!');
    }

    public function update(Request $request, LearningResource $resource)
    {
        if ($resource->uploaded_by !== Auth::id() && !Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string',
            'course_id' => 'nullable|exists:courses,id',
            'program_id' => 'nullable|exists:programs,id',
            'semester_id' => 'nullable|exists:semesters,id',
            'description' => 'nullable|string',
            'visibility' => 'nullable|string',
            'external_url' => 'nullable|url',
            'file' => 'nullable|file|max:102400',
        ]);

        $resource->title = $request->title;
        $resource->type = $request->type;
        $resource->course_id = $request->course_id ?: null;
        $resource->program_id = $request->program_id ?: null;
        $resource->semester_id = $request->semester_id ?: null;
        $resource->description = $request->description;
        $resource->visibility = $request->visibility ?? $resource->visibility;
        $resource->external_url = $request->external_url;

        // Auto update program/semester if course changed and not explicitly set
        if ($resource->course_id) {
            $course = Course::with('program')->find($resource->course_id);
            if ($course) {
                if (!$resource->program_id) {
                    $resource->program_id = $course->program_id;
                }
                if (!$resource->semester_id) {
                    $resource->semester_id = $course->semester_id;
                }
                if ($course->program && $course->program->department_id) {
                    $resource->department_id = $course->program->department_id;
                }
            }
        }

        if ($resource->program_id && !$resource->department_id) {
            $program = Program::find($resource->program_id);
            if ($program && $program->department_id) {
                $resource->department_id = $program->department_id;
            }
        }

        if ($request->hasFile('file')) {
            if ($resource->file_path && Storage::disk('public')->exists($resource->file_path)) {
                Storage::disk('public')->delete($resource->file_path);
            }
            $file = $request->file('file');
            $path = $file->store('learning_resources', 'public');
            $resource->file_path = $path;
            $resource->file_type = strtolower($file->getClientOriginalExtension());
            $resource->file_size = round($file->getSize() / 1024, 2);
        }

        $resource->save();

        return redirect()->route('staff.resources.index')->with('success', 'Resource updated successfully!');
    }

    public function destroy(LearningResource $resource)
    {
        if ($resource->uploaded_by !== Auth::id() && !Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized action.');
        }

        if ($resource->file_path && Storage::disk('public')->exists($resource->file_path)) {
            Storage::disk('public')->delete($resource->file_path);
        }

        $resource->delete();

        return redirect()->route('staff.resources.index')->with('success', 'Resource deleted successfully.');
    }

    public function download(LearningResource $resource)
    {
        if ($resource->uploaded_by !== Auth::id() && !Auth::user()->hasRole('admin')) {
            // Check if user has access
            if ($resource->visibility !== 'Public' && !Auth::check()) {
                abort(403, 'Unauthorized.');
            }
        }

        if ($resource->file_path && Storage::disk('public')->exists($resource->file_path)) {
            $resource->increment('download_count');
            $fullPath = storage_path('app/public/' . $resource->file_path);
            $extension = $resource->file_type ?: pathinfo($fullPath, PATHINFO_EXTENSION);
            $cleanName = Str::slug($resource->title) . '.' . $extension;
            return response()->download($fullPath, $cleanName);
        }

        if ($resource->external_url) {
            $resource->increment('download_count');
            return redirect()->away($resource->external_url);
        }

        return back()->with('error', 'File not available for download.');
    }
}
