<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Use Laravel's built in notification system (assuming it's configured in User model)
        // Since we are mocking phase 3 UI primarily:
        $notifications = collect([]); 
        
        if (method_exists($user, 'notifications')) {
            $notifications = $user->notifications()->paginate(15);
        }
        
        return view('student.notifications.index', compact('notifications'));
    }
}
