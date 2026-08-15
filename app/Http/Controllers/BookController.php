<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Category;
use App\Models\Subject;
use App\Models\Location;
use App\Models\ActivityLog;
use App\Services\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookController extends Controller
{
    protected AIService $aiService;

    public function __construct(AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function index(Request $request)
    {
        $query = $request->input('search');
        $searchType = $request->input('type', 'keyword'); // keyword or semantic

        if ($query) {
            $cleanIsbn = preg_replace('/[^0-9X]/i', '', $query);

            if ($searchType === 'semantic') {
                // Prepare books for vector search
                $booksData = Book::with(['author', 'subject', 'category', 'copies'])->get()->map(function($b) {
                    return [
                        'id' => $b->id,
                        'title' => $b->title,
                        'subtitle' => $b->subtitle,
                        'author' => $b->author->name ?? '',
                        'subject' => $b->subject->name ?? '',
                        'description' => $b->description,
                        'keywords' => $b->keywords,
                        'isbn' => $b->isbn,
                        'book_code' => $b->book_code,
                        'copies' => $b->copies->pluck('copy_code')->join(', ')
                    ];
                })->toArray();

                $searchResults = $this->aiService->semanticSearchBooks($query, $booksData);
                $bookIds = collect($searchResults)->pluck('id')->toArray();
                
                // Fetch books maintaining the search rank order
                if (!empty($bookIds)) {
                    $books = Book::with(['author', 'subject', 'category', 'location', 'copies'])
                        ->whereIn('id', $bookIds)
                        ->get()
                        ->sortBy(function($b) use ($bookIds) {
                            return array_search($b->id, $bookIds);
                        });
                        
                    // Attach scores
                    foreach ($books as $b) {
                        $match = collect($searchResults)->firstWhere('id', $b->id);
                        $b->search_score = $match ? $match['score'] : null;
                        $b->search_mode = $match ? $match['search_mode'] : 'semantic';
                    }
                } else {
                    $books = collect();
                }
            } else {
                // Standard search with explicit Location (Shelf/Rack/Section) intent detection
                $isLocationQuery = (bool) preg_match('/(?i)\b(shelf|rack|section)\b/', $query);
                $cleanShelf = trim(preg_replace('/(?i)\b(shelf|rack|section)\b/', '', $query));
                $normalizedQuery = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $query));
                $normalizedClean = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $cleanShelf));

                $matchingLocationIds = [];
                if ($isLocationQuery || !empty($cleanShelf)) {
                    $matchingLocationIds = \App\Models\Location::where(function($lQ) use ($query, $cleanShelf, $normalizedQuery, $normalizedClean) {
                        // Exact match or normalized string match (e.g. "shelfc" == "shelfc")
                        $lQ->whereRaw("LOWER(REPLACE(shelf, ' ', '')) = ?", [$normalizedQuery])
                           ->orWhereRaw("LOWER(REPLACE(CONCAT('shelf', shelf), ' ', '')) = ?", [$normalizedQuery])
                           ->orWhereRaw("LOWER(REPLACE(rack, ' ', '')) = ?", [$normalizedQuery])
                           ->orWhereRaw("LOWER(REPLACE(CONCAT('rack', rack), ' ', '')) = ?", [$normalizedQuery])
                           ->orWhereRaw("LOWER(REPLACE(section, ' ', '')) = ?", [$normalizedQuery]);

                        if (!empty($cleanShelf)) {
                            $lQ->orWhereRaw("LOWER(TRIM(shelf)) = ?", [strtolower($cleanShelf)])
                               ->orWhereRaw("LOWER(TRIM(rack)) = ?", [strtolower($cleanShelf)])
                               ->orWhereRaw("LOWER(TRIM(section)) = ?", [strtolower($cleanShelf)]);
                        }
                    })->pluck('id')->toArray();
                }

                if ($isLocationQuery && !empty($matchingLocationIds)) {
                    // Strict location match when user explicitly types "Shelf C", "Rack 1", etc.
                    $books = Book::with(['author', 'publisher', 'subject', 'category', 'location', 'copies'])
                        ->whereIn('location_id', $matchingLocationIds)
                        ->latest()
                        ->get();
                } else {
                    // Broad keyword search across title, ISBN, copy barcode (copy_code), book_code, author, publisher, subject, category & location
                    $books = Book::with(['author', 'publisher', 'subject', 'category', 'location', 'copies'])
                        ->where(function($bQ) use ($query, $cleanIsbn, $matchingLocationIds) {
                            $bQ->where('title', 'like', "%{$query}%")
                               ->orWhere('subtitle', 'like', "%{$query}%")
                               ->orWhere('isbn', 'like', "%{$query}%")
                               ->orWhere('book_code', 'like', "%{$query}%")
                               ->orWhere('keywords', 'like', "%{$query}%")
                               ->orWhereHas('copies', function($q) use ($query) {
                                   $q->where('copy_code', 'like', "%{$query}%");
                               })
                               ->orWhereHas('author', function($q) use ($query) {
                                   $q->where('name', 'like', "%{$query}%");
                               })
                               ->orWhereHas('publisher', function($q) use ($query) {
                                   $q->where('name', 'like', "%{$query}%");
                               })
                               ->orWhereHas('subject', function($q) use ($query) {
                                   $q->where('name', 'like', "%{$query}%");
                               })
                               ->orWhereHas('category', function($q) use ($query) {
                                   $q->where('name', 'like', "%{$query}%");
                               });

                            if (!empty($cleanIsbn)) {
                                $bQ->orWhereRaw("REPLACE(REPLACE(isbn, '-', ''), ' ', '') LIKE ?", ["%{$cleanIsbn}%"]);
                            }

                            if (!empty($matchingLocationIds)) {
                                $bQ->orWhereIn('location_id', $matchingLocationIds);
                            }
                        })
                        ->latest()
                        ->get();
                }
            }

            // Deduplicate books by title to prevent multiple editions/duplicates from showing up
            $books = $books->unique(function ($book) {
                return strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $book->title));
            })->values();

            // Save search log
            if (Auth::check()) {
                \App\Models\SearchHistory::create([
                    'user_id' => Auth::id(),
                    'query' => $query,
                    'search_type' => 'book',
                    'result_count' => $books->count()
                ]);
            }
        } else {
            $books = Book::with(['author', 'subject', 'category', 'location', 'copies'])->latest()->get();
            $books = $books->unique(function ($book) {
                return strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $book->title));
            })->values();
        }

        // Paginate 10 books per page
        $page = \Illuminate\Pagination\Paginator::resolveCurrentPage('page');
        $perPage = 10;
        $currentPageSearchResults = $books->slice(($page - 1) * $perPage, $perPage)->values();
        $books = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentPageSearchResults,
            $books->count(),
            $perPage,
            $page,
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()]
        );

        return view('books.index', compact('books', 'query', 'searchType'));
    }

    public function show(Book $book)
    {
        $book->load(['author', 'publisher', 'subject', 'category', 'location', 'copies']);
        return view('books.show', compact('book'));
    }

    public function create()
    {
        $authors = Author::all();
        $publishers = Publisher::all();
        $categories = Category::all();
        $subjects = Subject::all();
        $locations = Location::all();
        
        return view('books.create', compact('authors', 'publishers', 'categories', 'subjects', 'locations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_code' => 'required|string|unique:books,book_code',
            'isbn' => 'required|string|unique:books,isbn',
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'publisher_id' => 'required|exists:publishers,id',
            'subject_id' => 'required|exists:subjects,id',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'edition' => 'nullable|string',
            'language' => 'required|string',
            'publication_year' => 'nullable|integer',
            'description' => 'nullable|string',
            'keywords' => 'nullable|string',
            'total_copies' => 'required|integer|min:1',
            'cover_image' => 'nullable|image|max:2048'
        ]);

        $data = $request->except('cover_image');
        $data['available_copies'] = $request->total_copies;

        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('covers', 'public');
            $data['cover_image'] = $path;
        }

        $book = Book::create($data);

        // Generate individual copies
        for ($i = 1; $i <= $request->total_copies; $i++) {
            BookCopy::create([
                'book_id' => $book->id,
                'copy_code' => $book->book_code . '-CP' . $i,
                'status' => 'available'
            ]);
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'create_book',
            'details' => "Added book: {$book->title} (ISBN: {$book->isbn})",
            'ip_address' => $request->ip()
        ]);

        return redirect()->route('books.index')->with('success', 'Book added successfully.');
    }

    public function edit(Book $book)
    {
        $authors = Author::all();
        $publishers = Publisher::all();
        $categories = Category::all();
        $subjects = Subject::all();
        $locations = Location::all();

        return view('books.edit', compact('book', 'authors', 'publishers', 'categories', 'subjects', 'locations'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'book_code' => 'required|string|unique:books,book_code,' . $book->id,
            'isbn' => 'required|string|unique:books,isbn,' . $book->id,
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'publisher_id' => 'required|exists:publishers,id',
            'subject_id' => 'required|exists:subjects,id',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'edition' => 'nullable|string',
            'language' => 'required|string',
            'publication_year' => 'nullable|integer',
            'description' => 'nullable|string',
            'keywords' => 'nullable|string',
            'total_copies' => 'required|integer|min:1',
            'cover_image' => 'nullable|image|max:2048'
        ]);

        $data = $request->except('cover_image');
        $data['available_copies'] = $request->total_copies; // simplistic sync for this example

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $book->update($data);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'update_book',
            'details' => "Updated book: {$book->title} (ISBN: {$book->isbn})",
            'ip_address' => $request->ip()
        ]);

        return redirect()->route('books.show', $book->id)->with('success', 'Book updated successfully.');
    }

    public function ocrScan(Request $request)
    {
        $request->validate([
            'cover_file' => 'required|image|max:2048'
        ]);

        $ocrData = $this->aiService->scanBookCover($request->file('cover_file'));

        // Try mapping or creating entities based on OCR results to aid the form auto-population
        $author = Author::where('name', 'like', '%' . $ocrData['author'] . '%')->first();
        $publisher = Publisher::where('name', 'like', '%' . $ocrData['publisher'] . '%')->first();
        $subject = Subject::where('name', 'like', '%' . $ocrData['subject'] . '%')->first();
        $category = Category::where('name', 'like', '%' . $ocrData['category'] . '%')->first();

        $location = null;
        if (!empty($ocrData['location'])) {
            $location = Location::where('shelf', 'like', "%{$ocrData['location']}%")
                ->orWhere('rack', 'like', "%{$ocrData['location']}%")
                ->orWhere('section', 'like', "%{$ocrData['location']}%")
                ->first();
        }

        $ocrData['author_id'] = $author ? $author->id : null;
        $ocrData['publisher_id'] = $publisher ? $publisher->id : null;
        $ocrData['subject_id'] = $subject ? $subject->id : null;
        $ocrData['category_id'] = $category ? $category->id : null;
        $ocrData['location_id'] = $location ? $location->id : null;

        return response()->json([
            'success' => true,
            'data' => $ocrData
        ]);
    }

    public function bulkImport(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt'
        ]);

        $file = $request->file('csv_file');
        $csvData = file_get_contents($file->getRealPath());
        $rows = array_map('str_getcsv', explode("\n", $csvData));
        $header = array_shift($rows);

        $imported = 0;
        foreach ($rows as $row) {
            if (count($row) < 5 || empty($row[0])) continue;

            $rowData = array_combine(array_intersect_key($header, $row), array_intersect_key($row, $header));
            
            // Resolve Author, Publisher, Category, Subject, Location dynamically or use defaults
            $author = Author::firstOrCreate(['name' => $rowData['Author'] ?? 'Unknown Author']);
            $publisher = Publisher::firstOrCreate(['name' => $rowData['Publisher'] ?? 'Unknown Publisher']);
            $category = Category::firstOrCreate(['name' => $rowData['Category'] ?? 'General']);
            $subject = Subject::firstOrCreate(['name' => $rowData['Subject'] ?? 'General Studies']);
            $location = Location::firstOrCreate(['shelf' => 'Shelf A', 'rack' => 'Rack 1']);

            $isbn = $rowData['ISBN'] ?? 'ISBN-' . Str::random(10);
            
            if (Book::where('isbn', $isbn)->exists()) continue;

            $totalCopies = intval($rowData['Total Copies'] ?? 1);

            $book = Book::create([
                'book_code' => $rowData['Book Code'] ?? 'BK-' . Str::random(6),
                'isbn' => $isbn,
                'title' => $rowData['Title'],
                'subtitle' => $rowData['Subtitle'] ?? null,
                'author_id' => $author->id,
                'publisher_id' => $publisher->id,
                'subject_id' => $subject->id,
                'category_id' => $category->id,
                'location_id' => $location->id,
                'edition' => $rowData['Edition'] ?? null,
                'language' => $rowData['Language'] ?? 'English',
                'publication_year' => intval($rowData['Year'] ?? date('Y')),
                'description' => $rowData['Description'] ?? null,
                'keywords' => $rowData['Keywords'] ?? null,
                'total_copies' => $totalCopies,
                'available_copies' => $totalCopies,
                'status' => 'available'
            ]);

            for ($i = 1; $i <= $totalCopies; $i++) {
                BookCopy::create([
                    'book_id' => $book->id,
                    'copy_code' => $book->book_code . '-CP' . $i,
                    'status' => 'available'
                ]);
            }

            $imported++;
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'bulk_import',
            'details' => "Bulk imported {$imported} books from CSV.",
            'ip_address' => $request->ip()
        ]);

        return redirect()->route('books.index')->with('success', "Successfully imported {$imported} books.");
    }

    public function updateCopyStatus(Request $request, BookCopy $copy)
    {
        $request->validate([
            'status' => 'required|in:available,lost,damaged,maintenance'
        ]);

        $copy->update(['status' => $request->status]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'update_copy_status',
            'details' => "Updated book copy ({$copy->copy_code}) status to {$request->status}",
            'ip_address' => $request->ip()
        ]);

        return back()->with('success', 'Book copy status updated successfully.');
    }

    /**
     * API lookup for quick barcode scanners
     */
    public function barcodeLookup(Request $request)
    {
        $code = trim($request->input('code', ''));
        if (empty($code)) {
            return response()->json(['success' => false, 'message' => 'Barcode is required'], 400);
        }

        $cleanIsbn = preg_replace('/[^0-9X]/i', '', $code);

        // 1. Try matching BookCopy copy_code (individual barcode)
        $copy = BookCopy::with(['book.author', 'book.publisher', 'book.location', 'book.category'])
            ->where('copy_code', $code)
            ->orWhere('copy_code', 'like', "%{$code}%")
            ->first();

        if ($copy && $copy->book) {
            return response()->json([
                'success' => true,
                'match_type' => 'copy_barcode',
                'matched_code' => $copy->copy_code,
                'book' => $copy->book,
                'copy' => $copy,
                'url' => route('books.show', $copy->book->id)
            ]);
        }

        // 2. Try matching Book isbn or book_code
        $book = Book::with(['author', 'publisher', 'location', 'category', 'copies'])
            ->where('book_code', $code)
            ->orWhere('isbn', $code)
            ->when(!empty($cleanIsbn), function($q) use ($cleanIsbn) {
                $q->orWhereRaw("REPLACE(REPLACE(isbn, '-', ''), ' ', '') = ?", [$cleanIsbn]);
            })
            ->first();

        if ($book) {
            $availableCopy = $book->copies->firstWhere('status', 'available') ?? $book->copies->first();
            return response()->json([
                'success' => true,
                'match_type' => 'book_barcode',
                'matched_code' => $book->isbn ?: $book->book_code,
                'book' => $book,
                'copy' => $availableCopy,
                'url' => route('books.show', $book->id)
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => "No book found matching barcode: {$code}"
        ], 404);
    }
}
