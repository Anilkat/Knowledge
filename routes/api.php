<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Book;
use App\Models\ResearchPaper;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\Student;
use App\Models\Faculty;
use App\Models\User;
use App\Services\AIService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    Auth::login($user);

    return response()->json([
        'success' => true,
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->roles->pluck('name'),
        ]
    ]);
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    return response()->json(['success' => true, 'message' => 'Logged out']);
});

Route::middleware('auth:web')->group(function () {
    Route::get('/user', function (Request $request) {
        $user = $request->user();
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->roles->pluck('name'),
            'student' => $user->student,
            'faculty' => $user->faculty,
            'staff' => $user->staff,
        ]);
    });

    Route::get('/books', function (Request $request) {
        $query = $request->query('search');
        $type = $request->query('type', 'keyword');

        if ($query) {
            if ($type === 'semantic') {
                $aiService = app(AIService::class);
                $booksData = Book::with(['author', 'subject', 'category'])->get()->map(function($b) {
                    return [
                        'id' => $b->id,
                        'title' => $b->title,
                        'subtitle' => $b->subtitle,
                        'author' => $b->author->name,
                        'subject' => $b->subject->name,
                        'description' => $b->description,
                        'keywords' => $b->keywords
                    ];
                })->toArray();

                $searchResults = $aiService->semanticSearchBooks($query, $booksData);
                $bookIds = collect($searchResults)->pluck('id')->toArray();
                if (!empty($bookIds)) {
                    $books = Book::with(['author', 'subject', 'category', 'location'])
                        ->whereIn('id', $bookIds)
                        ->get()
                        ->sortBy(function($b) use ($bookIds) {
                            return array_search($b->id, $bookIds);
                        })->values();
                } else {
                    $books = [];
                }
            } else {
                $books = Book::with(['author', 'subject', 'category', 'location'])
                    ->where('title', 'like', "%{$query}%")
                    ->orWhere('isbn', 'like', "%{$query}%")
                    ->orWhereHas('author', fn($q) => $q->where('name', 'like', "%{$query}%"))
                    ->get();
            }
        } else {
            $books = Book::with(['author', 'subject', 'category', 'location'])->get();
        }

        return response()->json(['success' => true, 'books' => $books]);
    });

    Route::get('/books/{id}', function ($id) {
        $book = Book::with(['author', 'publisher', 'subject', 'category', 'location', 'copies'])->find($id);
        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }
        return response()->json(['success' => true, 'book' => $book]);
    });

    Route::get('/circulation/borrowings', function (Request $request) {
        $user = $request->user();
        if ($user->hasRole(['admin', 'librarian'])) {
            $borrowings = Borrowing::with(['bookCopy.book', 'user'])->get();
        } else {
            $borrowings = Borrowing::with(['bookCopy.book'])->where('user_id', $user->id)->get();
        }
        return response()->json(['success' => true, 'borrowings' => $borrowings]);
    });

    Route::get('/circulation/recommendations', function (Request $request) {
        $user = $request->user();
        $aiService = app(AIService::class);

        $interests = [];
        $dept = 'General';
        if ($user->student) {
            $interests = explode(',', $user->student->department);
            $dept = $user->student->department;
        } elseif ($user->faculty) {
            $interests = explode(',', $user->faculty->department);
            $dept = $user->faculty->department;
        }

        $books = Book::with(['author', 'subject', 'category'])->get()->map(function($b) {
            return [
                'id' => $b->id,
                'title' => $b->title,
                'author' => $b->author->name,
                'subject' => $b->subject->name,
                'category' => $b->category->name,
                'keywords' => $b->keywords,
            ];
        })->toArray();

        $borrowHistory = Borrowing::all()->map(function($b) {
            return [
                'user_id' => $b->user_id,
                'book_id' => $b->bookCopy->book_id,
            ];
        })->toArray();

        $recommendedBooks = $aiService->recommendBooks($user->id, $interests, $books, $borrowHistory);

        $papers = ResearchPaper::all()->map(function($p) {
            return [
                'id' => $p->id,
                'title' => $p->title,
                'abstract' => $p->abstract,
                'keywords' => $p->keywords,
                'authors' => $p->authors,
                'department' => $p->department,
            ];
        })->toArray();

        $downloads = DB::table('paper_downloads')->get()->map(function($d) {
            return [
                'user_id' => $d->user_id,
                'research_paper_id' => $d->research_paper_id,
            ];
        })->toArray();

        $recommendedPapers = $aiService->recommendPapers($user->id, $dept, $papers, $downloads);

        return response()->json([
            'success' => true,
            'recommended_books' => $recommendedBooks,
            'recommended_papers' => $recommendedPapers
        ]);
    });

    Route::get('/research-papers', function (Request $request) {
        $query = $request->query('search');
        $type = $request->query('type', 'keyword');

        if ($query) {
            if ($type === 'semantic') {
                $aiService = app(AIService::class);
                $papersData = ResearchPaper::all()->map(function ($p) {
                    return [
                        'id' => $p->id,
                        'title' => $p->title,
                        'authors' => $p->authors,
                        'abstract' => $p->abstract,
                        'keywords' => $p->keywords,
                        'department' => $p->department,
                    ];
                })->toArray();

                $searchResults = $aiService->semanticSearchPapers($query, $papersData);
                $paperIds = collect($searchResults)->pluck('id')->toArray();
                if (!empty($paperIds)) {
                    $papers = ResearchPaper::whereIn('id', $paperIds)->get()
                        ->sortBy(fn($p) => array_search($p->id, $paperIds))->values();
                } else {
                    $papers = [];
                }
            } else {
                $papers = ResearchPaper::where('title', 'like', "%{$query}%")
                    ->orWhere('authors', 'like', "%{$query}%")
                    ->orWhere('keywords', 'like', "%{$query}%")
                    ->get();
            }
        } else {
            $papers = ResearchPaper::orderBy('publication_year', 'desc')->get();
        }

        return response()->json(['success' => true, 'papers' => $papers]);
    });

    Route::post('/chatbot/query', function (Request $request) {
        $request->validate(['message' => 'required|string']);
        $aiService = app(AIService::class);
        $nlpResponse = $aiService->queryChatbot($request->message, Auth::id());
        return response()->json(['success' => true, 'response' => $nlpResponse]);
    });

    Route::get('/analytics/summary', function (Request $request) {
        $user = $request->user();
        if ($user->hasRole(['admin', 'librarian'])) {
            return response()->json([
                'success' => true,
                'stats' => [
                    'total_books' => Book::count(),
                    'total_students' => Student::count(),
                    'total_faculty' => Faculty::count(),
                    'total_papers' => ResearchPaper::count(),
                    'active_borrowings' => Borrowing::where('status', 'issued')->count(),
                    'overdue_books' => Borrowing::where('status', 'overdue')->count(),
                ]
            ]);
        }

        $readingAnalytics = Borrowing::select('subjects.name', DB::raw('count(borrowings.id) as count'))
            ->join('book_copies', 'borrowings.book_copy_id', '=', 'book_copies.id')
            ->join('books', 'book_copies.book_id', '=', 'books.id')
            ->join('subjects', 'books.subject_id', '=', 'subjects.id')
            ->where('borrowings.user_id', $user->id)
            ->groupBy('subjects.name')
            ->get();

        return response()->json([
            'success' => true,
            'reading_analytics' => $readingAnalytics
        ]);
    });

    // Fetch book recommendations
    Route::get('/recommendations/books', function (Request $request) {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'recommendations' => [], 'is_ready' => false], 401);
        }
        $recService = app(\App\Services\RecommendationService::class);
        $recommendations = $recService->getRecommendedBooks($user);
        
        return response()->json([
            'success' => true,
            'recommendations' => $recommendations,
            'is_ready' => true,
        ]);
    });

    // Fetch paper recommendations
    Route::get('/recommendations/papers', function (Request $request) {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'recommendations' => [], 'is_ready' => false], 401);
        }
        $recService = app(\App\Services\RecommendationService::class);
        $recommendations = $recService->getRecommendedPapers($user);
        
        return response()->json([
            'success' => true,
            'recommendations' => $recommendations,
            'is_ready' => true,
        ]);
    });
});
