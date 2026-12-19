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
        
        $activeBorrowings = Borrowing::where('user_id', $user->id)
            ->whereIn('status', ['issued', 'overdue'])
            ->with(['bookCopy.book'])
            ->get();
        $activeLoans = $activeBorrowings->count();
        $borrowedBookIds = $activeBorrowings->pluck('bookCopy.book_id')->filter()->unique()->values();
        $borrowedBooksList = $activeBorrowings->map(function($b) {
            return [
                'borrowing_id' => $b->id,
                'book_id' => $b->bookCopy?->book_id,
                'book_title' => $b->bookCopy?->book?->title,
                'copy_code' => $b->bookCopy?->copy_code,
                'due_date' => $b->due_date,
            ];
        });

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
                'borrowed_book_ids' => $borrowedBookIds,
                'borrowed_books' => $borrowedBooksList,
            ]
        ]);
    }

    /**
     * Resolve user from raw string, member_id, URL, or JSON QR payload
     */
    protected function resolveUserFromCode(string $code): ?User
    {
        $code = trim($code);
        if (empty($code)) {
            return null;
        }

        // 1. If scanned as a URL (e.g. from QR code scan: http://127.0.0.1:8000/verify/member/STU-2026-0011)
        if (preg_match('/verify\/member\/([^\/\?\#]+)/i', $code, $urlMatches)) {
            $code = urldecode($urlMatches[1]);
        } elseif (preg_match('/^https?:\/\//i', $code) || str_contains($code, '/')) {
            $parsed = parse_url($code);
            if (!empty($parsed['query'])) {
                parse_str($parsed['query'], $params);
                if (!empty($params['code'])) {
                    $code = urldecode($params['code']);
                } elseif (!empty($params['member_id'])) {
                    $code = urldecode($params['member_id']);
                }
            }
            if (empty($code) || str_contains($code, '/')) {
                $path = $parsed['path'] ?? $code;
                $segments = array_values(array_filter(explode('/', trim($path, '/'))));
                if (!empty($segments)) {
                    $code = urldecode(end($segments));
                }
            }
        }

        $code = trim($code);

        // 2. Check if string is a JSON payload from a 2D QR Scanner
        if (str_starts_with($code, '{') && str_ends_with($code, '}')) {
            $decoded = json_decode($code, true);
            if (is_array($decoded)) {
                if (!empty($decoded['user_id'])) {
                    $user = User::find($decoded['user_id']);
                    if ($user) return $user;
                }
                if (!empty($decoded['member_id'])) {
                    $code = trim($decoded['member_id']);
                } elseif (!empty($decoded['verify_url'])) {
                    return $this->resolveUserFromCode($decoded['verify_url']);
                }
            }
        }

        // 3. Search by exact or case-insensitive member_id column
        $user = User::where('member_id', $code)
            ->orWhereRaw('LOWER(member_id) = ?', [strtolower($code)])
            ->first();
        if ($user) return $user;

        // 4. Search by formatted member code STU-YYYY-XXXX / FAC-YYYY-XXXX / LIB-YYYY-XXXX
        if (preg_match('/^[A-Z]{3}-\d{4}-(\d+)$/i', $code, $matches)) {
            $id = (int) $matches[1];
            $user = User::find($id);
            if ($user) return $user;
        }

        // 5. Search by MEM000X or generic prefix ending with numeric ID (e.g. STU-11, MEM-0011)
        if (preg_match('/^MEM0*(\d+)$/i', $code, $matches)) {
            $id = (int) $matches[1];
            $user = User::find($id);
            if ($user) return $user;
        }
        if (preg_match('/[A-Z]+[^\d]+(\d+)$/i', $code, $matches)) {
            $id = (int) $matches[1];
            $user = User::find($id);
            if ($user) return $user;
        }

        // 6. Search by numeric primary ID
        if (is_numeric($code)) {
            $user = User::find((int) $code);
            if ($user) return $user;
        }

        // 7. Search by student_id in students table
        $user = User::whereHas('student', function ($q) use ($code) {
            $q->where('student_id', $code)
              ->orWhereRaw('LOWER(student_id) = ?', [strtolower($code)]);
        })->first();
        if ($user) return $user;

        // 8. Search by email or phone
        $user = User::where('email', $code)->orWhere('phone', $code)->first();
        if ($user) return $user;

        // 9. Check dynamic formatted_member_id across users
        $allUsers = User::all();
        foreach ($allUsers as $candidate) {
            if (strcasecmp($candidate->formatted_member_id, $code) === 0) {
                return $candidate;
            }
        }

        return null;
    }
}
