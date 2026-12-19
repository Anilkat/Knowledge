@extends('layouts.app')
@section('title', 'Global Search Results')

@section('content')
<style>
    .search-header-card {
        background: var(--bg-card, #ffffff);
        border-radius: var(--radius, 16px);
        padding: 28px;
        border: 1px solid var(--border-subtle, #e2e8f0);
        margin-bottom: 24px;
        box-shadow: var(--shadow-card, 0 4px 16px rgba(0, 0, 0, 0.03));
        position: relative;
        overflow: hidden;
    }
    .search-header-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary, #4f46e5), var(--accent, #06d6a0), var(--primary-light, #6366f1));
    }
    .result-card {
        background: var(--bg-card, #ffffff);
        border-radius: 14px;
        border: 1px solid var(--border-subtle, #e2e8f0);
        padding: 18px 22px;
        margin-bottom: 14px;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    }
    .result-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.06);
        border-color: rgba(79, 70, 229, 0.3);
    }
    .nav-pills-custom .nav-link {
        color: var(--text-muted, #64748b);
        font-weight: 600;
        border-radius: 30px;
        padding: 8px 18px;
        font-size: 0.88rem;
        transition: all 0.2s ease;
    }
    .nav-pills-custom .nav-link.active {
        background-color: var(--primary, #4f46e5);
        color: #ffffff;
        box-shadow: 0 2px 8px rgba(79, 70, 229, 0.3);
    }
</style>

<div class="search-header-card">
    <form action="{{ route('global.search') }}" method="GET" class="d-flex gap-2 align-items-center">
        <div class="position-relative flex-grow-1">
            <input type="text" name="q" value="{{ $query }}" placeholder="Search books, ISBN, member ID (MEM0008), papers..." class="form-control form-control-lg rounded-pill px-4 pe-5" style="font-size: 1rem; background: #f8fafc; border: 1px solid var(--border-subtle, #e2e8f0); color: var(--text-primary, #1e293b);">
            @if(!empty($query))
                <a href="{{ route('global.search') }}" class="position-absolute end-0 top-50 translate-middle-y me-3 text-secondary text-decoration-none" title="Clear">
                    <i class="bi bi-x-circle-fill"></i>
                </a>
            @endif
        </div>
        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-4 fw-bold d-flex align-items-center gap-2" style="background: linear-gradient(135deg, var(--primary, #4f46e5), #6366f1); border: none; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);">
            <i class="bi bi-search"></i> Search
        </button>
    </form>
    @if(!empty($query))
        <div class="mt-3 text-muted" style="font-size: 0.9rem;">
            Found <strong class="text-dark">{{ number_format($totalResults) }}</strong> result(s) for "<strong class="text-indigo">{{ $query }}</strong>"
        </div>
    @endif
</div>

@if(!empty($query))
<ul class="nav nav-pills nav-pills-custom mb-4 gap-2" id="searchTabs" role="tablist">
    <li class="nav-item">
        <button class="nav-link active" id="all-tab" data-bs-toggle="pill" data-bs-target="#tab-all" type="button">
            All Results ({{ $totalResults }})
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" id="books-tab" data-bs-toggle="pill" data-bs-target="#tab-books" type="button">
            <i class="bi bi-journal-text me-1"></i> Books ({{ $books->count() }})
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" id="members-tab" data-bs-toggle="pill" data-bs-target="#tab-members" type="button">
            <i class="bi bi-people me-1"></i> Members ({{ $users->count() }})
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" id="loans-tab" data-bs-toggle="pill" data-bs-target="#tab-loans" type="button">
            <i class="bi bi-arrow-left-right me-1"></i> Loans/Circulation ({{ $borrowings->count() }})
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" id="papers-tab" data-bs-toggle="pill" data-bs-target="#tab-papers" type="button">
            <i class="bi bi-file-earmark-pdf me-1"></i> Research Papers ({{ $papers->count() }})
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" id="categories-tab" data-bs-toggle="pill" data-bs-target="#tab-categories" type="button">
            <i class="bi bi-tags me-1"></i> Categories ({{ $categories->count() }})
        </button>
    </li>
</ul>

<div class="tab-content" id="searchTabsContent">
    <!-- ALL RESULTS TAB -->
    <div class="tab-pane fade show active" id="tab-all" role="tabpanel">
        @if($totalResults == 0)
            <div class="text-center py-5 bg-white rounded-3 border">
                <i class="bi bi-search-heart display-4 text-muted mb-3 d-block"></i>
                <h5 class="fw-bold text-dark">No matching records found</h5>
                <p class="text-secondary small">Try searching with a member ID (e.g. MEM0008), title, or ISBN identifier.</p>
            </div>
        @else
            <!-- Members Preview Section -->
            @if($users->count() > 0)
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-dark m-0"><i class="bi bi-people me-2 text-success"></i>Members ({{ $users->count() }})</h6>
                </div>
                @foreach($users->take(5) as $u)
                    @php $memberIdStr = $u->member_id ?: 'MEM' . str_pad($u->id, 4, '0', STR_PAD_LEFT); @endphp
                    <div class="result-card d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1" style="font-size: 0.72rem;">Member</span>
                                <h6 class="fw-bold text-dark m-0">{{ $u->name }}</h6>
                                <span class="badge bg-light text-dark border fw-mono" style="font-size: 0.75rem;">{{ $memberIdStr }}</span>
                            </div>
                            <div class="text-secondary small">
                                Email: {{ $u->email }} • Status: {{ ucfirst($u->approval_status ?? 'approved') }}
                            </div>
                        </div>
                        @if(Auth::user() && Auth::user()->hasRole('admin'))
                            <a href="{{ route('admin.users.show', $u->id) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">View Profile</a>
                        @endif
                    </div>
                @endforeach
            @endif

            <!-- Books Preview Section -->
            @if($books->count() > 0)
                <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
                    <h6 class="fw-bold text-dark m-0"><i class="bi bi-journal-bookmark me-2 text-primary"></i>Books ({{ $books->count() }})</h6>
                </div>
                @foreach($books->take(5) as $book)
                    <div class="result-card d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1" style="font-size: 0.72rem;">Book</span>
                                <h6 class="fw-bold text-dark m-0">{{ $book->title }}</h6>
                                @if($book->book_code)
                                    <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.7rem;">{{ $book->book_code }}</span>
                                @endif
                            </div>
                            <div class="text-secondary small mb-1">
                                Author: <strong>{{ $book->author->name ?? 'Unknown' }}</strong> 
                                @if($book->publisher) • Publisher: <strong>{{ $book->publisher->name }}</strong> @endif
                                @if($book->isbn) • ISBN: <span class="font-monospace">{{ $book->isbn }}</span> @endif
                                @if($book->category) • Category: {{ $book->category->name }} @endif
                            </div>
                            @if($book->copies && $book->copies->count() > 0)
                                <div class="d-flex align-items-center gap-1 flex-wrap mt-1">
                                    <small class="text-muted" style="font-size: 0.7rem;"><i class="bi bi-upc-scan text-primary me-1"></i>Copies:</small>
                                    @foreach($book->copies->take(3) as $cp)
                                        @php $isCpMatch = $query && stripos($cp->copy_code, $query) !== false; @endphp
                                        <span class="badge {{ $isCpMatch ? 'bg-success text-white' : 'bg-light text-dark border' }} font-monospace" style="font-size: 0.68rem;">
                                            {{ $cp->copy_code }}
                                        </span>
                                    @endforeach
                                    @if($book->copies->count() > 3)
                                        <span class="badge bg-light text-muted border font-monospace" style="font-size: 0.65rem;">+{{ $book->copies->count() - 3 }} more</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                        <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">View Details</a>
                    </div>
                @endforeach
            @endif

            <!-- Active Loans Preview Section -->
            @if($borrowings->count() > 0)
                <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
                    <h6 class="fw-bold text-dark m-0"><i class="bi bi-arrow-left-right me-2 text-warning"></i>Active & Past Loans ({{ $borrowings->count() }})</h6>
                </div>
                @foreach($borrowings->take(5) as $br)
                    @php 
                        $bUserStr = $br->user ? ($br->user->name . ' (' . ($br->user->member_id ?: 'MEM' . str_pad($br->user_id, 4, '0', STR_PAD_LEFT)) . ')') : 'Unknown User';
                        $bBookTitle = $br->bookCopy->book->title ?? 'Library Book';
                    @endphp
                    <div class="result-card d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="badge bg-warning-subtle text-dark rounded-pill px-2 py-1" style="font-size: 0.72rem;">Loan #{{ $br->id }}</span>
                                <h6 class="fw-bold text-dark m-0">{{ $bBookTitle }}</h6>
                            </div>
                            <div class="text-secondary small">
                                Member: <strong>{{ $bUserStr }}</strong> • Status: <span class="badge bg-secondary rounded-pill" style="font-size:0.7rem;">{{ ucfirst($br->status) }}</span> • Due: {{ \Carbon\Carbon::parse($br->due_date)->format('M d, Y') }}
                            </div>
                        </div>
                        <a href="{{ route('circulation.index') }}" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3">View Circulation</a>
                    </div>
                @endforeach
            @endif

            <!-- Research Papers Preview Section -->
            @if($papers->count() > 0)
                <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
                    <h6 class="fw-bold text-dark m-0"><i class="bi bi-file-earmark-medical me-2 text-info"></i>Research Papers ({{ $papers->count() }})</h6>
                </div>
                @foreach($papers->take(5) as $paper)
                    <div class="result-card d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="badge bg-info-subtle text-info rounded-pill px-2 py-1" style="font-size: 0.72rem;">Research Paper</span>
                                <h6 class="fw-bold text-dark m-0">{{ $paper->title }}</h6>
                            </div>
                            <div class="text-secondary small">
                                Authors: {{ $paper->authors ?? 'N/A' }} • Dept: {{ $paper->department ?? 'General' }}
                            </div>
                        </div>
                        <a href="{{ route('project.show', $paper->id) }}" class="btn btn-sm btn-outline-info rounded-pill px-3">View Project</a>
                    </div>
                @endforeach
            @endif
        @endif
    </div>

    <!-- MEMBERS TAB -->
    <div class="tab-pane fade" id="tab-members" role="tabpanel">
        @forelse($users as $u)
            @php $memberIdStr = $u->member_id ?: 'MEM' . str_pad($u->id, 4, '0', STR_PAD_LEFT); @endphp
            <div class="result-card d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h6 class="fw-bold text-dark mb-1">{{ $u->name }} <span class="badge bg-light text-dark border ms-2 font-monospace">{{ $memberIdStr }}</span></h6>
                    <div class="text-secondary small">
                        Email: {{ $u->email }} • Registered: {{ $u->created_at->format('M d, Y') }}
                    </div>
                </div>
                @if(Auth::user() && Auth::user()->hasRole('admin'))
                    <a href="{{ route('admin.users.show', $u->id) }}" class="btn btn-sm btn-success rounded-pill px-3">Manage Member</a>
                @endif
            </div>
        @empty
            <div class="text-center py-4 text-muted">No matching members found.</div>
        @endforelse
    </div>

    <!-- BOOKS TAB -->
    <div class="tab-pane fade" id="tab-books" role="tabpanel">
        @forelse($books as $book)
            <div class="result-card d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                        <h6 class="fw-bold text-dark mb-0">{{ $book->title }}</h6>
                        @if($book->book_code)
                            <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.7rem;">{{ $book->book_code }}</span>
                        @endif
                    </div>
                    <div class="text-secondary small mb-1">
                        Author: <strong>{{ $book->author->name ?? 'Unknown' }}</strong> 
                        @if($book->publisher) • Publisher: <strong>{{ $book->publisher->name }}</strong> @endif 
                        • ISBN: <span class="font-monospace">{{ $book->isbn ?? 'N/A' }}</span> 
                        • Category: {{ $book->category->name ?? 'N/A' }}
                    </div>
                    @if($book->copies && $book->copies->count() > 0)
                        <div class="d-flex align-items-center gap-1 flex-wrap mt-1">
                            <small class="text-muted" style="font-size: 0.7rem;"><i class="bi bi-upc-scan text-primary me-1"></i>Copies:</small>
                            @foreach($book->copies as $cp)
                                @php $isCpMatch = $query && stripos($cp->copy_code, $query) !== false; @endphp
                                <span class="badge {{ $isCpMatch ? 'bg-success text-white' : 'bg-light text-dark border' }} font-monospace" style="font-size: 0.68rem;">
                                    {{ $cp->copy_code }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
                <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-primary rounded-pill px-3">View Details</a>
            </div>
        @empty
            <div class="text-center py-4 text-muted">No matching books found.</div>
        @endforelse
    </div>

    <!-- LOANS TAB -->
    <div class="tab-pane fade" id="tab-loans" role="tabpanel">
        @forelse($borrowings as $br)
            @php 
                $bUserStr = $br->user ? ($br->user->name . ' (' . ($br->user->member_id ?: 'MEM' . str_pad($br->user_id, 4, '0', STR_PAD_LEFT)) . ')') : 'Unknown User';
                $bBookTitle = $br->bookCopy->book->title ?? 'Library Book';
            @endphp
            <div class="result-card d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h6 class="fw-bold text-dark mb-1">{{ $bBookTitle }}</h6>
                    <div class="text-secondary small">
                        Member: <strong>{{ $bUserStr }}</strong> • Status: {{ ucfirst($br->status) }} • Due: {{ \Carbon\Carbon::parse($br->due_date)->format('M d, Y') }}
                    </div>
                </div>
                <a href="{{ route('circulation.index') }}" class="btn btn-sm btn-warning text-dark rounded-pill px-3">View Loan</a>
            </div>
        @empty
            <div class="text-center py-4 text-muted">No matching loans or circulation records found.</div>
        @endforelse
    </div>

    <!-- PAPERS TAB -->
    <div class="tab-pane fade" id="tab-papers" role="tabpanel">
        @forelse($papers as $paper)
            <div class="result-card d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h6 class="fw-bold text-dark mb-1">{{ $paper->title }}</h6>
                    <div class="text-secondary small">
                        Authors: {{ $paper->authors ?? 'N/A' }} • Department: {{ $paper->department ?? 'General' }}
                    </div>
                </div>
                <a href="{{ route('project.show', $paper->id) }}" class="btn btn-sm btn-info text-white rounded-pill px-3">View Project</a>
            </div>
        @empty
            <div class="text-center py-4 text-muted">No matching projects or reports found.</div>
        @endforelse
    </div>

    <!-- CATEGORIES TAB -->
    <div class="tab-pane fade" id="tab-categories" role="tabpanel">
        @forelse($categories as $cat)
            <div class="result-card d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h6 class="fw-bold text-dark mb-1">{{ $cat->name }}</h6>
                    <div class="text-secondary small">{{ $cat->description ?? 'Library Category' }}</div>
                </div>
                <a href="{{ route('books.index', ['category' => $cat->id]) }}" class="btn btn-sm btn-secondary rounded-pill px-3">Browse Books</a>
            </div>
        @empty
            <div class="text-center py-4 text-muted">No matching categories found.</div>
        @endforelse
    </div>
</div>
@endif
@endsection
