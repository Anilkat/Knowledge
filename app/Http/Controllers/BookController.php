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
            if ($searchType === 'semantic') {
                // Prepare books for vector search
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

                $searchResults = $this->aiService->semanticSearchBooks($query, $booksData);
                $bookIds = collect($searchResults)->pluck('id')->toArray();
                
                // Fetch books maintaining the search rank order
                if (!empty($bookIds)) {
                    $books = Book::with(['author', 'subject', 'category', 'location'])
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
                // Standard keyword search
                $books = Book::with(['author', 'subject', 'category', 'location'])
                    ->where('title', 'like', "%{$query}%")
                    ->orWhere('subtitle', 'like', "%{$query}%")
                    ->orWhere('isbn', 'like', "%{$query}%")
                    ->orWhere('keywords', 'like', "%{$query}%")
                    ->orWhereHas('author', function($q) use ($query) {
                        $q->where('name', 'like', "%{$query}%");
                    })
                    ->orWhereHas('subject', function($q) use ($query) {
                        $q->where('name', 'like', "%{$query}%");
                    })
                    ->get();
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
            $books = Book::with(['author', 'subject', 'category', 'location'])->get();
            $books = $books->unique(function ($book) {
                return strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $book->title));
            })->values();
        }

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
}
