<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // If the logged in user is a librarian and not inspecting a specific student, show librarian profile
        if ($user && $user->hasRole('librarian') && !$request->filled('student_id') && !$request->filled('user_id')) {
            return redirect()->route('librarian.profile');
        }

        return view('student.profile');
    }
}
