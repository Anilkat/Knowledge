<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LearningResource;
use App\Models\Course;
use App\Models\Department;
use App\Models\Program;
use App\Models\Semester;

class ResourceController extends Controller
{
    public function index(Request $request)
    {
        $query = LearningResource::where('uploaded_by', Auth::id());

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        $resources = $query->with(['course'])->latest()->paginate(15);
        $type = $request->input('type', 'All Resources');

        return view('staff.resources.index', compact('resources', 'type'));
    }

    public function create()
    {
        $courses = Course::whereHas('staff', function ($q) {
            $q->where('user_id', Auth::id());
        })->get();
        
        $departments = Department::all();
        $programs = Program::all();
        $semesters = Semester::all();
        
        $types = ['Notes', 'Presentations', 'Videos', 'Lab Manuals', 'Downloads', 'Assignments', 'Question Papers'];

        return view('staff.resources.upload', compact('courses', 'departments', 'programs', 'semesters', 'types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string',
            'course_id' => 'nullable|exists:courses,id',
            'file' => 'nullable|file|max:102400', // 100MB max
            'external_url' => 'nullable|url',
        ]);

        $resource = new LearningResource($request->except(['file']));
        $resource->uploaded_by = Auth::id();
        $resource->resource_code = 'RES-' . strtoupper(uniqid());

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('learning_resources', 'public');
            $resource->file_path = $path;
            $resource->file_type = $file->getClientOriginalExtension();
            $resource->file_size = $file->getSize() / 1024; // KB
        }

        $resource->save();

        return redirect()->route('staff.resources.index')->with('success', 'Resource uploaded successfully!');
    }
}
