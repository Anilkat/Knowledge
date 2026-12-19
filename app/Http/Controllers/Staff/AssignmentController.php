<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\Program;
use App\Models\Semester;
use App\Models\Student;
use App\Support\AcademicProgramManager;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status'); // pending or graded
        $user = Auth::user();

        $query = Assignment::with(['course.program', 'program', 'semester', 'creator'])
            ->withCount('submissions');

        if ($user && !$user->hasRole(['admin', 'librarian'])) {
            $query->where(function($q) use ($user) {
                $q->where('created_by', $user->id)
                  ->orWhereHas('course.staff', function ($sq) use ($user) {
                      $sq->where('user_id', $user->id);
                  });
            });
        }

        if ($request->has('course_id') && !empty($request->course_id) && $request->course_id !== 'all') {
            $query->where('course_id', $request->course_id);
        }

        if ($request->has('program_id') && !empty($request->program_id) && $request->program_id !== 'all') {
            $query->where('program_id', $request->program_id);
        }

        if ($request->has('semester_id') && !empty($request->semester_id) && $request->semester_id !== 'all') {
            $query->where('semester_id', $request->semester_id);
        }

        $assignments = $query->latest()->paginate(10);

        return view('staff.assignments.index', compact('assignments', 'status'));
    }

    public function create()
    {
        AcademicProgramManager::ensureAllAcademicStructure();

        $programs = Program::with('department')->orderBy('name')->get();
        $semesters = Semester::where('order_index', '<=', 6)->orderBy('order_index')->get();
        $courses = Course::with(['program', 'semester'])->orderBy('code')->get();

        // Enrolled students to allow optional individual student targeting
        $students = Student::with('user')
            ->whereNotNull('user_id')
            ->orderBy('name')
            ->get();

        return view('staff.assignments.create', compact('programs', 'semesters', 'courses', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'program_id' => 'required|exists:programs,id',
            'semester_id' => 'required|exists:semesters,id',
            'course_id' => 'required|exists:courses,id',
            'questions' => 'nullable|string',
            'description' => 'nullable|string',
            'total_marks' => 'required|numeric|min:0',
            'passing_marks' => 'required|numeric|min:0|lte:total_marks',
            'due_date' => 'required|date',
            'attachment' => 'nullable|file|max:20480', // 20MB
            'assigned_student_ids' => 'nullable|array',
            'assigned_student_ids.*' => 'exists:users,id',
        ]);

        $program = Program::findOrFail($request->program_id);
        $semester = Semester::findOrFail($request->semester_id);

        $assignment = new Assignment();
        $assignment->title = $request->title;
        
        $questions = $request->input('questions');
        $description = $request->input('description');

        if (empty($questions) && !empty($description)) {
            $questions = $description;
        } elseif (empty($description) && !empty($questions)) {
            $description = "Please solve and submit the assignment questions detailed below.";
        }

        $assignment->questions = $questions;
        $assignment->description = $description;
        $assignment->program_id = $program->id;
        $assignment->semester_id = $semester->id;
        $assignment->department_id = $program->department_id;
        $assignment->course_id = $request->course_id;
        $assignment->total_marks = $request->total_marks;
        $assignment->passing_marks = $request->passing_marks;
        $assignment->due_date = $request->due_date;
        $assignment->created_by = Auth::id();

        // If specific student targeting was chosen, record the student user IDs; otherwise null = entire program/semester
        if ($request->input('target_mode') === 'specific' && !empty($request->assigned_student_ids)) {
            $assignment->assigned_student_ids = array_map('intval', $request->assigned_student_ids);
        } else {
            $assignment->assigned_student_ids = null;
        }

        if ($request->hasFile('attachment')) {
            $assignment->attachment_path = $request->file('attachment')->store('assignments', 'public');
        }

        $assignment->save();

        // Ensure current staff member is associated with course
        try {
            DB::table('staff_courses')->updateOrInsert(
                ['user_id' => Auth::id(), 'course_id' => $assignment->course_id]
            );
        } catch (\Throwable $e) {}

        return redirect()->route('staff.assignments.index')->with('success', "Assignment '{$assignment->title}' created and assigned to {$program->name} ({$semester->name}) students.");
    }

    public function submissions(Assignment $assignment)
    {
        return redirect()->route('staff.assignments.index');
    }

    public function destroy(Assignment $assignment)
    {
        $user = Auth::user();
        
        $canDelete = false;
        if ($user) {
            if ($user->hasRole(['admin', 'librarian', 'staff', 'faculty']) || $user->staff || $user->faculty) {
                $canDelete = true;
            } elseif ($assignment->created_by === $user->id) {
                $canDelete = true;
            } elseif ($assignment->course && $assignment->course->staff()->where('users.id', $user->id)->exists()) {
                $canDelete = true;
            }
        }

        if (!$canDelete) {
            abort(403, 'Unauthorized action. You can only delete assignments created by you or belonging to your assigned courses.');
        }

        // Delete attachment if exists
        if ($assignment->attachment_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($assignment->attachment_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($assignment->attachment_path);
        }

        $title = $assignment->title ?: 'Assignment #' . $assignment->id;
        $assignment->delete();

        return redirect()->route('staff.assignments.index')->with('success', "Assignment '{$title}' deleted successfully.");
    }
}


