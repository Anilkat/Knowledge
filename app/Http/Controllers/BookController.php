<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Category;
use App\Models\Subject;
use App\Models\Location;
use App\Models\Program;
use App\Models\Department;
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
        $selectedFaculty = $request->input('faculty');
        $selectedDepartment = $request->input('department');
        $selectedProgram = $request->input('program');
        $selectedSemester = $request->input('semester');

        $user = Auth::user();
        $isAdminOrLibrarian = $user && $user->hasRole(['admin', 'librarian']);
        $isStaffOrAdmin = $isAdminOrLibrarian;
        $shouldFilterByProgram = false; // Allow showing and filtering all programs from database
        $isStudent = $user && $user->hasRole('student');
        $isFaculty = $user && $user->hasRole('faculty');
        $isRestricted = $isStudent || $isFaculty;
        $studentProgramName = null;
        $studentProgram = null;
        $studentDepartment = null;

        // Ensure all academic structures and catalog books are seeded & mapped
        \App\Support\AcademicProgramManager::ensureAllAcademicStructure();

        if ($user) {
            $studentProgramName = \App\Support\AcademicProgramManager::getStudentProgram($user);
            if ($isRestricted) {
                $studentProgram = \App\Models\Program::with('department')
                    ->where('name', $studentProgramName)
                    ->orWhere('name', 'like', "%{$studentProgramName}%")
                    ->first();
                if ($studentProgram) {
                    $studentDepartment = $studentProgram->department;
                    // Students & Faculty are strictly bound to their enrolled/assigned department and program
                    $selectedDepartment = (string)$studentProgram->department_id;
                    $selectedProgram = (string)$studentProgram->id;
                }
            }
        }

        // Fetch academic filter options: load all departments and programs from database
        $faculties = \App\Models\AcademicFaculty::with('departments.programs')->orderBy('name')->get()->unique('name')->values();

        $engDept = \App\Models\Department::firstOrCreate(
            ['name' => 'Engineering'],
            ['code' => 'ENG', 'description' => 'Department of Engineering']
        );
        $healthDept = \App\Models\Department::firstOrCreate(
            ['name' => 'Health'],
            ['code' => 'HLT', 'description' => 'Department of Health & Medical Sciences']
        );

        $engProgCivil = \App\Models\Program::firstOrCreate(
            ['department_id' => $engDept->id, 'name' => 'Diploma in Civil Engineering'],
            ['code' => 'DCE', 'duration_years' => 3]
        );
        $engProgMech = \App\Models\Program::firstOrCreate(
            ['department_id' => $engDept->id, 'name' => 'Diploma in Mechanical Engineering'],
            ['code' => 'DME', 'duration_years' => 3]
        );
        $engProgElec = \App\Models\Program::firstOrCreate(
            ['department_id' => $engDept->id, 'name' => 'Diploma in Electrical Engineering'],
            ['code' => 'DEE', 'duration_years' => 3]
        );
        $engProgElectronics = \App\Models\Program::firstOrCreate(
            ['department_id' => $engDept->id, 'name' => 'Diploma in Electronics Engineering'],
            ['code' => 'DEX', 'duration_years' => 3]
        );

        $engProgPDEE = \App\Models\Program::where('department_id', $engDept->id)->where('name', 'Pre Diploma in Electrical Engineering')->first()
            ?? \App\Models\Program::firstOrCreate(['department_id' => $engDept->id, 'name' => 'Pre Diploma in Electrical Engineering'], ['code' => 'PDEE', 'duration_years' => 2]);

        $engProgPDEX = \App\Models\Program::where('department_id', $engDept->id)->where('name', 'Pre Diploma in Electronics Engineering')->first()
            ?? \App\Models\Program::firstOrCreate(['department_id' => $engDept->id, 'name' => 'Pre Diploma in Electronics Engineering'], ['code' => 'PDEX', 'duration_years' => 2]);

        $engProgPDME = \App\Models\Program::where('department_id', $engDept->id)->where('name', 'Pre Diploma in Mechanical Engineering')->first()
            ?? \App\Models\Program::firstOrCreate(['department_id' => $engDept->id, 'name' => 'Pre Diploma in Mechanical Engineering'], ['code' => 'PDME', 'duration_years' => 2]);

        $engProgPDRAC = \App\Models\Program::where('department_id', $engDept->id)->where('name', 'like', '%Refrigeration%')->first()
            ?? \App\Models\Program::firstOrCreate(['department_id' => $engDept->id, 'name' => 'Pre Diploma in Refrigeration & Air-Conditioning Engineering'], ['code' => 'PDRAC', 'duration_years' => 2]);

        $engProgPDCASM = \App\Models\Program::where('department_id', $engDept->id)->where(function($q) {
                $q->where('name', 'Pre-Diploma in Computer Application & Secretarial Management')
                  ->orWhere('code', 'PDCASM')
                  ->orWhere('name', 'like', '%Secretarial%');
            })->first()
            ?? \App\Models\Program::firstOrCreate(['department_id' => $engDept->id, 'name' => 'Pre-Diploma in Computer Application & Secretarial Management'], ['code' => 'PDCASM', 'duration_years' => 2]);
        if ($engProgPDCASM->name !== 'Pre-Diploma in Computer Application & Secretarial Management' || $engProgPDCASM->code !== 'PDCASM') {
            $engProgPDCASM->update(['name' => 'Pre-Diploma in Computer Application & Secretarial Management', 'code' => 'PDCASM']);
        }

        $healthProgPharm = \App\Models\Program::where('department_id', $healthDept->id)
            ->where(function($q) {
                $q->where('name', 'Diploma in Pharmacy')
                  ->orWhere('name', 'Pharmacy')
                  ->orWhere('name', 'like', '%pharm%')
                  ->orWhere('code', 'DPHARM')
                  ->orWhere('code', 'PHARM');
            })->first();
        if ($healthProgPharm) {
            $healthProgPharm->update(['name' => 'Diploma in Pharmacy', 'code' => 'DPHARM']);
        } else {
            $healthProgPharm = \App\Models\Program::create([
                'name' => 'Diploma in Pharmacy', 'code' => 'DPHARM', 'department_id' => $healthDept->id, 'duration_years' => 3
            ]);
        }

        $healthProgRadio = \App\Models\Program::where('department_id', $healthDept->id)
            ->where(function($q) {
                $q->where('name', 'Diploma in Diagnostic Radiography (X-RAy)')
                  ->orWhere('name', 'Radiology')
                  ->orWhere('name', 'like', '%radio%')
                  ->orWhere('name', 'like', '%x-ray%')
                  ->orWhere('code', 'DXRAY')
                  ->orWhere('code', 'RADIO');
            })->first();
        if ($healthProgRadio) {
            $healthProgRadio->update(['name' => 'Diploma in Diagnostic Radiography (X-RAy)', 'code' => 'DXRAY']);
        } else {
            $healthProgRadio = \App\Models\Program::create([
                'name' => 'Diploma in Diagnostic Radiography (X-RAy)', 'code' => 'DXRAY', 'department_id' => $healthDept->id, 'duration_years' => 3
            ]);
        }

        $departments = \App\Models\Department::with('programs')->orderBy('name')->get();
        if ($departments->isEmpty()) {
            $departments = collect([$engDept, $healthDept]);
        }

        $programs = \App\Models\Program::with('department')->orderBy('name')->get();
        if ($programs->isEmpty()) {
            $programs = collect([
                $engProgCivil, $engProgMech, $engProgElec, $engProgElectronics,
                $engProgPDEE, $engProgPDEX, $engProgPDME, $engProgPDRAC, $engProgPDCASM,
                $healthProgPharm, $healthProgRadio
            ]);
        }

        $semesters = \App\Models\Semester::where('order_index', '<=', 6)
            ->where('order_index', '>=', 1)
            ->orderBy('order_index')
            ->get()
            ->unique('order_index')
            ->values();

        $allAcademicSelected = (empty($selectedDepartment) || $selectedDepartment === 'all')
            && (empty($selectedProgram) || $selectedProgram === 'all')
            && (empty($selectedSemester) || $selectedSemester === 'all')
            && (empty($selectedFaculty) || $selectedFaculty === 'all');

        // Helper to apply academic filters
        $applyAcademicFilters = function ($bQuery) use ($selectedFaculty, $selectedDepartment, $selectedProgram, $selectedSemester, $allAcademicSelected) {
            if (!$allAcademicSelected) {
                \App\Support\AcademicProgramManager::filterBooksByAcademicCriteria(
                    $bQuery,
                    $selectedFaculty,
                    $selectedDepartment,
                    $selectedProgram,
                    $selectedSemester
                );
            }
        };

        if ($query) {
            $cleanIsbn = preg_replace('/[^0-9X]/i', '', $query);

            if ($searchType === 'semantic') {
                // Prepare books for vector search
                $booksDataQuery = Book::with(['author', 'subject', 'category', 'copies', 'academicFaculty', 'department', 'program', 'semester']);
                if ($isRestricted) {
                    $this->applyProgramFilter($booksDataQuery, $user);
                }
                $applyAcademicFilters($booksDataQuery);

                $booksData = $booksDataQuery->get()->map(function($b) {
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
                    $booksQuery = Book::with(['author', 'subject', 'category', 'location', 'copies', 'academicFaculty', 'department', 'program', 'semester'])
                        ->whereIn('id', $bookIds);
                    if ($isRestricted) {
                        $this->applyProgramFilter($booksQuery, $user);
                    }
                    $applyAcademicFilters($booksQuery);

                    $books = $booksQuery->get()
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
                    $booksQuery = Book::with(['author', 'publisher', 'subject', 'category', 'location', 'copies', 'academicFaculty', 'department', 'program', 'semester'])
                        ->whereIn('location_id', $matchingLocationIds);
                    if ($isRestricted) {
                        $this->applyProgramFilter($booksQuery, $user);
                    }
                    $applyAcademicFilters($booksQuery);
                    $books = $booksQuery->latest()->get();
                } else {
                    // Broad keyword search across title, ISBN, copy barcode (copy_code), book_code, author, publisher, subject, category & location
                    $booksQuery = Book::with(['author', 'publisher', 'subject', 'category', 'location', 'copies', 'academicFaculty', 'department', 'program', 'semester'])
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
                        });

                    if ($isRestricted) {
                        $this->applyProgramFilter($booksQuery, $user);
                    }
                    $applyAcademicFilters($booksQuery);
                    $books = $booksQuery->latest()->get();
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
            $booksQuery = Book::with(['author', 'subject', 'category', 'location', 'copies', 'academicFaculty', 'department', 'program', 'semester']);
            if ($isRestricted) {
                $this->applyProgramFilter($booksQuery, $user);
            }
            $applyAcademicFilters($booksQuery);
            $books = $booksQuery->latest()->get();
            $books = $books->unique(function ($book) {
                return strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $book->title));
            })->values();
        }

        // Paginate 12 books per page (perfect for 3-col and 4-col responsive grid)
        $page = \Illuminate\Pagination\Paginator::resolveCurrentPage('page');
        $perPage = 12;
        $currentPageSearchResults = $books->slice(($page - 1) * $perPage, $perPage)->values();
        $books = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentPageSearchResults,
            $books->count(),
            $perPage,
            $page,
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()]
        );

        if ($isRestricted && $studentProgram) {
            $hasActiveFilters = !empty($query) || 
                (!empty($selectedSemester) && $selectedSemester !== 'all');
        } else {
            $hasActiveFilters = !empty($query) || 
                (!empty($selectedFaculty) && $selectedFaculty !== 'all') || 
                (!empty($selectedDepartment) && $selectedDepartment !== 'all') || 
                (!empty($selectedProgram) && $selectedProgram !== 'all') || 
                (!empty($selectedSemester) && $selectedSemester !== 'all');
        }

        return view('books.index', compact(
            'books', 'query', 'searchType', 'studentProgramName', 'isStudent', 'isFaculty', 'isRestricted',
            'studentProgram', 'studentDepartment',
            'faculties', 'departments', 'programs', 'semesters',
            'selectedFaculty', 'selectedDepartment', 'selectedProgram', 'selectedSemester',
            'hasActiveFilters'
        ));
    }

    public function show(Book $book)
    {
        $user = Auth::user();
        if ($user && ($user->hasRole('student') || $user->hasRole('faculty'))) {
            if (!\App\Support\AcademicProgramManager::isBookRelatedToStudentProgram($book, $user)) {
                $prog = \App\Support\AcademicProgramManager::getStudentProgram($user);
                $action = $user->hasRole('faculty') ? 'assigned to' : 'enrolled in';
                $scope = $user->hasRole('faculty') ? 'assigned' : 'enrolled';
                return redirect()->route('books.index')->with('error', "Access Restricted: You are {$action} {$prog}. You can only access books within your {$scope} academic program.");
            }
        }

        $book->load(['author', 'publisher', 'subject', 'category', 'location', 'copies', 'academicFaculty', 'department', 'program', 'semester']);
        return view('books.show', compact('book'));
    }

    /**
     * Apply faculty/program filtering on books query for student members.
     */
    protected function applyProgramFilter($query, \App\Models\User $user)
    {
        \App\Support\AcademicProgramManager::applyBookProgramFilter($query, $user);
    }

    /**
     * Check whether a specific book belongs to the student's program/faculty.
     */
    protected function isBookRelatedToStudentProgram(Book $book, \App\Models\User $user): bool
    {
        return \App\Support\AcademicProgramManager::isBookRelatedToStudentProgram($book, $user);
    }


    public function create()
    {
        $authors = Author::all();
        $publishers = Publisher::all();
        $categories = Category::all();
        $subjects = Subject::all();
        $locations = Location::all();
        $programs = Program::with('department')->orderBy('name')->get();
        $departments = Department::with('programs')->orderBy('name')->get();
        
        return view('books.create', compact('authors', 'publishers', 'categories', 'subjects', 'locations', 'programs', 'departments'));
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
            'program_id' => 'nullable|exists:programs,id',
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

        if ($request->filled('program_id')) {
            $prog = Program::with('department')->find($request->program_id);
            if ($prog) {
                $data['department_id'] = $prog->department_id;
                $data['faculty_id'] = $prog->department?->faculty_id;
            }
        }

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
        $programs = Program::with('department')->orderBy('name')->get();
        $departments = Department::with('programs')->orderBy('name')->get();

        return view('books.edit', compact('book', 'authors', 'publishers', 'categories', 'subjects', 'locations', 'programs', 'departments'));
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
            'program_id' => 'nullable|exists:programs,id',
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

        if ($request->filled('program_id')) {
            $prog = Program::with('department')->find($request->program_id);
            if ($prog) {
                $data['department_id'] = $prog->department_id;
                $data['faculty_id'] = $prog->department?->faculty_id;
            }
        } else {
            $data['program_id'] = null;
        }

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

    public function destroy(Request $request, Book $book)
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole(['admin', 'librarian'])) {
            abort(403, 'Unauthorized. Only administrators and librarians can remove books from the catalog.');
        }

        // Check if any copies are currently issued to patrons
        $issuedCount = \App\Models\Borrowing::whereHas('bookCopy', function($q) use ($book) {
            $q->where('book_id', $book->id);
        })->where('status', 'issued')->count();

        if ($issuedCount > 0) {
            $msg = "Cannot delete \"{$book->title}\" because {$issuedCount} copy is currently checked out to a patron. Please return all copies before deleting.";
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->back()->with('error', $msg);
        }

        $bookTitle = $book->title;
        $bookIsbn = $book->isbn;

        // Clean up reservations
        \App\Models\Reservation::where('book_id', $book->id)->delete();

        // Clean up historical borrowings for these copies
        $copyIds = $book->copies()->pluck('id');
        if ($copyIds->isNotEmpty()) {
            \App\Models\Borrowing::whereIn('book_copy_id', $copyIds)->delete();
        }

        // Delete copies
        $book->copies()->delete();

        // Delete cover image if stored
        if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
            Storage::disk('public')->delete($book->cover_image);
        }

        // Log the activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'delete_book',
            'details' => "Permanently deleted book: {$bookTitle} (ISBN: {$bookIsbn})",
            'ip_address' => $request->ip()
        ]);

        // Delete the book record
        $book->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Book \"{$bookTitle}\" was successfully removed from the catalog."
            ]);
        }

        return redirect()->route('books.index')->with('success', "Book \"{$bookTitle}\" has been permanently removed from the catalog.");
    }

    public function ocrScan(Request $request)
    {
        $request->validate([
            'cover_file' => 'nullable|file|max:15360',
            'client_data' => 'nullable'
        ]);

        $clientData = [];
        if ($request->has('client_data')) {
            $rawClient = $request->input('client_data');
            $clientData = is_array($rawClient) ? $rawClient : (json_decode($rawClient, true) ?: []);
        }

        $ocrData = $this->aiService->scanBookCover($request->file('cover_file'), $clientData);

        // Merge any client-supplied fields
        if (!empty($clientData)) {
            foreach ($clientData as $key => $val) {
                if (!empty($val)) {
                    $ocrData[$key] = $val;
                }
            }
        }

        // 1. Resolve or Create Author
        $authorName = trim($ocrData['author'] ?? '');
        $author = null;
        if (!empty($authorName)) {
            $author = Author::where('name', 'like', '%' . $authorName . '%')->first();
            if (!$author) {
                $author = Author::create(['name' => $authorName]);
            }
        }

        // 2. Resolve or Create Publisher
        $publisherName = trim($ocrData['publisher'] ?? '');
        $publisher = null;
        if (!empty($publisherName)) {
            $publisher = Publisher::where('name', 'like', '%' . $publisherName . '%')->first();
            if (!$publisher) {
                $publisher = Publisher::create(['name' => $publisherName]);
            }
        }

        // 3. Resolve or Create Subject
        $subjectName = trim($ocrData['subject'] ?? '');
        $subject = null;
        if (!empty($subjectName)) {
            $subject = Subject::where('name', 'like', '%' . $subjectName . '%')->first();
            if (!$subject) {
                $subject = Subject::create(['name' => $subjectName]);
            }
        }

        // 4. Resolve or Create Category
        $categoryName = trim($ocrData['category'] ?? '');
        $category = null;
        if (!empty($categoryName)) {
            $category = Category::where('name', 'like', '%' . $categoryName . '%')->first();
            if (!$category) {
                $category = Category::create([
                    'name' => $categoryName,
                    'color' => '#10b981',
                    'icon' => 'capsule'
                ]);
            }
        }

        // 5. Resolve Location
        $location = null;
        if (!empty($ocrData['location'])) {
            $location = Location::where('shelf', 'like', "%{$ocrData['location']}%")
                ->orWhere('rack', 'like', "%{$ocrData['location']}%")
                ->orWhere('section', 'like', "%{$ocrData['location']}%")
                ->first();
        }
        if (!$location) {
            $location = Location::first();
        }

        // 6. Resolve Program (e.g. Pharmacy)
        $program = null;
        if (!empty($subjectName)) {
            $program = Program::where('name', 'like', "%{$subjectName}%")
                ->orWhere('name', 'like', '%pharmacy%')
                ->first();
        }

        $ocrData['author_id'] = $author ? $author->id : null;
        $ocrData['author_name'] = $author ? $author->name : $authorName;
        $ocrData['publisher_id'] = $publisher ? $publisher->id : null;
        $ocrData['publisher_name'] = $publisher ? $publisher->name : $publisherName;
        $ocrData['subject_id'] = $subject ? $subject->id : null;
        $ocrData['subject_name'] = $subject ? $subject->name : $subjectName;
        $ocrData['category_id'] = $category ? $category->id : null;
        $ocrData['category_name'] = $category ? $category->name : $categoryName;
        $ocrData['location_id'] = $location ? $location->id : null;
        $ocrData['program_id'] = $program ? $program->id : null;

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

        // If scanned as a URL (e.g. http://127.0.0.1:8000/books/1 or /copy/BK-001)
        if (preg_match('/\/books\/(\d+)/i', $code, $m)) {
            $code = $m[1];
        } elseif (preg_match('/^https?:\/\//i', $code) || str_contains($code, '/')) {
            $parsed = parse_url($code, PHP_URL_PATH);
            if ($parsed) {
                $segments = array_values(array_filter(explode('/', trim($parsed, '/'))));
                if (!empty($segments)) {
                    $code = urldecode(end($segments));
                }
            }
        }

        $code = trim($code);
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
