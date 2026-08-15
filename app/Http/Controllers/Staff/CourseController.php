<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\LearningResource;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Fetch courses assigned to this staff member
        $courses = Course::whereHas('staff', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->with(['program', 'semester'])->paginate(12);

        return view('staff.courses.index', compact('courses'));
    }
}
