<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberVerificationController extends Controller
{
    /**
     * Public / Internal member verification page when QR code is scanned
     */
    public function verify($code)
    {
        $user = $this->resolveUserFromCode($code);

        if (!$user) {
            return view('members.verify', [
                'user' => null,
                'searchedCode' => $code,
                'error' => 'No active library member found with this QR code or Member ID.'
            ]);
        }

        $user->load(['roles', 'student', 'faculty', 'staff', 'approvedBy']);

        // Borrowing intelligence
        $activeLoansCount = Borrowing::where('user_id', $user->id)
            ->whereIn('status', ['issued', 'overdue'])
            ->count();

        $overdueLoansCount = Borrowing::where('user_id', $user->id)
            ->where('status', 'overdue')
            ->count();

        $isEligible = ($user->approval_status === 'approved') && ($user->is_active !== false) && ($overdueLoansCount === 0);

        return view('members.verify', compact('user', 'activeLoansCount', 'overdueLoansCount', 'isEligible'));
    }

    /**
     * API lookup for scanner (Used by Circulation and hardware scanners)
     */
    public function lookup(Request $request)
    {
        $code = trim($request->input('code', ''));

        if (empty($code)) {
            return response()->json([
                'success' => false,
                'message' => 'No barcode or QR code payload provided.'
            ], 400);
        }

        $user = $this->resolveUserFromCode($code);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Member not found.'
            ], 404);
        }

        $user->load(['roles', 'student', 'faculty', 'staff']);

        $roleName = $user->roles->first()?->name ?? 'member';
        $department = $user->student?->department ?? $user->faculty?->department ?? $user->staff?->department ?? 'General';
        $semester = $user->student?->semester ?? null;

        $overdueCount = Borrowing::where('user_id', $user->id)->where('status', 'overdue')->count();
        $activeLoans = Borrowing::where('user_id', $user->id)->whereIn('status', ['issued', 'overdue'])->count();

        $photoUrl = null;
        if ($user->student && $user->student->photo) {
            $photoUrl = asset('storage/' . $user->student->photo);
        } elseif ($user->faculty && $user->faculty->photo) {
            $photoUrl = asset('storage/' . $user->faculty->photo);
        } elseif ($user->photo) {
            $photoUrl = asset('storage/' . $user->photo);
        }

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'member_id' => $user->formatted_member_id,
                'role' => ucfirst($roleName),
                'department' => $department,
                'semester' => $semester,
                'photo_url' => $photoUrl,
                'approval_status' => $user->approval_status,
                'is_active' => $user->is_active ?? true,
                'active_loans' => $activeLoans,
                'overdue_count' => $overdueCount,
                'is_eligible' => ($user->approval_status === 'approved') && ($overdueCount === 0),
            ]
        ]);
    }

    /**
     * Resolve user from raw string, member_id, or JSON QR payload
     */
    protected function resolveUserFromCode(string $code): ?User
    {
        $code = trim($code);

        // Check if string is a JSON payload from a 2D QR Scanner
        if (str_starts_with($code, '{') && str_ends_with($code, '}')) {
            $decoded = json_decode($code, true);
            if (is_array($decoded)) {
                if (!empty($decoded['member_id'])) {
                    $code = $decoded['member_id'];
                } elseif (!empty($decoded['user_id'])) {
                    return User::find($decoded['user_id']);
                }
            }
        }

        // Search by member_id
        $user = User::where('member_id', $code)->first();
        if ($user) return $user;

        // Search by formatted member code STU-YYYY-XXXX
        if (preg_match('/^[A-Z]{3}-\d{4}-(\d+)$/i', $code, $matches)) {
            $id = (int) $matches[1];
            $user = User::find($id);
            if ($user) return $user;
        }

        // Search by MEM000X
        if (preg_match('/^MEM0*(\d+)$/i', $code, $matches)) {
            $id = (int) $matches[1];
            $user = User::find($id);
            if ($user) return $user;
        }

        // Search by student_id in students table
        $user = User::whereHas('student', function ($q) use ($code) {
            $q->where('student_id', $code);
        })->first();
        if ($user) return $user;

        // Search by email or phone
        $user = User::where('email', $code)->orWhere('phone', $code)->first();
        if ($user) return $user;

        // Search by numeric primary ID
        if (is_numeric($code)) {
            $user = User::find((int) $code);
            if ($user) return $user;
        }

        return null;
    }
}
