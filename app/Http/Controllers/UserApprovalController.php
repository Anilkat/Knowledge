<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserApprovalController extends Controller
{
    /**
     * Show pending user approvals
     */
    public function pending()
    {
        $pendingUsers = User::where('approval_status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'pending_count' => User::where('approval_status', 'pending')->count(),
            'approved_count' => User::where('approval_status', 'approved')->count(),
            'rejected_count' => User::where('approval_status', 'rejected')->count(),
        ];

        return view('admin.users.pending', compact('pendingUsers', 'stats'));
    }

    /**
     * Show all users with approval management
     */
    public function index()
    {
        $users = User::with(['roles', 'approvedBy'])
            ->latest('created_at')
            ->paginate(20);

        $stats = [
            'total_users' => User::count(),
            'pending_count' => User::where('approval_status', 'pending')->count(),
            'approved_count' => User::where('approval_status', 'approved')->count(),
            'rejected_count' => User::where('approval_status', 'rejected')->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * Approve a user
     */
    public function approve(User $user)
    {
        $memberId = $user->member_id ?: $user->formatted_member_id;

        $user->update([
            'member_id'        => $memberId,
            'approval_status'  => 'approved',
            'approved_at'      => Carbon::now(),
            'approved_by'      => Auth::id(),
            'rejection_reason' => null,
        ]);

        return redirect()->route('admin.users.pending')
            ->with('success', "User '{$user->name}' has been approved successfully. Member ID: {$memberId} & QR Code generated.");
    }

    /**
     * Reject a user
     */
    public function reject(Request $request, User $user)
    {
        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $user->update([
            'approval_status' => 'rejected',
            'rejection_reason' => $request->reason,
            'approved_by' => Auth::id(),
        ]);

        return redirect()->route('admin.users.pending')
            ->with('success', "User '{$user->name}' has been rejected.");
    }

    /**
     * Bulk approve users
     */
    public function bulkApprove(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'integer|exists:users,id',
        ]);

        $updated = User::whereIn('id', $request->user_ids)
            ->where('approval_status', 'pending')
            ->update([
                'approval_status' => 'approved',
                'approved_at' => Carbon::now(),
                'approved_by' => Auth::id(),
            ]);

        return redirect()->route('admin.users.pending')
            ->with('success', "{$updated} user(s) have been approved successfully.");
    }

    /**
     * Show user detail for review
     */
    public function show(User $user)
    {
        $user->load(['roles', 'approvedBy', 'student', 'faculty']);

        return view('admin.users.show', compact('user'));
    }
}
