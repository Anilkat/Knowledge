<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\LearningResource;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudyResourceController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'all');
        $user = Auth::user();
        $studentDept = $user->student ? $user->student->department : null;
        
        $query = LearningResource::with(['uploader', 'course'])
            ->where(function($q) {
                $q->where('visibility', 'public')
                  ->orWhere('visibility', 'students');
            });
            
        // Filter by student's department if they belong to one
        if ($studentDept) {
            $dept = Department::where('name', $studentDept)->first();
            if ($dept) {
                $query->where(function($q) use ($dept) {
                    $q->where('department_id', $dept->id)
                      ->orWhereNull('department_id');
                });
            }
        }
        
        if ($type !== 'all') {
            $query->where('type', $type);
        }
        
        $resources = $query->orderBy('created_at', 'desc')->paginate(12);
        
        return view('student.study-resources.index', compact('resources', 'type'));
    }
    
    public function show(LearningResource $resource)
    {
        // Increment view count
        $resource->increment('view_count');
        return view('student.study-resources.show', compact('resource'));
    }
}
