@extends('layouts.app')
@section('title', 'Student Dashboard')

@section('content')
<!-- Header & Welcome Banner -->
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="glass-card" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(6, 214, 160, 0.1)); border-color: rgba(99, 102, 241, 0.25);">
            <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h2 class="h4 mb-1" style="font-weight: 800; color: var(--text-primary);">Welcome back, {{ Auth::user()->name }}! 👋</h2>
                    <p class="text-secondary mb-0" style="font-size: 0.9rem;">
                        {{ Auth::user()->student ? Auth::user()->student->department . ' Student (Semester ' . Auth::user()->student->semester . ')' : (Auth::user()->faculty ? Auth::user()->faculty->designation . ' - ' . Auth::user()->faculty->department : 'Guest Profile') }}
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('books.index') }}" class="btn-primary-glow" style="text-decoration:none; display:inline-flex; align-items:center; gap:8px;">
                        <i class="bi bi-search"></i> Search Catalog
                    </a>
                    <a href="{{ route('chatbot.index') }}" class="btn-accent-glow" style="text-decoration:none; display:inline-flex; align-items:center; gap:8px;">
                        <i class="bi bi-robot"></i> Ask Library AI
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Counter Rows -->
<div class="row g-4 mb-4">
    <div class="col-lg-4 col-md-6 animate-in">
        <div class="glass-card stat-card primary">
            <div class="card-body">
                <div class="stat-icon primary"><i class="bi bi-journal-check"></i></div>
                <div class="stat-value">{{ $activeLoans->count() }}</div>
                <div class="stat-label">Active Book Loans</div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 animate-in">
        <div class="glass-card stat-card danger">
            <div class="card-body">
                <div class="stat-icon danger"><i class="bi bi-calendar-x"></i></div>
                <div class="stat-value">{{ $overdueLoans->count() }}</div>
                <div class="stat-label">Overdue Materials</div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-12 animate-in">
        <div class="glass-card stat-card accent">
            <div class="card-body">
                <div class="stat-icon accent"><i class="bi bi-cash-stack"></i></div>
                <div class="stat-value">Rs.{{ number_format($unpaidFines, 2) }}</div>
                <div class="stat-label">Outstanding Fines</div>
            </div>
        </div>
    </div>
</div>

<!-- Main Section: Recommendations and Reading Analytics -->
<div class="row g-4 mb-4">
    <!-- AI Books Recommendation -->
    <div class="col-xl-6 col-lg-12 animate-in">
        <div class="glass-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 style="font-weight: 800; margin: 0; color: var(--text-primary);">
                        <i class="bi bi-stars" style="color: var(--accent);"></i> AI Recommended Books
                    </h5>
                    <span class="badge" style="background: rgba(6, 214, 160, 0.15); color: var(--accent); font-size: 0.72rem; letter-spacing: 0.5px; text-transform: uppercase;">Hybrid Model</span>
                </div>

                <div class="row g-3" id="recommended-books-container">
                    @if($recommendedBooks && count($recommendedBooks) > 0)
                        @foreach($recommendedBooks as $rec)
                            <div class="col-12">
                                <div class="glass-card p-3" style="background: rgba(255,255,255,0.02); transition: all 0.2s; border-color: rgba(255,255,255,0.05);">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div>
                                            <h6 class="mb-1" style="font-weight: 700; font-size: 0.92rem;">
                                                <a href="{{ route('books.show', $rec['book_id']) }}" style="color: var(--text-primary); text-decoration: none;" class="hover-primary">
                                                    {{ $rec['title'] }}
                                                </a>
                                            </h6>
                                            <p class="text-secondary mb-2" style="font-size: 0.8rem; font-weight: 500;">by {{ $rec['author'] }}</p>
                                            <small class="text-muted d-block" style="font-size: 0.75rem;">
                                                <i class="bi bi-info-circle-fill" style="color: var(--primary-light);"></i> {{ $rec['explanation'] }}
                                            </small>
                                        </div>
                                        <span class="badge" style="background: rgba(99, 102, 241, 0.15); color: var(--primary-light); font-size: 0.78rem;">
                                            {{ $rec['score'] }}% Match
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-12">
                            <div class="text-center py-4" id="books-loading">
                                <div class="spinner-border spinner-border-sm text-primary mb-2" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="text-muted mb-0 small">Generating personalized book recommendations...</p>
                            </div>
                            <div class="col-12 text-center py-4" id="books-empty" style="display: none;">
                                <i class="bi bi-journals mb-2" style="font-size: 2rem; color: var(--text-muted);"></i>
                                <p class="text-muted mb-0">Browse and borrow books to unlock personalized recommendations!</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Reading Analytics -->
    <div class="col-xl-6 col-lg-12 animate-in">
        <div class="glass-card h-100">
            <div class="card-body d-flex flex-column">
                <h5 style="font-weight: 800; margin-bottom: 24px; color: var(--text-primary);">
                    <i class="bi bi-pie-chart-fill" style="color: var(--primary-light);"></i> Subject Reading Analytics
                </h5>
                @if($readingAnalytics->isNotEmpty())
                    <div class="flex-grow-1 d-flex align-items-center justify-content-center" style="position: relative; min-height: 240px;">
                        <canvas id="readingChart" style="max-height: 240px; max-width: 240px;"></canvas>
                    </div>
                @else
                    <div class="flex-grow-1 d-flex flex-column align-items-center justify-content-center text-center py-5">
                        <i class="bi bi-graph-up-arrow mb-2" style="font-size: 2.2rem; color: var(--text-muted);"></i>
                        <p class="text-muted mb-0">Your reading charts will appear here after your first book borrowing.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Third Section: Borrowing logs and Research recommendations -->
<div class="row g-4">
    <!-- Active and Borrowing History -->
    <div class="col-lg-8 animate-in">
        <div class="glass-card h-100">
            <div class="card-body">
                <h5 style="font-weight: 800; margin-bottom: 20px; color: var(--text-primary);">
                    <i class="bi bi-clock-history"></i> My Book Circulation History
                </h5>
                
                <div class="table-responsive">
                    <table class="table-modern w-100">
                        <thead>
                            <tr>
                                <th>Book Title</th>
                                <th>Issue Date</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($borrowings as $borrow)
                                <tr>
                                    <td>
                                        <div style="font-weight: 600; font-size: 0.88rem; color: var(--text-primary);">
                                            {{ $borrow->bookCopy->book->title ?? 'Deleted Book' }}
                                        </div>
                                        <small class="text-muted" style="font-size: 0.72rem;">Code: {{ $borrow->bookCopy->copy_code }}</small>
                                    </td>
                                    <td style="font-size: 0.85rem; color: var(--text-secondary);">{{ $borrow->issue_date }}</td>
                                    <td style="font-size: 0.85rem; color: var(--text-secondary);">{{ $borrow->due_date }}</td>
                                    <td>
                                        <span class="badge-status badge-{{ $borrow->status }}">{{ $borrow->status }}</span>
                                    </td>
                                    <td>
                                        @if($borrow->status === 'issued')
                                            <form method="POST" action="{{ route('circulation.renew') }}" style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="borrowing_id" value="{{ $borrow->id }}">
                                                <button type="submit" class="btn btn-sm btn-ghost px-2 py-1" style="font-size: 0.75rem;">
                                                    <i class="bi bi-arrow-repeat"></i> Renew
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted" style="font-size: 0.8rem;">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="bi bi-journal-x mb-2" style="font-size: 1.8rem;"></i>
                                        <div>No library borrow history found.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recommended Research Papers -->
    <div class="col-lg-4 animate-in">
        <div class="glass-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 style="font-weight: 800; margin: 0; color: var(--text-primary);">
                        <i class="bi bi-file-earmark-text-fill" style="color: var(--warning);"></i> Research for You
                    </h5>
                </div>
                <div class="row g-3" id="recommended-papers-container">
                    @if($recommendedPapers && count($recommendedPapers) > 0)
                        @foreach($recommendedPapers as $paper)
                            <div class="col-12">
                                <div class="p-3 rounded-3" style="background: var(--bg-glass); border: 1px solid var(--border-subtle);">
                                    <h6 class="mb-1" style="font-weight: 700; font-size: 0.86rem; line-height: 1.4;">
                                        <a href="{{ route('research.show', $paper['paper_id']) }}" style="color: var(--text-primary); text-decoration: none;" class="hover-primary">
                                            {{ $paper['title'] }}
                                        </a>
                                    </h6>
                                    <p class="text-muted mb-2" style="font-size: 0.75rem;">by {{ mb_strimwidth($paper['authors'], 0, 50, '…') }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted" style="font-size: 0.7rem;"><i class="bi bi-tag"></i> {{ $paper['explanation'] }}</small>
                                        <span class="badge" style="background: rgba(245, 158, 11, 0.12); color: var(--warning); font-size: 0.72rem;">
                                            {{ $paper['score'] }}%
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-12">
                            <div class="text-center py-4" id="papers-loading">
                                <div class="spinner-border spinner-border-sm text-primary mb-2" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="text-muted mb-0 small">Generating personalized research recommendations...</p>
                            </div>
                            <div class="col-12 text-center py-4" id="papers-empty" style="display: none;">
                                <i class="bi bi-file-earmark-lock2 mb-2" style="font-size: 1.8rem; color: var(--text-muted);"></i>
                                <p class="text-muted mb-0">No customized research recommendations at this time.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@if($readingAnalytics->isNotEmpty())
<script>
    const ctx = document.getElementById('readingChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($readingAnalytics->pluck('name')) !!},
            datasets: [{
                data: {!! json_encode($readingAnalytics->pluck('count')) !!},
                backgroundColor: ['#6366f1', '#06d6a0', '#f59e0b', '#ef4444', '#3b82f6', '#8b5cf6', '#ec4899', '#14b8a6'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#94a3b8',
                        boxWidth: 10,
                        padding: 10,
                        font: {
                            size: 11,
                            family: "'Inter', sans-serif"
                        }
                    }
                }
            },
            cutout: '70%'
        }
    });
</script>
@endif

<script>
    // Poll for async recommendations
    const pollRecommendations = () => {
        const pollInterval = setInterval(async () => {
            try {
                // Fetch book recommendations
                const booksResponse = await fetch('/api/recommendations/books', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'Authorization': 'Bearer ' + document.querySelector('meta[name="csrf-token"]')?.content
                    }
                });

                if (booksResponse.ok) {
                    const booksData = await booksResponse.json();
                    if (booksData.is_ready && booksData.recommendations.length > 0) {
                        renderBookRecommendations(booksData.recommendations);
                    }
                }

                // Fetch paper recommendations
                const papersResponse = await fetch('/api/recommendations/papers', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'Authorization': 'Bearer ' + document.querySelector('meta[name="csrf-token"]')?.content
                    }
                });

                if (papersResponse.ok) {
                    const papersData = await papersResponse.json();
                    if (papersData.is_ready && papersData.recommendations.length > 0) {
                        renderPaperRecommendations(papersData.recommendations);
                        clearInterval(pollInterval); // Stop polling once both are ready
                    }
                }
            } catch (error) {
                console.error('Error fetching recommendations:', error);
            }
        }, 3000); // Poll every 3 seconds

        // Stop polling after 2 minutes
        setTimeout(() => clearInterval(pollInterval), 120000);
    };

    const renderBookRecommendations = (books) => {
        const container = document.getElementById('recommended-books-container');
        if (!container || container.children.length > 1) return; // Already rendered

        let html = '';
        books.forEach(rec => {
            html += `
                <div class="col-12">
                    <div class="glass-card p-3" style="background: rgba(255,255,255,0.02); transition: all 0.2s; border-color: rgba(255,255,255,0.05);">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <h6 class="mb-1" style="font-weight: 700; font-size: 0.92rem;">
                                    <a href="/books/${rec.book_id}" style="color: var(--text-primary); text-decoration: none;" class="hover-primary">
                                        ${rec.title}
                                    </a>
                                </h6>
                                <p class="text-secondary mb-2" style="font-size: 0.8rem; font-weight: 500;">by ${rec.author}</p>
                                <small class="text-muted d-block" style="font-size: 0.75rem;">
                                    <i class="bi bi-info-circle-fill" style="color: var(--primary-light);"></i> ${rec.explanation}
                                </small>
                            </div>
                            <span class="badge" style="background: rgba(99, 102, 241, 0.15); color: var(--primary-light); font-size: 0.78rem;">
                                ${rec.score}% Match
                            </span>
                        </div>
                    </div>
                </div>
            `;
        });

        if (html) {
            container.innerHTML = html;
            document.getElementById('books-loading')?.style?.setProperty('display', 'none');
        }
    };

    const renderPaperRecommendations = (papers) => {
        const container = document.getElementById('recommended-papers-container');
        if (!container || container.children.length > 1) return; // Already rendered

        let html = '';
        papers.forEach(paper => {
            const authorsPreview = paper.authors ? paper.authors.substring(0, 50) + '…' : 'Unknown';
            html += `
                <div class="col-12">
                    <div class="p-3 rounded-3" style="background: var(--bg-glass); border: 1px solid var(--border-subtle);">
                        <h6 class="mb-1" style="font-weight: 700; font-size: 0.86rem; line-height: 1.4;">
                            <a href="/research/${paper.paper_id}" style="color: var(--text-primary); text-decoration: none;" class="hover-primary">
                                ${paper.title}
                            </a>
                        </h6>
                        <p class="text-muted mb-2" style="font-size: 0.75rem;">by ${authorsPreview}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted" style="font-size: 0.7rem;"><i class="bi bi-tag"></i> ${paper.explanation}</small>
                            <span class="badge" style="background: rgba(245, 158, 11, 0.12); color: var(--warning); font-size: 0.72rem;">
                                ${paper.score}%
                            </span>
                        </div>
                    </div>
                </div>
            `;
        });

        if (html) {
            container.innerHTML = html;
            document.getElementById('papers-loading')?.style?.setProperty('display', 'none');
        }
    };

    // Start polling on page load
    document.addEventListener('DOMContentLoaded', () => {
        // Only poll if recommendations are empty
        const booksContainer = document.getElementById('recommended-books-container');
        const papersContainer = document.getElementById('recommended-papers-container');
        
        if ((booksContainer?.children.length === 1 && booksContainer?.children[0]?.id === 'books-loading') ||
            (papersContainer?.children.length === 1 && papersContainer?.children[0]?.id === 'papers-loading')) {
            pollRecommendations();
        }
    });
</script>
@endsection
