<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Faculty;
use App\Models\Staff;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UserController extends Controller
{
    /**
     * Display a listing of users with search & filters
     */
    public function index(Request $request)
    {
        $query = User::with(['roles', 'approvedBy'])->latest('created_at');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('member_id', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('approval_status', $request->status);
        }

        if ($request->filled('role')) {
            $query->whereHas('roles', fn($q) => $q->where('name', $request->role));
        }

        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, [5, 10, 25, 50, 100])) {
            $perPage = 10;
        }

        $users = $query->paginate($perPage)->withQueryString();

        $stats = [
            'total_users'    => User::count(),
            'pending_count'  => User::where('approval_status', 'pending')->count(),
            'approved_count' => User::where('approval_status', 'approved')->count(),
            'rejected_count' => User::where('approval_status', 'rejected')->count(),
            'active_count'   => Schema::hasColumn('users', 'is_active')
                                    ? User::where('is_active', true)->count()
                                    : User::where('approval_status', 'approved')->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * Show pending approvals
     */
    public function pending()
    {
        $users = User::where('approval_status', 'pending')
            ->latest('created_at')
            ->paginate(15);

        $stats = [
            'pending_count'  => User::where('approval_status', 'pending')->count(),
            'approved_count' => User::where('approval_status', 'approved')->count(),
            'rejected_count' => User::where('approval_status', 'rejected')->count(),
        ];

        return view('admin.users.pending', compact('users', 'stats'));
    }

    /**
     * Show user detail
     */
    public function show(User $user)
    {
        $user->load(['roles', 'approvedBy', 'student', 'faculty']);

        $borrowingHistory = Borrowing::where('user_id', $user->id)
            ->with(['book', 'librarian'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.users.show', compact('user', 'borrowingHistory'));
    }

    /**
     * Show form to create new user
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        // Ensure phone & photo columns exist on users table
        if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'phone')) {
            \Illuminate\Support\Facades\Schema::table('users', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->string('phone')->nullable();
            });
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'photo')) {
            \Illuminate\Support\Facades\Schema::table('users', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->string('photo')->nullable();
            });
        }

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'phone'         => 'nullable|string|max:50',
            'photo'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            'password'      => 'required|string|min:8|confirmed',
            'role'          => 'required|in:student,faculty,staff,admin',
            'department'    => 'nullable|string|max:255',
            'enrollment_id' => 'nullable|string',
            'faculty_code'  => 'nullable|string',
        ]);

        // Keep plain-text copy before hashing so we can include it in the welcome email.
        $plainPassword = $validated['password'];

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('user_photos', 'public');
        }

        $user = User::create([
            'name'            => $validated['name'],
            'email'           => $validated['email'],
            'phone'           => $validated['phone'] ?? null,
            'photo'           => $photoPath,
            'member_id'       => $this->generateMemberId(),
            'password'        => Hash::make($validated['password']),
            'approval_status' => 'approved',
            'approved_at'     => now(),
            'approved_by'     => Auth::id(),
            'is_active'       => true,
        ]);

        // Assign role
        $role = \App\Models\Role::where('name', $validated['role'])->first();
        if ($role) {
            $user->roles()->attach($role);
        }

        // Create role-specific profile
        if ($validated['role'] === 'student') {
            $studentId = !empty($validated['enrollment_id']) ? $validated['enrollment_id'] : ('STU-' . date('Y') . '-' . str_pad($user->id, 4, '0', STR_PAD_LEFT));
            Student::create([
                'user_id'       => $user->id,
                'student_id'    => $studentId,
                'enrollment_id' => $studentId,
                'name'          => $validated['name'],
                'email'         => $validated['email'],
                'phone'         => $validated['phone'] ?? null,
                'department'    => $validated['department'] ?? 'General',
                'faculty'       => 'General',
                'semester'      => '1st',
                'photo'         => $photoPath,
            ]);
        } elseif ($validated['role'] === 'faculty') {
            Faculty::create([
                'user_id'      => $user->id,
                'faculty_id'   => $validated['faculty_code'] ?? ('FAC-' . str_pad($user->id, 4, '0', STR_PAD_LEFT)),
                'name'         => $validated['name'],
                'email'        => $validated['email'],
                'phone'        => $validated['phone'] ?? null,
                'faculty_code' => $validated['faculty_code'] ?? null,
                'department'   => $validated['department'] ?? 'General',
                'designation'  => 'Faculty Member',
            ]);
        } elseif ($validated['role'] === 'staff') {
            Staff::create([
                'user_id'  => $user->id,
                'staff_id' => 'STF-' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'phone'    => $validated['phone'] ?? null,
                'role'     => 'Staff Member',
            ]);
        }

        // Send welcome email directly (synchronous — no queue needed).
        try {
            $appName  = config('app.name', 'GyanKosh Library');
            $loginUrl = url('/login');
            $userName = $user->name;
            $userEmail = $user->email;

            Mail::raw(
                "Hello {$userName},\n\n" .
                "Welcome to {$appName}! An administrator has created an account for you.\n\n" .
                "Your Login Credentials:\n" .
                "  Email   : {$userEmail}\n" .
                "  Password: {$plainPassword}\n\n" .
                "Login here: {$loginUrl}\n\n" .
                "For your security, please change your password immediately after your first login.\n\n" .
                "If you did not expect this account, please contact the library administration.\n\n" .
                "Best regards,\n{$appName} Administration",
                function ($message) use ($userEmail, $userName, $appName) {
                    $message->to($userEmail, $userName)
                            ->subject("Your {$appName} Account Has Been Created");
                }
            );

            Log::info("Welcome email sent to {$userEmail} for new user ID {$user->id}");
        } catch (\Exception $e) {
            Log::error('Welcome email failed for user ' . $user->id . ': ' . $e->getMessage());
        }

        return redirect()->route('admin.users.index')->with('success', "User '{$user->name}' created successfully. A welcome email has been sent to {$user->email}.");
    }

    /**
     * Show form to edit user
     */
    public function edit(User $user)
    {
        $user->load(['roles', 'student', 'faculty']);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update user
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email,' . $user->id,
            'phone'      => 'nullable|string|unique:users,phone,' . $user->id,
            'department' => 'nullable|string|max:255',
        ]);

        $user->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? $user->phone,
        ]);

        // Update department in related profile
        if ($user->student) {
            $user->student->update(['department' => $validated['department'] ?? $user->student->department]);
        } elseif ($user->faculty) {
            $user->faculty->update(['department' => $validated['department'] ?? $user->faculty->department]);
        }

        return redirect()->route('admin.users.show', $user)->with('success', 'User updated successfully.');
    }

    /**
     * Delete user
     */
    public function destroy(User $user)
    {
        // Prevent deleting yourself
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', "User '{$name}' deleted successfully.");
    }

    /**
     * Reset user password
     */
    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'new_password'              => 'required|string|min:8|confirmed',
            'new_password_confirmation' => 'required|string',
        ]);

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return redirect()->route('admin.users.show', $user)->with('success', "Password for '{$user->name}' has been reset.");
    }

    /**
     * Approve user
     */
    public function approve(User $user)
    {
        $memberId = $user->member_id ?: $user->formatted_member_id;

        $user->update([
            'member_id'        => $memberId,
            'approval_status'  => 'approved',
            'approved_at'      => now(),
            'approved_by'      => Auth::id(),
            'rejection_reason' => null,
        ]);

        return redirect()->back()->with('success', "User '{$user->name}' approved. Member ID: {$memberId} & QR Code generated.");
    }

    /**
     * Reject user
     */
    public function reject(Request $request, User $user)
    {
        $request->validate(['reason' => 'nullable|string|max:500']);

        $user->update([
            'approval_status' => 'rejected',
            'rejection_reason' => $request->reason,
            'approved_by'     => Auth::id(),
        ]);

        return redirect()->back()->with('success', "User '{$user->name}' rejected.");
    }

    /**
     * Activate user
     */
    public function activate(User $user)
    {
        $user->update(['is_active' => true]);
        return redirect()->back()->with('success', "User '{$user->name}' activated.");
    }

    /**
     * Deactivate user
     */
    public function deactivate(User $user)
    {
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'You cannot deactivate your own account.');
        }
        $user->update(['is_active' => false]);
        return redirect()->back()->with('success', "User '{$user->name}' deactivated.");
    }

    /**
     * Bulk approve users
     */
    public function bulkApprove(Request $request)
    {
        $request->validate([
            'user_ids'   => 'required|array|min:1',
            'user_ids.*' => 'integer|exists:users,id',
        ]);

        $updated = User::whereIn('id', $request->user_ids)
            ->where('approval_status', 'pending')
            ->update([
                'approval_status' => 'approved',
                'approved_at'     => now(),
                'approved_by'     => Auth::id(),
            ]);

        return redirect()->back()->with('success', "{$updated} user(s) approved.");
    }

    /**
     * Bulk delete users
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'user_ids'   => 'required|array|min:1',
            'user_ids.*' => 'integer|exists:users,id',
        ]);

        // Exclude self
        $ids = array_filter($request->user_ids, fn($id) => $id != Auth::id());
        $deleted = User::whereIn('id', $ids)->delete();

        return redirect()->back()->with('success', "{$deleted} user(s) deleted.");
    }

    /**
     * Export users to CSV
     */
    public function export(Request $request, $format = 'csv')
    {
        $users = User::with('roles')->get();

        $data = $users->map(function ($user) {
            return [
                'Member ID'  => $user->member_id,
                'Name'       => $user->name,
                'Email'      => $user->email,
                'Phone'      => $user->phone,
                'Role'       => $user->roles->pluck('name')->join(', '),
                'Status'     => $user->approval_status,
                'Active'     => $user->is_active ? 'Yes' : 'No',
                'Created'    => $user->created_at->format('Y-m-d'),
            ];
        });

        if ($format === 'excel') {
            return $this->exportToExcel($data, 'users');
        }

        return $this->exportToCsv($data, 'users');
    }

    /**
     * Generate unique member ID
     */
    private function generateMemberId()
    {
        $prefix = 'LIB-' . date('Y');
        $lastUser = User::where('member_id', 'like', $prefix . '%')
            ->latest('member_id')
            ->first();

        $number = $lastUser
            ? ((int) substr($lastUser->member_id, -5)) + 1
            : 1;

        return $prefix . '-' . str_pad($number, 5, '0', STR_PAD_LEFT);
    }

    private function exportToCsv($data, $filename)
    {
        $csv = fopen('php://memory', 'r+');

        if ($data->isNotEmpty()) {
            fputcsv($csv, array_keys($data->first()));
            foreach ($data as $row) {
                fputcsv($csv, array_values($row));
            }
        }

        rewind($csv);
        $content = stream_get_contents($csv);
        fclose($csv);

        return response($content, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
        ]);
    }

    private function exportToExcel($data, $filename)
    {
        return $this->exportToCsv($data, $filename);
    }
}
