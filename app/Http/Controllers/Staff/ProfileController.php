<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\Faculty;
use App\Models\LearningResource;
use App\Models\Program;
use App\Models\Staff;
use App\Support\AcademicProgramManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $programName = AcademicProgramManager::getStudentProgram($user);

        $stats = [
            'total_courses' => Course::whereHas('staff', fn($q) => $q->where('users.id', $user->id))->count(),
            'total_assignments' => Assignment::where('created_by', $user->id)->count(),
            'total_resources' => LearningResource::where('uploaded_by', $user->id)->count(),
        ];

        $programs = Program::orderBy('name')->get();

        return view('staff.profile', compact('user', 'programName', 'stats', 'programs'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:25',
            'department' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $user->name = $validated['name'];
        if (isset($validated['phone'])) {
            $user->phone = $validated['phone'];
        }

        if ($request->hasFile('photo')) {
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }
            $user->photo = $request->file('photo')->store('profile_photos', 'public');
        }

        $user->save();

        // Update or create linked faculty profile
        if ($user->faculty) {
            $user->faculty->update([
                'name' => $user->name,
                'phone' => $user->phone,
                'department' => $validated['department'] ?? $user->faculty->department,
                'designation' => $validated['designation'] ?? $user->faculty->designation,
            ]);
        } elseif (!empty($validated['department'])) {
            Faculty::create([
                'user_id' => $user->id,
                'faculty_id' => 'FAC-' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'department' => $validated['department'],
                'designation' => $validated['designation'] ?? 'Lecturer / Faculty',
            ]);
        }

        // Update or create linked staff profile
        if ($user->staff) {
            $user->staff->update([
                'name' => $user->name,
                'phone' => $user->phone,
                'role' => $validated['department'] ?? $user->staff->role,
            ]);
        }

        return back()->with('success', 'Staff profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }
}
