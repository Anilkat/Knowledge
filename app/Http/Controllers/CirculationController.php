<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\BookReturn;
use App\Models\Reservation;
use App\Models\Fine;
use App\Models\Setting;
use App\Models\ActivityLog;
use App\Services\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CirculationController extends Controller
{
    protected AIService $aiService;

    public function __construct(AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function index()
    {
        $borrowings = Borrowing::with(['bookCopy.book.author', 'user'])
            ->orderBy('id', 'desc')
            ->paginate(10, ['*'], 'borrowings_page');

        $reservations = Reservation::with(['book.author', 'book.copies', 'bookCopy', 'user'])
            ->orderBy('id', 'desc')
            ->paginate(10, ['*'], 'reservations_page');

        $renewalRequests = Borrowing::with(['bookCopy.book.author', 'user', 'reviewer'])
            ->whereNotNull('renewal_status')
            ->orderByRaw("CASE WHEN renewal_status = 'pending' THEN 0 ELSE 1 END")
            ->orderBy('renewal_requested_at', 'desc')
            ->paginate(10, ['*'], 'renewals_page');

        $pendingRenewalsCount = Borrowing::where('renewal_status', 'pending')->count();

        return view('circulation.index', compact('borrowings', 'reservations', 'renewalRequests', 'pendingRenewalsCount'));
    }

    public function issueBook(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'nullable|exists:books,id',
            'copy_code' => 'nullable|string',
        ]);

        $copy = null;
        if ($request->filled('copy_code')) {
            $scannedCode = trim($request->copy_code);
            if (preg_match('/^https?:\/\//i', $scannedCode) || str_contains($scannedCode, '/')) {
                $path = parse_url($scannedCode, PHP_URL_PATH) ?? $scannedCode;
                $segments = array_values(array_filter(explode('/', trim($path, '/'))));
                if (!empty($segments)) {
                    $scannedCode = urldecode(end($segments));
                }
            }
            $scannedCode = trim($scannedCode);
            $copy = BookCopy::with('book')
                ->where('copy_code', $scannedCode)
                ->where('status', 'available')
                ->first();

            if (!$copy) {
                // Try finding by book_code or ISBN if copy_code not exact
                $bookByCode = Book::where('book_code', $scannedCode)
                    ->orWhere('isbn', $scannedCode)
                    ->first();

                if ($bookByCode) {
                    $copy = BookCopy::where('book_id', $bookByCode->id)
                        ->where('status', 'available')
                        ->first();
                }
            }

            if (!$copy) {
                return back()->with('error', "No available copy found for barcode '{$scannedCode}'.");
            }
            $book = $copy->book;
        } elseif ($request->filled('book_id')) {
            $book = Book::findOrFail($request->book_id);
            // Check available copies
            $copy = BookCopy::where('book_id', $book->id)
                ->where('status', 'available')
                ->first();

            if (!$copy) {
                return back()->with('error', 'No available copies for this book.');
            }
        } else {
            return back()->with('error', 'Please select a book or scan a book barcode.');
        }

        // Check borrowing limits
        $user = \App\Models\User::findOrFail($request->user_id);

        // Prevent duplicate book assignment: do not assign duplicate books to users
        $alreadyIssued = Borrowing::where('user_id', $user->id)
            ->whereIn('status', ['issued', 'overdue'])
            ->whereHas('bookCopy', function ($q) use ($book) {
                $q->where('book_id', $book->id);
            })
            ->first();

        if ($alreadyIssued) {
            $dueClean = Carbon::parse($alreadyIssued->due_date)->format('Y-m-d');
            return back()->with('error', "Cannot issue duplicate book: {$user->name} already has an active copy of '{$book->title}' checked out (Due on {$dueClean}).");
        }

        $activeBorrowings = Borrowing::where('user_id', $user->id)
            ->whereIn('status', ['issued', 'overdue'])
            ->count();

        $maxBorrow = $user->hasRole('faculty')
            ? (int) Setting::get('max_borrow_faculty', 7)
            : (int) Setting::get('max_borrow_student', 3);

        if ($activeBorrowings >= $maxBorrow) {
            return back()->with('error', "User has reached the maximum borrowing limit ({$maxBorrow} books).");
        }

        $loanDuration = $user->hasRole('faculty')
            ? (int) Setting::get('loan_duration_faculty', 30)
            : (int) Setting::get('loan_duration_student', 14);

        // Issue
        $borrowing = Borrowing::create([
            'book_copy_id' => $copy->id,
            'user_id' => $user->id,
            'issued_by' => Auth::id(),
            'issue_date' => Carbon::today()->toDateString(),
            'due_date' => Carbon::today()->addDays($loanDuration)->toDateString(),
            'status' => 'issued'
        ]);

        $copy->update(['status' => 'issued']);
        $book->decrement('available_copies');

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'issue_book',
            'details' => "Issued '{$book->title}' (Copy: {$copy->copy_code}) to User #{$user->id} ({$user->name})",
            'ip_address' => $request->ip()
        ]);

        \App\Models\SystemLog::log(
            'book_issued',
            Auth::id() ?: $user->id,
            Borrowing::class,
            $borrowing->id,
            [
                'book_title' => $book->title,
                'copy_code' => $copy->copy_code,
                'borrower_name' => $user->name,
                'borrower_id' => $user->id,
                'due_date' => $borrowing->due_date
            ]
        );

        $dueDateClean = Carbon::parse($borrowing->due_date)->format('Y-m-d');
        return back()->with('success', "Book '{$book->title}' issued successfully. Due: {$dueDateClean}");
    }

    public function returnBook(Request $request)
    {
        $request->validate([
            'borrowing_id' => 'required|exists:borrowings,id',
        ]);

        $borrowing = Borrowing::with('bookCopy.book')->findOrFail($request->borrowing_id);

        if ($borrowing->status === 'returned') {
            return back()->with('error', 'This book has already been returned.');
        }

        $returnDate = Carbon::today();
        $dueDate = Carbon::parse($borrowing->due_date);
        $fineAmount = 0.00;

        if ($returnDate->gt($dueDate)) {
            $overdueDays = (int) round(abs($returnDate->diffInDays($dueDate)));
            $graceDays = (int) Setting::get('grace_period_days', 0);
            $billableDays = max(0, $overdueDays - $graceDays);
            $fineRate = (float) (Setting::get('fine_per_day') ?? Setting::get('fine_rate', 10.00));
            $maxFine = (float) Setting::get('max_fine_amount', 500.00);
            $fineAmount = min($maxFine, $billableDays * $fineRate);
        }

        BookReturn::create([
            'borrowing_id' => $borrowing->id,
            'return_date' => $returnDate->toDateString(),
            'received_by' => Auth::id(),
            'fine_amount' => $fineAmount,
            'status' => 'completed'
        ]);

        $borrowing->update(['status' => 'returned']);
        $borrowing->bookCopy->update(['status' => 'available']);
        $borrowing->bookCopy->book->increment('available_copies');

        if ($fineAmount > 0) {
            Fine::create([
                'borrowing_id' => $borrowing->id,
                'user_id' => $borrowing->user_id,
                'fine_amount' => $fineAmount,
                'paid_status' => 'unpaid',
            ]);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'return_book',
            'details' => "Returned '{$borrowing->bookCopy->book->title}' (Copy: {$borrowing->bookCopy->copy_code}). Fine: Rs.{$fineAmount}",
            'ip_address' => $request->ip()
        ]);

        \App\Models\SystemLog::log(
            'book_returned',
            Auth::id() ?: $borrowing->user_id,
            Borrowing::class,
            $borrowing->id,
            [
                'book_title' => $borrowing->bookCopy->book->title ?? 'Library Book',
                'copy_code' => $borrowing->bookCopy->copy_code ?? 'N/A',
                'borrower_id' => $borrowing->user_id,
                'fine_amount' => $fineAmount
            ]
        );

        $msg = "Book returned successfully.";
        if ($fineAmount > 0) {
            $msg .= " Overdue fine: Rs.{$fineAmount}";
        }
        return back()->with('success', $msg);
    }

    public function renewBook(Request $request)
    {
        $user = Auth::user();
        // If not a librarian or admin, route as a renewal request
        if (!$user || !$user->hasRole(['librarian', 'admin'])) {
            return $this->requestRenewal($request);
        }

        $request->validate([
            'borrowing_id' => 'required|exists:borrowings,id',
        ]);

        $borrowing = Borrowing::with(['bookCopy.book', 'user'])->findOrFail($request->borrowing_id);

        if ($borrowing->status !== 'issued') {
            return back()->with('error', 'Only active borrowings can be renewed.');
        }

        $maxRenewals = (int) Setting::get('max_renewal_count', 1);
        $currentRenewals = (int) ($borrowing->renewal_count ?? 0);

        if ($currentRenewals >= $maxRenewals) {
            return back()->with('error', "Maximum renewal limit reached. This book has already been renewed {$currentRenewals} of {$maxRenewals} time(s) and cannot be renewed further.");
        }

        $patron = $borrowing->user;
        $loanDuration = (int) Setting::get('renewal_days', 14);
        if ($loanDuration <= 0) {
            $loanDuration = $patron && $patron->hasRole('faculty')
                ? (int) Setting::get('loan_duration_faculty', 30)
                : (int) Setting::get('loan_duration_student', 14);
        }

        $newDueDate = Carbon::parse($borrowing->due_date)->addDays($loanDuration)->toDateString();
        $newRenewalCount = $currentRenewals + 1;

        $borrowing->update([
            'due_date'             => $newDueDate,
            'renewal_count'        => $newRenewalCount,
            'renewal_status'       => 'approved',
            'renewal_reviewed_at'  => now(),
            'renewal_reviewed_by'  => Auth::id(),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'renew_book',
            'details' => "Renewed borrowing #{$borrowing->id} (Renewal {$newRenewalCount}/{$maxRenewals}). New due: {$newDueDate}",
            'ip_address' => $request->ip()
        ]);

        $bookTitle = $borrowing->bookCopy?->book?->title ?? 'Library Book';
        $renewDueClean = Carbon::parse($newDueDate)->format('M d, Y');

        // Notify patron
        \Illuminate\Support\Facades\DB::table('notifications')->insert([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'App\Notifications\BookRenewalApprovedNotification',
            'notifiable_type' => 'App\Models\User',
            'notifiable_id' => $borrowing->user_id,
            'data' => json_encode([
                'title' => 'Book Renewed! 📖',
                'message' => "Your borrowed book '{$bookTitle}' has been renewed. The new due date is {$renewDueClean}.",
                'borrowing_id' => $borrowing->id,
                'book_title' => $bookTitle,
                'due_date' => $newDueDate,
                'created_at' => now()->toDateTimeString(),
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', "Book renewed successfully (Renewal {$newRenewalCount}/{$maxRenewals}). New due date: {$renewDueClean}");
    }

    public function requestRenewal(Request $request)
    {
        $request->validate([
            'borrowing_id' => 'required|exists:borrowings,id',
            'notes'        => 'nullable|string|max:500',
        ]);

        $borrowing = Borrowing::with(['bookCopy.book', 'user'])->findOrFail($request->borrowing_id);

        // Security check: non-librarian/non-admin can only request for their own borrowings
        if (!Auth::user()->hasRole(['librarian', 'admin']) && $borrowing->user_id !== Auth::id()) {
            return back()->with('error', 'You are not authorized to request renewal for this book.');
        }

        if ($borrowing->status !== 'issued') {
            return back()->with('error', 'Only active issued books can be requested for renewal.');
        }

        $maxRenewals = (int) Setting::get('max_renewal_count', 1);
        $currentRenewals = (int) ($borrowing->renewal_count ?? 0);

        if ($currentRenewals >= $maxRenewals) {
            return back()->with('error', "Maximum renewal limit reached. This book has already been renewed {$currentRenewals}/{$maxRenewals} time(s) and cannot be renewed again.");
        }

        if ($borrowing->renewal_status === 'pending') {
            return back()->with('info', 'A renewal request for this book is already pending librarian approval.');
        }

        $borrowing->update([
            'renewal_status'       => 'pending',
            'renewal_requested_at' => now(),
            'renewal_note'         => $request->notes ?? null,
        ]);

        $bookTitle = $borrowing->bookCopy?->book?->title ?? 'Library Book';
        $patronName = Auth::user()->name;

        // Notify librarians and admins
        $librarians = \App\Models\User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['librarian', 'admin']);
        })->get();

        foreach ($librarians as $librarian) {
            \Illuminate\Support\Facades\DB::table('notifications')->insert([
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'type' => 'App\Notifications\BookRenewalRequestNotification',
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => $librarian->id,
                'data' => json_encode([
                    'title' => 'Renewal Request 🔄',
                    'message' => "{$patronName} requested renewal for '{$bookTitle}' (Barcode: {$borrowing->bookCopy?->copy_code}).",
                    'borrowing_id' => $borrowing->id,
                    'book_title' => $bookTitle,
                    'user_name' => $patronName,
                    'user_id' => Auth::id(),
                    'created_at' => now()->toDateTimeString(),
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'renewal_requested',
            'details' => "{$patronName} submitted renewal request for borrowing #{$borrowing->id} ('{$bookTitle}').",
            'ip_address' => $request->ip()
        ]);

        return back()->with('success', "Renewal request for '{$bookTitle}' has been submitted to the librarian for approval.");
    }

    public function approveRenewal(Request $request)
    {
        if (!Auth::user()->hasRole(['librarian', 'admin'])) {
            return back()->with('error', 'Only librarians or administrators can approve renewal requests.');
        }

        $request->validate([
            'borrowing_id' => 'required|exists:borrowings,id',
            'renewal_days' => 'nullable|integer|min:1|max:60',
        ]);

        $borrowing = Borrowing::with(['bookCopy.book', 'user'])->findOrFail($request->borrowing_id);

        if ($borrowing->status !== 'issued') {
            return back()->with('error', 'Only active issued books can be renewed.');
        }

        $maxRenewals = (int) Setting::get('max_renewal_count', 1);
        $currentRenewals = (int) ($borrowing->renewal_count ?? 0);

        if ($currentRenewals >= $maxRenewals) {
            return back()->with('error', "Maximum renewal limit reached ({$currentRenewals}/{$maxRenewals}).");
        }

        $extensionDays = (int) ($request->renewal_days ?? Setting::get('renewal_days', 14));
        if ($extensionDays <= 0) {
            $user = $borrowing->user;
            $extensionDays = $user && $user->hasRole('faculty')
                ? (int) Setting::get('loan_duration_faculty', 30)
                : (int) Setting::get('loan_duration_student', 14);
        }

        $newDueDate = Carbon::parse($borrowing->due_date)->addDays($extensionDays)->toDateString();
        $newRenewalCount = $currentRenewals + 1;

        $borrowing->update([
            'due_date'             => $newDueDate,
            'renewal_count'        => $newRenewalCount,
            'renewal_status'       => 'approved',
            'renewal_reviewed_at'  => now(),
            'renewal_reviewed_by'  => Auth::id(),
        ]);

        $bookTitle = $borrowing->bookCopy?->book?->title ?? 'Library Book';
        $formattedDue = Carbon::parse($newDueDate)->format('M d, Y');

        // Notify patron
        \Illuminate\Support\Facades\DB::table('notifications')->insert([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'App\Notifications\BookRenewalApprovedNotification',
            'notifiable_type' => 'App\Models\User',
            'notifiable_id' => $borrowing->user_id,
            'data' => json_encode([
                'title' => 'Renewal Request Approved! 🎉',
                'message' => "Your renewal request for '{$bookTitle}' has been approved by the librarian! New due date is {$formattedDue}.",
                'borrowing_id' => $borrowing->id,
                'book_title' => $bookTitle,
                'due_date' => $newDueDate,
                'created_at' => now()->toDateTimeString(),
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'renewal_approved',
            'details' => "Librarian approved renewal for borrowing #{$borrowing->id} ('{$bookTitle}') for {$borrowing->user->name}. New due date: {$formattedDue}",
            'ip_address' => $request->ip()
        ]);

        \App\Models\SystemLog::log(
            'renewal_approved',
            Auth::id(),
            Borrowing::class,
            $borrowing->id,
            [
                'book_title' => $bookTitle,
                'patron_name' => $borrowing->user->name,
                'new_due_date' => $newDueDate,
                'renewal_count' => $newRenewalCount,
            ]
        );

        return back()->with('success', "Renewal approved for '{$bookTitle}'. Due date extended to {$formattedDue} (Renewal {$newRenewalCount}/{$maxRenewals}).");
    }

    public function rejectRenewal(Request $request)
    {
        if (!Auth::user()->hasRole(['librarian', 'admin'])) {
            return back()->with('error', 'Only librarians or administrators can reject renewal requests.');
        }

        $request->validate([
            'borrowing_id' => 'required|exists:borrowings,id',
            'reason'       => 'nullable|string|max:500',
        ]);

        $borrowing = Borrowing::with(['bookCopy.book', 'user'])->findOrFail($request->borrowing_id);

        $reason = $request->reason ? trim($request->reason) : 'Declined by librarian';

        $borrowing->update([
            'renewal_status'       => 'rejected',
            'renewal_reviewed_at'  => now(),
            'renewal_reviewed_by'  => Auth::id(),
            'renewal_note'         => $reason,
        ]);

        $bookTitle = $borrowing->bookCopy?->book?->title ?? 'Library Book';
        $dueFormatted = Carbon::parse($borrowing->due_date)->format('M d, Y');

        // Notify patron
        \Illuminate\Support\Facades\DB::table('notifications')->insert([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'App\Notifications\BookRenewalRejectedNotification',
            'notifiable_type' => 'App\Models\User',
            'notifiable_id' => $borrowing->user_id,
            'data' => json_encode([
                'title' => 'Renewal Request Declined ⚠️',
                'message' => "Your renewal request for '{$bookTitle}' was declined: {$reason}. Please return the book by {$dueFormatted} to avoid overdue fines.",
                'borrowing_id' => $borrowing->id,
                'book_title' => $bookTitle,
                'due_date' => $borrowing->due_date,
                'reason' => $reason,
                'created_at' => now()->toDateTimeString(),
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'renewal_rejected',
            'details' => "Librarian declined renewal for borrowing #{$borrowing->id} ('{$bookTitle}'). Reason: {$reason}",
            'ip_address' => $request->ip()
        ]);

        return back()->with('info', "Renewal request for '{$bookTitle}' has been declined.");
    }

    public function reserveBook(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        $book = Book::findOrFail($request->book_id);

        // Check academic program restriction for students and faculty
        $currentUser = Auth::user();
        if ($currentUser && ($currentUser->hasRole('student') || $currentUser->hasRole('faculty'))) {
            if (!\App\Support\AcademicProgramManager::isBookRelatedToStudentProgram($book, $currentUser)) {
                $prog = \App\Support\AcademicProgramManager::getStudentProgram($currentUser);
                $action = $currentUser->hasRole('faculty') ? 'assigned to' : 'enrolled in';
                $scope = $currentUser->hasRole('faculty') ? 'assigned' : 'enrolled';
                return back()->with('error', "Access Restricted: You are {$action} {$prog}. You can only reserve textbooks and resources within your {$scope} program.");
            }
        }

        // Check if user already has an active copy of this book checked out
        $currentlyIssued = Borrowing::where('user_id', Auth::id())
            ->whereIn('status', ['issued', 'overdue'])
            ->whereHas('bookCopy', function ($q) use ($book) {
                $q->where('book_id', $book->id);
            })
            ->first();

        if ($currentlyIssued) {
            return back()->with('error', "You currently have an active copy of '{$book->title}' checked out. Duplicate reservations are not allowed.");
        }

        // Check if already reserved or on hold by this user
        $existing = Reservation::where('book_id', $book->id)
            ->where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'reserved', 'hold'])
            ->first();

        if ($existing) {
            $msg = $existing->status === 'pending'
                ? 'You already have a pending reservation for this book.'
                : "This book is already on hold for you! Please visit the circulation desk before {$existing->expiry_date->format('M d, Y')} to collect it.";
            return back()->with('error', $msg);
        }

        Reservation::create([
            'book_id' => $book->id,
            'user_id' => Auth::id(),
            'reservation_date' => Carbon::today()->toDateString(),
            'expiry_date' => Carbon::today()->addDays(7)->toDateString(),
            'status' => 'pending'
        ]);

        // Send notification to librarians and admins
        $librarians = \App\Models\User::whereHas('roles', function($q) {
            $q->whereIn('name', ['librarian', 'admin']);
        })->get();

        foreach ($librarians as $librarian) {
            \Illuminate\Support\Facades\DB::table('notifications')->insert([
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'type' => 'App\Notifications\BookReservedNotification',
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => $librarian->id,
                'data' => json_encode([
                    'title' => 'New Book Reservation',
                    'message' => Auth::user()->name . " has requested to reserve '" . $book->title . "'.",
                    'book_title' => $book->title,
                    'user_name' => Auth::user()->name,
                    'user_id' => Auth::id(),
                    'book_id' => $book->id,
                    'created_at' => now()->toDateTimeString(),
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Log Activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Book Reserved',
            'details' => Auth::user()->name . " reserved book '" . $book->title . "'",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Reservation placed for '{$book->title}'. The librarian has been notified.");
    }

    public function holdReservation(Request $request)
    {
        $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'book_copy_id' => 'nullable|exists:book_copies,id',
            'hold_days' => 'nullable|integer|min:1|max:30',
        ]);

        $reservation = Reservation::with(['book', 'user'])->findOrFail($request->reservation_id);

        if ($reservation->status !== 'pending') {
            return back()->with('error', "Reservation cannot be put on hold because its status is '{$reservation->status}'.");
        }

        // Find available copy
        $copy = null;
        if ($request->filled('book_copy_id')) {
            $copy = BookCopy::where('id', $request->book_copy_id)
                ->where('book_id', $reservation->book_id)
                ->where('status', 'available')
                ->first();
            if (!$copy) {
                return back()->with('error', 'The selected book copy is not available.');
            }
        } else {
            $copy = BookCopy::where('book_id', $reservation->book_id)
                ->where('status', 'available')
                ->first();
        }

        if (!$copy) {
            return back()->with('error', "No copies of '{$reservation->book->title}' are currently available to hold.");
        }

        $holdDays = (int) ($request->hold_days ?? Setting::get('reservation_hold_days', 3));
        $expiryDate = Carbon::today()->addDays($holdDays)->toDateString();

        // Mark copy as reserved
        $copy->update(['status' => 'reserved']);

        // Update reservation
        $updateData = [
            'status' => 'reserved',
            'expiry_date' => $expiryDate,
        ];
        if (\Illuminate\Support\Facades\Schema::hasColumn('reservations', 'notified_at')) {
            $updateData['notified_at'] = now();
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('reservations', 'book_copy_id')) {
            $updateData['book_copy_id'] = $copy->id;
        }
        $reservation->update($updateData);

        // Notify the Student
        \Illuminate\Support\Facades\DB::table('notifications')->insert([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'App\Notifications\BookReservationHoldNotification',
            'notifiable_type' => 'App\Models\User',
            'notifiable_id' => $reservation->user_id,
            'data' => json_encode([
                'title' => 'Book Ready for Pickup! 📖',
                'message' => "Good news! Your reserved book '{$reservation->book->title}' is now on hold for you (Copy: {$copy->copy_code}). Please collect it from the library circulation desk by " . Carbon::parse($expiryDate)->format('M d, Y') . ".",
                'book_title' => $reservation->book->title,
                'copy_code' => $copy->copy_code,
                'reservation_id' => $reservation->id,
                'expiry_date' => $expiryDate,
                'created_at' => now()->toDateTimeString(),
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Log Activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Reservation Put on Hold',
            'details' => "Librarian put '{$reservation->book->title}' on hold for {$reservation->user->name} (Copy: {$copy->copy_code}) until {$expiryDate}",
            'ip_address' => $request->ip(),
        ]);

        \App\Models\SystemLog::log(
            'reservation_hold',
            Auth::id() ?: $reservation->user_id,
            Reservation::class,
            $reservation->id,
            [
                'book_title' => $reservation->book->title,
                'copy_code' => $copy->copy_code,
                'patron_name' => $reservation->user->name,
                'hold_until' => $expiryDate,
            ]
        );

        return back()->with('success', "Reservation for '{$reservation->book->title}' is now ON HOLD for {$reservation->user->name}. Copy {$copy->copy_code} reserved until " . Carbon::parse($expiryDate)->format('M d, Y') . ". Student has been notified.");
    }

    public function fulfillReservation(Request $request)
    {
        $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'book_copy_id' => 'nullable|exists:book_copies,id',
        ]);

        $reservation = Reservation::with(['book', 'user', 'bookCopy'])->findOrFail($request->reservation_id);

        if (!in_array($reservation->status, ['pending', 'reserved', 'hold'])) {
            return back()->with('error', "Cannot issue this reservation because its status is '{$reservation->status}'.");
        }

        $user = $reservation->user;

        // Check user borrowing limits
        $activeBorrowings = Borrowing::where('user_id', $user->id)
            ->whereIn('status', ['issued', 'overdue'])
            ->count();

        $maxBorrow = $user->hasRole('faculty')
            ? (int) Setting::get('max_borrow_faculty', 7)
            : (int) Setting::get('max_borrow_student', 3);

        if ($activeBorrowings >= $maxBorrow) {
            return back()->with('error', "User {$user->name} has reached the maximum borrowing limit ({$maxBorrow} books).");
        }

        // Prevent duplicate book assignment when fulfilling a reservation
        $alreadyIssued = Borrowing::where('user_id', $user->id)
            ->whereIn('status', ['issued', 'overdue'])
            ->whereHas('bookCopy', function ($q) use ($reservation) {
                $q->where('book_id', $reservation->book_id);
            })
            ->first();

        if ($alreadyIssued) {
            return back()->with('error', "Cannot issue duplicate book: {$user->name} already has an active copy of '{$reservation->book->title}' checked out.");
        }

        // Determine copy to issue
        $copy = null;
        if ($request->filled('book_copy_id')) {
            $copy = BookCopy::where('id', $request->book_copy_id)
                ->where('book_id', $reservation->book_id)
                ->first();
        } elseif ($reservation->book_copy_id && $reservation->bookCopy) {
            $copy = $reservation->bookCopy;
        } else {
            // Find a copy that is either reserved or available for this book
            $copy = BookCopy::where('book_id', $reservation->book_id)
                ->whereIn('status', ['reserved', 'available'])
                ->first();
        }

        if (!$copy) {
            return back()->with('error', "No copy found to issue for '{$reservation->book->title}'.");
        }

        $loanDuration = $user->hasRole('faculty')
            ? (int) Setting::get('loan_duration_faculty', 30)
            : (int) Setting::get('loan_duration_student', 14);

        $issueDate = Carbon::today()->toDateString();
        $dueDate = Carbon::today()->addDays($loanDuration)->toDateString();

        // Create active loan
        $borrowing = Borrowing::create([
            'book_copy_id' => $copy->id,
            'user_id' => $user->id,
            'issued_by' => Auth::id(),
            'issue_date' => $issueDate,
            'due_date' => $dueDate,
            'status' => 'issued'
        ]);

        // Update copy status
        $copy->update(['status' => 'issued']);
        $reservation->book->decrement('available_copies');

        // Mark reservation as fulfilled
        $updateData = [
            'status' => 'fulfilled',
        ];
        if (\Illuminate\Support\Facades\Schema::hasColumn('reservations', 'book_copy_id')) {
            $updateData['book_copy_id'] = $copy->id;
        }
        $reservation->update($updateData);

        // Notify student that book has been issued
        \Illuminate\Support\Facades\DB::table('notifications')->insert([
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'type' => 'App\Notifications\BookIssuedNotification',
            'notifiable_type' => 'App\Models\User',
            'notifiable_id' => $user->id,
            'data' => json_encode([
                'title' => 'Book Issued Successfully! 📚',
                'message' => "'{$reservation->book->title}' (Copy: {$copy->copy_code}) has been issued to you. Please return it by " . Carbon::parse($dueDate)->format('M d, Y') . ".",
                'book_title' => $reservation->book->title,
                'copy_code' => $copy->copy_code,
                'borrowing_id' => $borrowing->id,
                'due_date' => $dueDate,
                'created_at' => now()->toDateTimeString(),
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Log Activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Reservation Fulfilled & Book Issued',
            'details' => "Fulfilled reservation #{$reservation->id}: Issued '{$reservation->book->title}' (Copy: {$copy->copy_code}) to {$user->name}. Due: {$dueDate}",
            'ip_address' => $request->ip(),
        ]);

        \App\Models\SystemLog::log(
            'reservation_fulfilled',
            Auth::id() ?: $user->id,
            Borrowing::class,
            $borrowing->id,
            [
                'reservation_id' => $reservation->id,
                'book_title' => $reservation->book->title,
                'copy_code' => $copy->copy_code,
                'patron_name' => $user->name,
                'due_date' => $dueDate,
            ]
        );

        return back()->with('success', "Reservation completed! '{$reservation->book->title}' (Copy: {$copy->copy_code}) issued to {$user->name}. Due: {$dueDate}");
    }

    public function cancelReservation(Request $request)
    {
        $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
        ]);

        $reservation = Reservation::with(['bookCopy', 'book'])->findOrFail($request->reservation_id);

        if ($reservation->status === 'fulfilled') {
            return back()->with('error', 'Fulfilled reservations cannot be cancelled.');
        }

        // Release copy if it was held
        if ($reservation->book_copy_id && $reservation->bookCopy && $reservation->bookCopy->status === 'reserved') {
            $reservation->bookCopy->update(['status' => 'available']);
        } elseif ($reservation->status === 'reserved') {
            // Find any copy of this book marked reserved and release it
            $heldCopy = BookCopy::where('book_id', $reservation->book_id)->where('status', 'reserved')->first();
            if ($heldCopy) {
                $heldCopy->update(['status' => 'available']);
            }
        }

        $reservation->update(['status' => 'cancelled']);

        // Log Activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Reservation Cancelled',
            'details' => Auth::user()->name . " cancelled reservation #{$reservation->id} for '{$reservation->book->title}'",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Reservation cancelled.');
    }

    public function destroyReservation(Request $request, $id = null)
    {
        $reservationId = $id ?? $request->reservation_id ?? $request->id;
        if (!$reservationId) {
            return back()->with('error', 'Invalid reservation ID.');
        }

        $reservation = Reservation::with(['bookCopy', 'book', 'user'])->findOrFail($reservationId);

        // If a copy was held for this reservation, release it back to available
        if ($reservation->book_copy_id && $reservation->bookCopy && $reservation->bookCopy->status === 'reserved') {
            $reservation->bookCopy->update(['status' => 'available']);
        } elseif (in_array($reservation->status, ['reserved', 'hold'])) {
            $heldCopy = BookCopy::where('book_id', $reservation->book_id)->where('status', 'reserved')->first();
            if ($heldCopy) {
                $heldCopy->update(['status' => 'available']);
            }
        }

        $bookTitle = $reservation->book?->title ?? 'Book';
        $patronName = $reservation->user?->name ?? 'Patron';

        // Log Activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Reservation Deleted',
            'details' => (Auth::user()?->name ?? 'Librarian') . " deleted reservation #{$reservation->id} ('{$bookTitle}' for {$patronName})",
            'ip_address' => $request->ip(),
        ]);

        $reservation->delete();

        return redirect()->route('circulation.index', ['tab' => 'reservations'])->with('success', "Reservation #{$reservationId} for '{$bookTitle}' has been permanently deleted.");
    }

    public function predictLateReturn(Request $request)
    {
        $request->validate([
            'borrowing_id' => 'required|exists:borrowings,id',
        ]);

        $borrowing = Borrowing::with('bookCopy.book', 'user')->findOrFail($request->borrowing_id);

        // Prepare data for prediction
        $history = Borrowing::with('bookCopy.book')
            ->get()
            ->map(function ($b) {
                return [
                    'user_id' => $b->user_id,
                    'book_id' => $b->bookCopy->book_id ?? 0,
                    'status' => $b->status,
                    'fine_amount' => $b->returnTransaction->fine_amount ?? 0,
                ];
            })->toArray();

        $studentProfile = [
            'user_id' => $borrowing->user_id,
            'department' => $borrowing->user->student->department ?? $borrowing->user->faculty->department ?? 'Unknown',
            'semester' => $borrowing->user->student->semester ?? 'N/A',
        ];

        $allStudents = \App\Models\Student::all()->map(function ($s) {
            return [
                'user_id' => $s->user_id,
                'department' => $s->department,
                'semester' => $s->semester,
            ];
        })->toArray();

        $prediction = $this->aiService->predictLateReturn(
            $history,
            $studentProfile,
            ['borrowing_id' => $borrowing->id, 'book_title' => $borrowing->bookCopy->book->title ?? ''],
            $allStudents
        );

        return response()->json(['success' => true, 'prediction' => $prediction]);
    }
}
