<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ResearchPaper;
use App\Models\User;
use App\Models\Category;
use App\Models\Author;
use App\Models\Borrowing;
use App\Models\SearchHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GlobalSearchController extends Controller
{
    /**
     * Display global search results page
     */
    public function search(Request $request)
    {
        $query = trim($request->input('q', ''));
        $type = $request->input('type', 'all');

        $books = collect([]);
        $papers = collect([]);
        $users = collect([]);
        $categories = collect([]);
        $borrowings = collect([]);

        if (!empty($query)) {
            $cleanDigits = preg_replace('/[^0-9]/', '', $query);
            $cleanIsbn = preg_replace('/[^0-9X]/i', '', $query);

            $isLocationQuery = (bool) preg_match('/(?i)\b(shelf|rack|section)\b/', $query);
            $cleanShelf = trim(preg_replace('/(?i)\b(shelf|rack|section)\b/', '', $query));
            $normalizedQuery = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $query));
            $normalizedClean = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $cleanShelf));

            $matchingLocationIds = [];
            if ($isLocationQuery || !empty($cleanShelf)) {
                $matchingLocationIds = \App\Models\Location::where(function($lQ) use ($query, $cleanShelf, $normalizedQuery, $normalizedClean) {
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

            // Search Books (includes Title, Subtitle, ISBN, Book Code, Keywords, and copy barcodes)
            $booksQuery = Book::with(['author', 'publisher', 'category', 'location', 'copies']);
            if ($isLocationQuery && !empty($matchingLocationIds)) {
                $booksQuery->whereIn('location_id', $matchingLocationIds);
            } else {
                $booksQuery->where(function($q) use ($query, $cleanIsbn, $cleanDigits, $matchingLocationIds) {
                    $q->where('title', 'like', "%{$query}%")
                      ->orWhere('subtitle', 'like', "%{$query}%")
                      ->orWhere('isbn', 'like', "%{$query}%")
                      ->orWhere('book_code', 'like', "%{$query}%")
                      ->orWhere('keywords', 'like', "%{$query}%")
                      ->orWhereHas('copies', function($cq) use ($query) {
                          $cq->where('copy_code', 'like', "%{$query}%");
                      })
                      ->orWhereHas('author', function($a) use ($query) {
                          $a->where('name', 'like', "%{$query}%");
                      })
                      ->orWhereHas('publisher', function($p) use ($query) {
                          $p->where('name', 'like', "%{$query}%");
                      });

                    if (!empty($matchingLocationIds)) {
                        $q->orWhereIn('location_id', $matchingLocationIds);
                    }
                    if (!empty($cleanIsbn)) {
                        $q->orWhereRaw("REPLACE(REPLACE(isbn, '-', ''), ' ', '') LIKE ?", ["%{$cleanIsbn}%"]);
                    }
                    if (!empty($cleanDigits)) {
                        $q->orWhere('id', (int) $cleanDigits);
                    }
                });
            }
            $user = Auth::user();
            $shouldFilter = $user && ($user->hasRole('student') || $user->hasRole('faculty'));
            if ($shouldFilter) {
                \App\Support\AcademicProgramManager::applyBookProgramFilter($booksQuery, $user);
            }
            $books = $booksQuery->limit(30)->get();

            // Search Research Papers
            $papersQuery = ResearchPaper::where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('authors', 'like', "%{$query}%")
                  ->orWhere('department', 'like', "%{$query}%")
                  ->orWhere('keywords', 'like', "%{$query}%")
                  ->orWhere('abstract', 'like', "%{$query}%")
                  ->orWhere('doi', 'like', "%{$query}%");
            });
            if ($shouldFilter) {
                \App\Support\AcademicProgramManager::applyPaperProgramFilter($papersQuery, $user);
            }
            $papers = $papersQuery->limit(30)->get();

            // Search Members / Users (handles MEM0008, MEM-0008, LIB-2026-00008, email, name, user ID)
            $usersQuery = User::where(function($q) use ($query, $cleanDigits) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%")
                  ->orWhere('member_id', 'like', "%{$query}%");

                if (!empty($cleanDigits)) {
                    $q->orWhere('id', (int) $cleanDigits)
                      ->orWhere('member_id', 'like', "%{$cleanDigits}%");
                }
            });
            $users = $usersQuery->limit(20)->get();

            // Search Borrowings / Active Loans (by Member ID, User Name, Book Title, ISBN, or Copy Barcode)
            $borrowingsQuery = Borrowing::with(['user', 'bookCopy.book'])
                ->where(function($q) use ($query, $cleanDigits, $cleanIsbn) {
                    $q->whereHas('user', function($u) use ($query, $cleanDigits) {
                        $u->where('name', 'like', "%{$query}%")
                          ->orWhere('email', 'like', "%{$query}%")
                          ->orWhere('member_id', 'like', "%{$query}%");
                        if (!empty($cleanDigits)) {
                            $u->orWhere('id', (int) $cleanDigits)
                              ->orWhere('member_id', 'like', "%{$cleanDigits}%");
                        }
                    })->orWhereHas('bookCopy', function($bc) use ($query, $cleanIsbn) {
                        $bc->where('copy_code', 'like', "%{$query}%")
                           ->orWhereHas('book', function($b) use ($query, $cleanIsbn) {
                               $b->where('title', 'like', "%{$query}%")
                                 ->orWhere('isbn', 'like', "%{$query}%")
                                 ->orWhere('book_code', 'like', "%{$query}%");
                               if (!empty($cleanIsbn)) {
                                   $b->orWhereRaw("REPLACE(REPLACE(isbn, '-', ''), ' ', '') LIKE ?", ["%{$cleanIsbn}%"]);
                               }
                           });
                    });
                });
            $borrowings = $borrowingsQuery->limit(20)->get();

            // Search Categories
            $categories = Category::where('name', 'like', "%{$query}%")
                ->orWhere('description', 'like', "%{$query}%")
                ->limit(15)
                ->get();

            // Log search history
            $user = Auth::user();
            if ($user) {
                try {
                    SearchHistory::create([
                        'user_id' => $user->id,
                        'query' => $query,
                        'search_type' => 'global',
                        'result_count' => $books->count() + $papers->count() + $users->count() + $categories->count() + $borrowings->count(),
                    ]);
                } catch (\Throwable $e) {
                    // Ignore search logging errors
                }
            }
        }

        $totalResults = $books->count() + $papers->count() + $users->count() + $categories->count() + $borrowings->count();

        return view('search.index', compact(
            'query',
            'type',
            'books',
            'papers',
            'users',
            'categories',
            'borrowings',
            'totalResults'
        ));
    }

    /**
     * AJAX live search suggestion endpoint
     */
    public function suggest(Request $request)
    {
        $query = trim($request->input('q', ''));

        if (strlen($query) < 2) {
            return response()->json([
                'books' => [],
                'papers' => [],
                'users' => [],
                'categories' => [],
                'borrowings' => [],
                'total' => 0
            ]);
        }

        $cleanDigits = preg_replace('/[^0-9]/', '', $query);
        $cleanIsbn = preg_replace('/[^0-9X]/i', '', $query);

        $isLocationQuery = (bool) preg_match('/(?i)\b(shelf|rack|section)\b/', $query);
        $cleanShelf = trim(preg_replace('/(?i)\b(shelf|rack|section)\b/', '', $query));
        $normalizedQuery = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $query));
        $normalizedClean = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $cleanShelf));

        $matchingLocationIds = [];
        if ($isLocationQuery || !empty($cleanShelf)) {
            $matchingLocationIds = \App\Models\Location::where(function($lQ) use ($query, $cleanShelf, $normalizedQuery, $normalizedClean) {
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

        // Books (Top 4)
        $booksQuery = Book::with(['author', 'publisher', 'location', 'copies']);
        if ($isLocationQuery && !empty($matchingLocationIds)) {
            $booksQuery->whereIn('location_id', $matchingLocationIds);
        } else {
            $booksQuery->where(function($q) use ($query, $cleanIsbn, $cleanDigits, $matchingLocationIds) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('isbn', 'like', "%{$query}%")
                  ->orWhere('book_code', 'like', "%{$query}%")
                  ->orWhere('keywords', 'like', "%{$query}%")
                  ->orWhereHas('copies', function($cq) use ($query) {
                      $cq->where('copy_code', 'like', "%{$query}%");
                  })
                  ->orWhereHas('author', function($a) use ($query) {
                      $a->where('name', 'like', "%{$query}%");
                  })
                  ->orWhereHas('publisher', function($p) use ($query) {
                      $p->where('name', 'like', "%{$query}%");
                  });

                if (!empty($matchingLocationIds)) {
                    $q->orWhereIn('location_id', $matchingLocationIds);
                }
                if (!empty($cleanIsbn)) {
                    $q->orWhereRaw("REPLACE(REPLACE(isbn, '-', ''), ' ', '') LIKE ?", ["%{$cleanIsbn}%"]);
                }
                if (!empty($cleanDigits)) {
                    $q->orWhere('id', (int) $cleanDigits);
                }
            });
        }

        $user = Auth::user();
        $shouldFilter = $user && ($user->hasRole('student') || $user->hasRole('faculty'));
        if ($shouldFilter) {
            \App\Support\AcademicProgramManager::applyBookProgramFilter($booksQuery, $user);
        }

        $books = $booksQuery->limit(4)->get()->map(function($b) use ($query) {
            $pubStr = $b->publisher ? (' • ' . $b->publisher->name) : '';
            $locStr = $b->location ? (' • ' . ($b->location->shelf ?? '') . ' (' . ($b->location->rack ?? '') . ')') : '';
            
            // Check if match was a specific copy barcode
            $matchedCopy = $b->copies->first(fn($c) => stripos($c->copy_code, $query) !== false);
            $barcodeTag = $matchedCopy ? (' • Barcode: ' . $matchedCopy->copy_code) : ($b->isbn ? (' • ISBN: ' . $b->isbn) : '');
            
            return [
                'id' => $b->id,
                'title' => $b->title,
                'subtitle' => 'By ' . ($b->author->name ?? 'Unknown Author') . $barcodeTag . $pubStr . $locStr,
                'url' => route('books.show', $b->id),
                'badge' => 'Book',
                'badge_class' => 'bg-primary'
            ];
        });

        // Papers (Top 3)
        $papersQuery = ResearchPaper::where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('authors', 'like', "%{$query}%")
                  ->orWhere('department', 'like', "%{$query}%");
            });
        if ($isStudent) {
            \App\Support\AcademicProgramManager::applyPaperProgramFilter($papersQuery, $user);
        }
        $papers = $papersQuery
            ->limit(3)
            ->get()
            ->map(function($p) {
                return [
                    'id' => $p->id,
                    'title' => $p->title,
                    'subtitle' => ($p->authors ? $p->authors . ' • ' : '') . ($p->department ?? 'Research'),
                    'url' => route('project.show', $p->id),
                    'badge' => 'Project',
                    'badge_class' => 'bg-info'
                ];
            });

        // Users (Top 3) - Handles MEM0008, MEM-0008, User ID, Email, Name
        $users = User::where(function($q) use ($query, $cleanDigits) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('email', 'like', "%{$query}%")
                  ->orWhere('member_id', 'like', "%{$query}%");

                if (!empty($cleanDigits)) {
                    $q->orWhere('id', (int) $cleanDigits)
                      ->orWhere('member_id', 'like', "%{$cleanDigits}%");
                }
            })
            ->limit(3)
            ->get()
            ->map(function($u) {
                $dispId = $u->member_id ?: 'MEM' . str_pad($u->id, 4, '0', STR_PAD_LEFT);
                return [
                    'id' => $u->id,
                    'title' => $u->name,
                    'subtitle' => 'ID: ' . $dispId . ' • ' . $u->email,
                    'url' => Auth::user() && Auth::user()->hasRole('admin') ? route('admin.users.show', $u->id) : route('books.index'),
                    'badge' => 'Member',
                    'badge_class' => 'bg-success'
                ];
            });

        // Borrowings / Loans (Top 3)
        $borrowings = Borrowing::with(['user', 'bookCopy.book'])
            ->where(function($q) use ($query, $cleanDigits, $cleanIsbn) {
                $q->whereHas('user', function($u) use ($query, $cleanDigits) {
                    $u->where('name', 'like', "%{$query}%")
                      ->orWhere('email', 'like', "%{$query}%")
                      ->orWhere('member_id', 'like', "%{$query}%");
                    if (!empty($cleanDigits)) {
                        $u->orWhere('id', (int) $cleanDigits)
                          ->orWhere('member_id', 'like', "%{$cleanDigits}%");
                    }
                })->orWhereHas('bookCopy', function($bc) use ($query, $cleanIsbn) {
                    $bc->where('copy_code', 'like', "%{$query}%")
                       ->orWhereHas('book', function($b) use ($query, $cleanIsbn) {
                           $b->where('title', 'like', "%{$query}%")
                             ->orWhere('isbn', 'like', "%{$query}%")
                             ->orWhere('book_code', 'like', "%{$query}%");
                           if (!empty($cleanIsbn)) {
                               $b->orWhereRaw("REPLACE(REPLACE(isbn, '-', ''), ' ', '') LIKE ?", ["%{$cleanIsbn}%"]);
                           }
                       });
                });
            })
            ->limit(3)
            ->get()
            ->map(function($br) {
                $bookTitle = $br->bookCopy->book->title ?? 'Book';
                $userName = $br->user->name ?? 'Member';
                return [
                    'id' => $br->id,
                    'title' => $bookTitle,
                    'subtitle' => 'Borrowed by ' . $userName . ' (' . ucfirst($br->status) . ')',
                    'url' => route('circulation.index'),
                    'badge' => 'Loan',
                    'badge_class' => 'bg-warning text-dark'
                ];
            });

        // Categories (Top 2)
        $categories = Category::where('name', 'like', "%{$query}%")
            ->limit(2)
            ->get()
            ->map(function($c) {
                return [
                    'id' => $c->id,
                    'title' => $c->name,
                    'subtitle' => 'Category',
                    'url' => route('books.index', ['category' => $c->id]),
                    'badge' => 'Category',
                    'badge_class' => 'bg-secondary'
                ];
            });

        $total = $books->count() + $papers->count() + $users->count() + $categories->count() + $borrowings->count();

        return response()->json([
            'books' => $books,
            'papers' => $papers,
            'users' => $users,
            'categories' => $categories,
            'borrowings' => $borrowings,
            'total' => $total
        ]);
    }
}
