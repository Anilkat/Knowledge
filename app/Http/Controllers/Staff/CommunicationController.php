<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\QuestionBank;
use App\Models\Course;

class CommunicationController extends Controller
{
    public function questionBank(Request $request)
    {
        $courses = Course::whereHas('staff', function ($q) {
            $q->where('user_id', Auth::id());
        })->get();

        $query = QuestionBank::where('created_by', Auth::id());
        
        if ($request->has('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        $questions = $query->latest()->paginate(15);

        return view('staff.communication.question-bank', compact('courses', 'questions'));
    }

    public function announcements(Request $request)
    {
        // This would connect to an Announcement model in a fully fleshed app
        return view('staff.communication.announcements');
    }

    public function calendar(Request $request)
    {
        return view('staff.communication.calendar');
    }
    
    public function messages(Request $request)
    {
        return view('staff.communication.messages');
    }
}
