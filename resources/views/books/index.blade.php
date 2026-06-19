@extends('layouts.app')
@section('title', 'Book Catalog')

@section('content')
<!-- Search & Header Bar -->
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="glass-card">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <div>
                        <h4 style="font-weight: 800; margin: 0; color: var(--text-primary);"><i class="bi bi-journal-album"></i> Library Catalog</h4>
                        <p class="text-secondary mb-0" style="font-size: 0.88rem;">Explore resources via standard catalog search or semantic vector AI search.</p>
                    </div>
                    <div class="d-flex gap-2">
                        @if(Auth::user()->hasRole(['admin', 'librarian']))
                            <button class="btn-accent-glow" data-bs-toggle="modal" data-bs-target="#bulkImportModal" style="display:inline-flex; align-items:center; gap:8px;">
                                <i class="bi bi-file-earmark-spreadsheet"></i> Bulk Import CSV
                            </button>
                            <a href="{{ route('books.create') }}" class="btn-primary-glow" style="text-decoration:none; display:inline-flex; align-items:center; gap:8px;">
                                <i class="bi bi-plus-circle"></i> Add New Book
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Search Form -->
                <form action="{{ route('books.index') }}" method="GET" class="row g-3">
                    <div class="col-lg-7 col-md-12">
                        <div class="search-wrapper">
                            <i class="bi bi-search"></i>
                            <input type="text" name="search" value="{{ $query }}" placeholder="Type keywords, titles, ISBN, subjects, or concepts..." required>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div style="display: flex; height: 100%; align-items: center; justify-content: space-around; background: var(--bg-input); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); padding: 0 12px;">
                            <div class="form-check form-check-inline mb-0">
                                <input class="form-check-input" type="radio" name="type" id="typeKeyword" value="keyword" {{ $searchType !== 'semantic' ? 'checked' : '' }}>
                                <label class="form-check-label" style="font-size: 0.82rem; font-weight:600; color:var(--text-secondary);" for="typeKeyword">Keyword</label>
                            </div>
                            <div class="form-check form-check-inline mb-0">
                                <input class="form-check-input" type="radio" name="type" id="typeSemantic" value="semantic" {{ $searchType === 'semantic' ? 'checked' : '' }}>
                                <label class="form-check-label" style="font-size: 0.82rem; font-weight:600; color:var(--text-secondary);" for="typeSemantic">
                                    <i class="bi bi-stars" style="color:var(--accent);"></i> Semantic AI
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 d-grid">
                        <button type="submit" class="btn-primary-glow">Search</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Search Results Indicator -->
@if($query)
    <div class="row mb-4 animate-in">
        <div class="col-12">
            <div class="alert-glass success d-flex justify-content-between align-items-center">
                <div>
                    <i class="bi bi-search" style="color: var(--primary-light);"></i> 
                    Found <strong>{{ $books->count() }}</strong> results for "<strong>{{ $query }}</strong>" 
                    using <span class="badge" style="background: rgba(99, 102, 241, 0.15); color: var(--primary-light);">{{ strtoupper($searchType) }} Search</span>
                </div>
                <a href="{{ route('books.index') }}" style="font-size: 0.85rem; color: var(--text-secondary); text-decoration: none;"><i class="bi bi-x-circle"></i> Clear Search</a>
            </div>
        </div>
    </div>
@endif

<!-- Books List Grid -->
<div class="row g-4 animate-in">
    @forelse($books as $book)
        <div class="col-xl-4 col-md-6 col-sm-12">
            <div class="glass-card h-100 d-flex flex-column" style="position: relative; overflow: hidden;">
                @if(isset($book->search_score))
                    <div style="position: absolute; top: 12px; right: 12px; z-index: 5;">
                        <span class="badge" style="background: rgba(6, 214, 160, 0.2); color: var(--accent); border: 1px solid rgba(6,214,160,0.3); font-size: 0.75rem;">
                            <i class="bi bi-stars"></i> {{ round($book->search_score) }}% Match
                        </span>
                    </div>
                @endif

                <div class="card-body p-4 d-flex flex-column flex-grow-1">
                    <div class="d-flex gap-3 mb-3 align-items-start">
                        <!-- Book Cover Mock -->
                        <div class="flex-shrink-0" style="width: 80px; height: 110px; background: linear-gradient(135deg, var(--bg-sidebar), rgba(99, 102, 241, 0.1)); border: 1px solid var(--border-subtle); border-radius: var(--radius-sm); display: flex; flex-direction: column; align-items: center; justify-content: center; overflow: hidden; position: relative;">
                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" style="width: 100%; height: 100%; object-fit: cover;" alt="Cover">
                            @else
                                <i class="bi bi-book text-muted" style="font-size: 1.8rem;"></i>
                                <span style="font-size: 0.55rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; margin-top: 4px; padding: 0 4px; text-align: center; white-space: nowrap; overflow: hidden; width: 100%;">{{ $book->category->name }}</span>
                            @endif
                        </div>
                        <div>
                            <span class="badge mb-1" style="background: rgba(99,102,241,0.1); color: var(--primary-light); font-size: 0.72rem;">{{ $book->subject->name }}</span>
                            <h5 style="font-size: 0.98rem; font-weight: 750; line-height: 1.3; margin-bottom: 4px;" class="text-primary-hover">
                                <a href="{{ route('books.show', $book->id) }}" style="color: var(--text-primary); text-decoration: none;">
                                    {{ $book->title }}
                                </a>
                            </h5>
                            <p class="text-secondary mb-1" style="font-size: 0.8rem; font-weight: 500;">by {{ $book->author->name }}</p>
                            <small class="text-muted" style="font-size: 0.75rem;">ISBN: {{ $book->isbn }}</small>
                        </div>
                    </div>

                    <p class="text-muted flex-grow-1" style="font-size: 0.82rem; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $book->description ?: 'No description available for this book catalog entry.' }}
                    </p>

                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                        <div>
                            <small class="text-muted d-block" style="font-size: 0.7rem; text-transform: uppercase;">Location</small>
                            <span style="font-size: 0.78rem; font-weight: 600; color: var(--text-secondary);">{{ $book->location->shelf }} ({{ $book->location->rack }})</span>
                        </div>
                        <div class="text-end">
                            <span class="badge-status {{ $book->available_copies > 0 ? 'badge-available' : 'badge-overdue' }}">
                                {{ $book->available_copies }} / {{ $book->total_copies }} Copies
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-journal-x" style="font-size: 3rem; color: var(--text-muted);"></i>
            <h5 class="mt-3" style="color: var(--text-primary);">No Books Found</h5>
            <p class="text-muted">We couldn't find any books matching your query in our library.</p>
        </div>
    @endforelse
</div>

<!-- Bulk Import Modal -->
@if(Auth::user()->hasRole(['admin', 'librarian']))
<div class="modal fade" id="bulkImportModal" tabindex="-1" aria-labelledby="bulkImportModalLabel" aria-hidden="true" style="backdrop-filter: blur(8px);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card" style="background: var(--bg-sidebar); border-color: var(--border-subtle);">
            <div class="modal-header" style="border-bottom: 1px solid var(--border-subtle);">
                <h5 class="modal-title" id="bulkImportModalLabel" style="font-weight: 800; color: var(--text-primary);"><i class="bi bi-file-earmark-spreadsheet-fill" style="color: var(--accent);"></i> Bulk Import Books</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('books.bulk-import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <p class="text-muted" style="font-size: 0.85rem;">Upload a CSV file containing books catalog entries. The CSV should contain columns: <code>Book Code, ISBN, Title, Subtitle, Author, Publisher, Subject, Category, Edition, Language, Year, Description, Keywords, Total Copies</code>.</p>
                    
                    <div class="mb-3">
                        <label for="csv_file" class="form-label">Select CSV File</label>
                        <input class="form-control" type="file" id="csv_file" name="csv_file" accept=".csv" required>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid var(--border-subtle);">
                    <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-primary-glow">Start Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
