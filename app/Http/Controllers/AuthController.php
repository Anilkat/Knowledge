<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Student;
use App\Models\Faculty;
use App\Models\Staff;
use App\Models\ActivityLog;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:admin,librarian,faculty,student',
        ]);

        if (Auth::attempt([ 'email' => $credentials['email'], 'password' => $credentials['password'] ], $request->boolean('remember'))) {
            $user = Auth::user();

            // Check if user is approved (except for admin users)
            if (!$user->hasRole('admin') && $user->approval_status !== 'approved') {
                Auth::logout();
                $request->session()->invalidate();

                if ($user->approval_status === 'pending') {
                    return back()->withErrors([
                        'email' => 'Your registration is pending admin approval. Please wait for approval before logging in.',
                    ])->onlyInput('email', 'role');
                } elseif ($user->approval_status === 'rejected') {
                    return back()->withErrors([
                        'email' => 'Your registration has been rejected. ' . ($user->rejection_reason ? 'Reason: ' . $user->rejection_reason : ''),
                    ])->onlyInput('email', 'role');
                }
            }

            $request->session()->regenerate();

            if (! $user->hasRole($credentials['role'])) {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'The selected role does not match this account.',
                ])->onlyInput('email', 'role');
            }

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'login',
                'details' => 'User logged in successfully.',
                'ip_address' => $request->ip()
            ]);

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email', 'role');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:student,faculty',
            // Student specific
            'student_id' => 'required_if:role,student|nullable|string|unique:students,student_id',
            'department' => 'required|string',
            'semester' => 'required_if:role,student|nullable|string',
            // Faculty specific
            'faculty_id' => 'required_if:role,faculty|nullable|string|unique:faculty,faculty_id',
            'designation' => 'required_if:role,faculty|nullable|string',
        ]);

        DB::transaction(function () use ($request, &$user) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Assign role
            $role = Role::where('name', $request->role)->first();
            if ($role) {
                $user->roles()->attach($role);
            }

            // Create profile
            if ($request->role === 'student') {
                Student::create([
                    'user_id' => $user->id,
                    'student_id' => $request->student_id,
                    'name' => $request->name,
                    'department' => $request->department,
                    'faculty' => 'Science & Technology',
                    'semester' => $request->semester,
                    'email' => $request->email,
                    'status' => 'active'
                ]);
            } else {
                Faculty::create([
                    'user_id' => $user->id,
                    'faculty_id' => $request->faculty_id,
                    'name' => $request->name,
                    'department' => $request->department,
                    'designation' => $request->designation,
                    'email' => $request->email
                ]);
            }

            // Log activity
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'registration',
                'details' => "Registered as {$request->role}.",
                'ip_address' => $request->ip()
            ]);

            Auth::login($user);
        });

        return redirect()->route('dashboard');
    }

    public function showForgotPasswordForm()
    {
        return view('auth.passwords.email');
    }

    public function sendPasswordResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetPasswordForm(Request $request, $token = null)
    {
        return view('auth.passwords.reset', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->password = Hash::make($password);
                $user->setRememberToken(Str::random(60));
                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'logout',
                'details' => 'User logged out.',
                'ip_address' => $request->ip()
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
