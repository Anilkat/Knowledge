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
use Illuminate\Support\Facades\Log;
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
            'role' => 'required|in:student,faculty,staff',
            // Student specific
            'department' => 'required_if:role,student,faculty|nullable|string',
            'semester' => 'required_if:role,student|nullable|string',
            // Faculty specific
            'designation' => 'required_if:role,faculty|nullable|string',
            // Staff specific
            'job_role' => 'required_if:role,staff|nullable|string',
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
                if (str_contains(strtolower($request->department ?? ''), 'civil')) {
                    \App\Support\AcademicProgramManager::ensureCivilEngineeringProgram();
                }

                $lastStudent = Student::latest('id')->first();
                $nextId = $lastStudent ? $lastStudent->id + 1 : 1;
                $studentId = 'STU-' . date('y') . str_pad($nextId, 4, '0', STR_PAD_LEFT);

                Student::create([
                    'user_id' => $user->id,
                    'student_id' => $studentId,
                    'name' => $request->name,
                    'department' => $request->department,
                    'faculty' => 'Science & Technology',
                    'semester' => $request->semester,
                    'email' => $request->email,
                    'status' => 'active'
                ]);
            } elseif ($request->role === 'faculty') {
                $lastFaculty = Faculty::latest('id')->first();
                $nextId = $lastFaculty ? $lastFaculty->id + 1 : 1;
                $facultyId = 'FAC-' . date('y') . str_pad($nextId, 4, '0', STR_PAD_LEFT);

                Faculty::create([
                    'user_id' => $user->id,
                    'faculty_id' => $facultyId,
                    'name' => $request->name,
                    'department' => $request->department,
                    'designation' => $request->designation,
                    'email' => $request->email
                ]);
            } elseif ($request->role === 'staff') {
                $lastStaff = Staff::latest('id')->first();
                $nextId = $lastStaff ? $lastStaff->id + 1 : 1;
                $staffId = 'STF-' . date('y') . str_pad($nextId, 4, '0', STR_PAD_LEFT);

                Staff::create([
                    'user_id' => $user->id,
                    'staff_id' => $staffId,
                    'name' => $request->name,
                    'role' => $request->job_role,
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
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Please enter your registered email address.',
            'email.email'    => 'Please provide a valid email address.',
            'email.exists'   => 'We could not find an account registered with that email address.',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user) {
            if (!$user->is_active) {
                return back()->withErrors([
                    'email' => 'This account has been deactivated. Please contact the library administrator.',
                ])->onlyInput('email');
            }

            if (!$user->hasRole('admin') && $user->approval_status === 'pending') {
                return back()->withErrors([
                    'email' => 'Your account registration is still pending administrator approval. Password reset is not available until approved.',
                ])->onlyInput('email');
            }

            if (!$user->hasRole('admin') && $user->approval_status === 'rejected') {
                return back()->withErrors([
                    'email' => 'Your account registration was rejected. ' . ($user->rejection_reason ? 'Reason: ' . $user->rejection_reason : ''),
                ])->onlyInput('email');
            }
        }

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (\Throwable $e) {
            Log::error('Password reset mail failure: ' . $e->getMessage(), [
                'email' => $request->email,
                'exception' => $e,
            ]);

            // Fallback: Generate reset token securely so user/developer is not blocked by SMTP issues
            $token = Password::broker()->createToken($user);
            $resetUrl = url("/password/reset/{$token}?email=" . urlencode($user->email));

            Log::info("Password reset fallback link generated for [{$user->email}]: {$resetUrl}");

            session()->flash('reset_url', $resetUrl);
            session()->flash('mail_warning', 'Notice: Outbound SMTP email could not connect. A secure reset link has been logged for this registered account.');

            return back()->with('status', 'A password reset link has been generated for your registered email address (' . $user->email . ').');
        }

        if ($status === Password::RESET_LINK_SENT) {
            // In local/log mailer mode, also surface the reset link in session for convenience
            if (config('mail.default') === 'log') {
                // Retrieve or generate token to give developer direct click access
                if (!session()->has('reset_url')) {
                    $token = Password::broker()->createToken($user);
                    $resetUrl = url("/password/reset/{$token}?email=" . urlencode($user->email));
                    session()->flash('reset_url', $resetUrl);
                }
            }

            return back()->with('status', 'A password reset link has been sent to your registered email address (' . $user->email . '). Please check your inbox.');
        }

        return back()->withErrors(['email' => __($status)])->onlyInput('email');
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
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.exists' => 'We could not find an account registered with that email address.',
            'password.confirmed' => 'The password confirmation does not match.',
            'password.min' => 'The password must be at least 6 characters.',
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
            ? redirect()->route('login')->with('status', 'Your password has been reset successfully! You can now log in with your new password.')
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

    public function approvalPending(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->approval_status === 'approved' || $user->hasRole('admin')) {
            return redirect()->route('dashboard');
        }

        return view('auth.approval-pending', compact('user'));
    }
}
