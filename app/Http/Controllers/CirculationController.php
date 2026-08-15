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

        $reservations = Reservation::with(['book.author', 'user'])
            ->orderBy('id', 'desc')
            ->paginate(10, ['*'], 'reservations_page');

        return view('circulation.index', compact('borrowings', 'reservations'));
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

        return back()->with('success', "Book '{$book->title}' issued successfully. Due: {$borrowing->due_date}");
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
            $fineRate = (float) Setting::get('fine_rate', 10.00);
            $fineAmount = $overdueDays * $fineRate;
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
        $request->validate([
            'borrowing_id' => 'required|exists:borrowings,id',
        ]);

        $borrowing = Borrowing::findOrFail($request->borrowing_id);

        if ($borrowing->status !== 'issued') {
            return back()->with('error', 'Only active borrowings can be renewed.');
        }

        $user = \App\Models\User::find($borrowing->user_id);
        $loanDuration = $user && $user->hasRole('faculty')
            ? (int) Setting::get('loan_duration_faculty', 30)
            : (int) Setting::get('loan_duration_student', 14);

        $borrowing->update([
            'due_date' => Carbon::parse($borrowing->due_date)->addDays($loanDuration)->toDateString(),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'renew_book',
            'details' => "Renewed borrowing #{$borrowing->id}. New due: {$borrowing->due_date}",
            'ip_address' => $request->ip()
        ]);

        return back()->with('success', "Book renewed. New due date: {$borrowing->due_date}");
    }

    public function reserveBook(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        $book = Book::findOrFail($request->book_id);

        // Check if already reserved by this user
        $existing = Reservation::where('book_id', $book->id)
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->first();

        if ($existing) {
            return back()->with('error', 'You already have a pending reservation for this book.');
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

    public function cancelReservation(Request $request)
    {
        $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
        ]);

        $reservation = Reservation::findOrFail($request->reservation_id);
        $reservation->update(['status' => 'cancelled']);

        return back()->with('success', 'Reservation cancelled.');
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
