<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status'); // pending or graded

        $query = Assignment::whereHas('course.staff', function ($q) {
            $q->where('user_id', Auth::id());
        })->withCount('submissions');

        if ($request->has('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        $assignments = $query->latest()->paginate(10);

        return view('staff.assignments.index', compact('assignments', 'status'));
    }

    public function create()
    {
        $courses = Course::whereHas('staff', function ($q) {
            $q->where('user_id', Auth::id());
        })->get();

        return view('staff.assignments.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'total_marks' => 'required|numeric|min:0',
            'passing_marks' => 'required|numeric|min:0|lte:total_marks',
            'due_date' => 'required|date|after:now',
            'attachment' => 'nullable|file|max:20480', // 20MB
        ]);

        $assignment = new Assignment($request->except(['attachment']));
        $assignment->created_by = Auth::id();

        if ($request->hasFile('attachment')) {
            $assignment->attachment_path = $request->file('attachment')->store('assignments', 'public');
        }

        $assignment->save();

        return redirect()->route('staff.assignments.index')->with('success', 'Assignment created successfully.');
    }
}
