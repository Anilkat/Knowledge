@extends('layouts.app')
@section('title', 'Research Repository')

@section('content')
<style>
    /* Modern Research Repository Styles */
    .research-hero {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.12) 0%, rgba(6, 214, 160, 0.08) 50%, rgba(245, 158, 11, 0.06) 100%);
        border: 1px solid rgba(99, 102, 241, 0.2);
        border-radius: 20px;
        position: relative;
        overflow: hidden;
        backdrop-filter: blur(16px);
        box-shadow: 0 10px 30px -10px rgba(99, 102, 241, 0.1);
    }
    .research-hero::after {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 180px;
        height: 180px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.2) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .stat-pill {
        background: var(--bg-card, #ffffff);
        border: 1px solid var(--border-subtle, #e2e8f0);
        border-radius: 14px;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        transition: all 0.2s;
    }
    .stat-pill:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px -4px rgba(99, 102, 241, 0.1);
        border-color: rgba(99, 102, 241, 0.3);
    }

    .paper-card {
        background: var(--bg-card, #ffffff);
        border: 1px solid var(--border-subtle, #e2e8f0);
        border-radius: 18px;
        padding: 24px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .paper-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 28px -6px rgba(99, 102, 241, 0.12);
        border-color: rgba(99, 102, 241, 0.35);
    }

    .paper-type-badge {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 4px 10px;
        border-radius: 20px;
    }
    .type-thesis { background: rgba(99, 102, 241, 0.12); color: #4f46e5; border: 1px solid rgba(99, 102, 241, 0.25); }
    .type-dissertation { background: rgba(139, 92, 246, 0.12); color: #7c3aed; border: 1px solid rgba(139, 92, 246, 0.25); }
    .type-journal { background: rgba(16, 185, 129, 0.12); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.25); }
    .type-conference { background: rgba(245, 158, 11, 0.12); color: #d97706; border: 1px solid rgba(245, 158, 11, 0.25); }
    .type-report { background: rgba(6, 182, 212, 0.12); color: #0891b2; border: 1px solid rgba(6, 182, 212, 0.25); }

    .search-container {
        background: var(--bg-card, #ffffff);
        border: 1px solid var(--border-subtle, #e2e8f0);
        border-radius: 16px;
        padding: 6px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
    }
</style>

<!-- Hero Section -->
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="research-hero p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge bg-primary-subtle text-primary border rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                            <i class="bi bi-file-earmark-medical me-1"></i>Digital Academic Repository
                        </span>
                        <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1" style="font-size: 0.72rem;">
                            Open Access &amp; Peer-Reviewed
                        </span>
                    </div>
                    <h2 class="h3 fw-bold mb-1" style="color: var(--text-primary);">Research &amp; Project Repository</h2>
                    <p class="text-secondary mb-0 small">
                        Discover peer-reviewed publications, student theses, dissertations, conference proceedings, and AI-assisted literature.
                    </p>
                </div>
                <div>
                    @if(Auth::user()->hasRole(['admin', 'librarian', 'faculty']))
                        <a href="{{ route('research.create') }}" class="btn-primary-glow" style="text-decoration:none; display:inline-flex; align-items:center; gap:8px; border-radius:14px; padding: 12px 20px;">
                            <i class="bi bi-file-earmark-plus"></i> Publish Research Paper
                        </a>
                    @endif
                </div>
            </div>

            <!-- Search Form -->
            <form action="{{ route('research.index') }}" method="GET" class="row g-2 mt-2">
                <div class="col-lg-7 col-md-12">
                    <div class="input-group search-container">
                        <span class="input-group-text border-0 bg-transparent text-primary ps-3">
                            <i class="bi bi-search" style="font-size: 1.1rem;"></i>
                        </span>
                        <input type="text" name="search" value="{{ $query }}" class="form-control border-0 bg-transparent shadow-none" placeholder="Search by paper title, authors, domain, keywords, abstract..." style="font-size: 0.92rem; color: var(--text-primary);">
                        @if($query)
                            <a href="{{ route('research.index') }}" class="input-group-text border-0 bg-transparent text-muted" title="Clear Search">
                                <i class="bi bi-x-circle-fill"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="d-flex align-items-center justify-content-around h-100 search-container px-3">
                        <div class="form-check form-check-inline mb-0">
                            <input class="form-check-input" type="radio" name="type" id="typeKeyword" value="keyword" {{ $searchType !== 'semantic' ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold text-secondary" for="typeKeyword">Keyword</label>
                        </div>
                        <div class="form-check form-check-inline mb-0">
                            <input class="form-check-input" type="radio" name="type" id="typeSemantic" value="semantic" {{ $searchType === 'semantic' ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold text-primary d-inline-flex align-items-center gap-1" for="typeSemantic">
                                <i class="bi bi-stars text-success"></i> Semantic AI
                            </label>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 d-grid">
                    <button type="submit" class="btn-primary-glow" style="height: 100%; min-height: 48px; border-radius: 14px; font-weight: 600;">
                        Search Papers
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Metrics Bar -->
@php
    $totalDownloads = \App\Models\PaperDownload::count();
@endphp
<div class="row g-3 mb-4 animate-in">
    <div class="col-lg-3 col-md-6">
        <div class="stat-pill">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(99, 102, 241, 0.12); color: #4f46e5; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                <i class="bi bi-file-earmark-medical"></i>
            </div>
            <div>
                <div class="text-secondary small fw-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Indexed Papers</div>
                <div class="fw-bold text-dark fs-5" style="line-height: 1.1;">{{ number_format($totalIndexedPapers) }}</div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="stat-pill">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(16, 185, 129, 0.12); color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                <i class="bi bi-download"></i>
            </div>
            <div>
                <div class="text-secondary small fw-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Full-Text Downloads</div>
                <div class="fw-bold text-dark fs-5" style="line-height: 1.1;">{{ number_format($totalDownloads) }}</div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="stat-pill">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(245, 158, 11, 0.12); color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                <i class="bi bi-eye"></i>
            </div>
            <div>
                <div class="text-secondary small fw-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Article Views</div>
                <div class="fw-bold text-dark fs-5" style="line-height: 1.1;">{{ number_format($totalViews) }}</div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="stat-pill">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(6, 182, 212, 0.12); color: #0891b2; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                <i class="bi bi-building"></i>
            </div>
            <div>
                <div class="text-secondary small fw-bold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Departments</div>
                <div class="fw-bold text-dark fs-5" style="line-height: 1.1;">{{ $departmentsCount ?: 'All' }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Search Results Indicator -->
@if($query)
    <div class="row mb-4 animate-in">
        <div class="col-12">
            <div class="alert border-0 p-3 d-flex justify-content-between align-items-center flex-wrap gap-2" style="background: rgba(99, 102, 241, 0.08); border-left: 4px solid #4f46e5 !important; border-radius: 14px;">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-search text-primary"></i> 
                    <span>Found <strong>{{ $papers->total() }}</strong> research document(s) matching "<strong>{{ $query }}</strong>"</span>
                    <span class="badge bg-primary text-white rounded-pill ms-2" style="font-size: 0.72rem;">{{ strtoupper($searchType) }} SEARCH</span>
                </div>
                <a href="{{ route('research.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3" style="font-size: 0.78rem;">
                    <i class="bi bi-x-lg me-1"></i>Clear Filter
                </a>
            </div>
        </div>
    </div>
@endif

<!-- Papers Grid -->
<div class="row g-4 animate-in">
    @forelse($papers as $paper)
        @php
            $typeClass = 'type-' . strtolower($paper->paper_type ?? 'report');
        @endphp
        <div class="col-12">
            <div class="paper-card">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="paper-type-badge {{ $typeClass }}">{{ $paper->paper_type ?? 'Paper' }}</span>
                            <span class="text-muted" style="font-size: 0.75rem;">•</span>
                            <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.72rem;">
                                {{ $paper->department ? 'Dept. of ' . $paper->department : 'General' }}
                            </span>
                            <span class="text-muted" style="font-size: 0.75rem;">•</span>
                            <span class="badge bg-light text-muted border font-monospace" style="font-size: 0.72rem;">
                                <i class="bi bi-calendar3 me-1"></i>{{ $paper->publication_year }}
                            </span>
                        </div>

                        @if(isset($paper->search_score))
                            <span class="badge bg-success-subtle text-success border rounded-pill font-monospace" style="font-size: 0.75rem;">
                                <i class="bi bi-stars me-1"></i>{{ round($paper->search_score) }}% Semantic Match
                            </span>
                        @endif
                    </div>

                    <h5 class="fw-bold mb-2" style="font-size: 1.1rem; line-height: 1.35;">
                        <a href="{{ route('research.show', $paper->id) }}" class="text-dark text-decoration-none hover-primary">
                            {{ $paper->title }}
                        </a>
                    </h5>

                    <p class="text-secondary mb-2 small fw-semibold">
                        <i class="bi bi-person-fill text-muted me-1"></i>{{ $paper->authors }}
                        @if($paper->doi)
                            <span class="text-muted fw-normal ms-2">• DOI: <code class="text-primary">{{ $paper->doi }}</code></span>
                        @endif
                    </p>

                    <p class="text-muted mb-3" style="font-size: 0.86rem; line-height: 1.55; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $paper->abstract ?: 'No abstract registered for this manuscript.' }}
                    </p>

                    @if($paper->keywords)
                        <div class="d-flex align-items-center gap-1.5 flex-wrap mb-3">
                            <small class="text-muted me-1" style="font-size: 0.72rem;"><i class="bi bi-tags me-1"></i>Keywords:</small>
                            @foreach(explode(',', $paper->keywords) as $kw)
                                <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.68rem;">
                                    {{ trim($kw) }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-3 border-top" style="border-color: rgba(226, 232, 240, 0.8) !important;">
                    <div class="d-flex align-items-center gap-3">
                        <span class="text-muted small"><i class="bi bi-eye text-primary me-1"></i>{{ $paper->view_count }} views</span>
                        <span class="text-muted small"><i class="bi bi-download text-success me-1"></i>{{ $paper->download_count }} downloads</span>
                        <span class="text-muted small"><i class="bi bi-quote text-warning me-1"></i>{{ $paper->citation_count }} citations</span>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('research.show', $paper->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3" style="font-size: 0.8rem;">
                            View Manuscript <i class="bi bi-arrow-right"></i>
                        </a>
                        @if($paper->pdf_path)
                            <a href="{{ route('research.download', $paper->id) }}" class="btn btn-sm btn-success rounded-pill px-3 d-inline-flex align-items-center gap-1 text-white" style="font-size: 0.8rem;">
                                <i class="bi bi-file-pdf-fill"></i> Download PDF
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <div style="width: 80px; height: 80px; border-radius: 50%; background: rgba(99, 102, 241, 0.1); color: #4f46e5; display: inline-flex; align-items: center; justify-content: center; font-size: 2.5rem;" class="mb-3">
                <i class="bi bi-file-earmark-x"></i>
            </div>
            <h5 class="fw-bold text-dark">No Research Manuscripts Found</h5>
            <p class="text-muted small mb-3">Try adjusting your search criteria or switch to Semantic AI search.</p>
            <a href="{{ route('research.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-4">Browse All Papers</a>
        </div>
    @endforelse
</div>

<!-- Pagination Links -->
@if($papers->hasPages())
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4 pt-3 border-top" style="border-color: rgba(226, 232, 240, 0.8) !important;">
        <div class="text-secondary small">
            Showing <strong class="text-dark">{{ $papers->firstItem() ?? 0 }}</strong> to <strong class="text-dark">{{ $papers->lastItem() ?? 0 }}</strong> of <strong class="text-dark">{{ $papers->total() }}</strong> papers
        </div>
        <div>
            {{ $papers->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endif
@endsection
