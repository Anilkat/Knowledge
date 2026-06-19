@extends('layouts.app')
@section('title', 'Research Repository')

@section('content')
<!-- Search & Header Bar -->
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="glass-card">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <div>
                        <h4 style="font-weight: 800; margin: 0; color: var(--text-primary);"><i class="bi bi-file-earmark-medical"></i> Research Repository</h4>
                        <p class="text-secondary mb-0" style="font-size: 0.88rem;">Search academic theses, dissertations, and journal proceedings.</p>
                    </div>
                    <div>
                        @if(Auth::user()->hasRole(['admin', 'librarian', 'faculty']))
                            <a href="{{ route('research.create') }}" class="btn-primary-glow" style="text-decoration:none; display:inline-flex; align-items:center; gap:8px;">
                                <i class="bi bi-file-earmark-plus"></i> Upload Paper
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Search Form -->
                <form action="{{ route('research.index') }}" method="GET" class="row g-3">
                    <div class="col-lg-7 col-md-12">
                        <div class="search-wrapper">
                            <i class="bi bi-search"></i>
                            <input type="text" name="search" value="{{ $query }}" placeholder="Type keywords, authors, domains, abstract concepts..." required>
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
                    Found <strong>{{ $papers->count() }}</strong> research papers matching "<strong>{{ $query }}</strong>" 
                    using <span class="badge" style="background: rgba(99, 102, 241, 0.15); color: var(--primary-light);">{{ strtoupper($searchType) }} Search</span>
                </div>
                <a href="{{ route('research.index') }}" style="font-size: 0.85rem; color: var(--text-secondary); text-decoration: none;"><i class="bi bi-x-circle"></i> Clear Search</a>
            </div>
        </div>
    </div>
@endif

<!-- Papers Grid -->
<div class="row g-4 animate-in">
    @forelse($papers as $paper)
        <div class="col-12">
            <div class="glass-card" style="position: relative;">
                @if(isset($paper->search_score))
                    <div style="position: absolute; top: 16px; right: 16px;">
                        <span class="badge" style="background: rgba(6, 214, 160, 0.18); color: var(--accent); border: 1px solid rgba(6,214,160,0.3); font-size: 0.72rem;">
                            <i class="bi bi-stars"></i> {{ round($paper->search_score) }}% Match
                        </span>
                    </div>
                @endif

                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge" style="background: rgba(245, 158, 11, 0.15); color: var(--warning); font-size: 0.72rem; text-transform: uppercase;">{{ $paper->paper_type }}</span>
                        <span class="text-muted" style="font-size: 0.78rem;">•</span>
                        <span class="text-secondary" style="font-size: 0.78rem;">Department of {{ $paper->department }}</span>
                        <span class="text-muted" style="font-size: 0.78rem;">•</span>
                        <span class="text-secondary" style="font-size: 0.78rem;">{{ $paper->publication_year }}</span>
                    </div>

                    <h5 style="font-weight: 800; font-size: 1.05rem; margin-bottom: 6px;">
                        <a href="{{ route('research.show', $paper->id) }}" style="color: var(--text-primary); text-decoration: none;" class="hover-primary">
                            {{ $paper->title }}
                        </a>
                    </h5>

                    <p class="text-secondary mb-3" style="font-size: 0.82rem; font-weight: 500;">By {{ $paper->authors }}</p>

                    <p class="text-muted" style="font-size: 0.85rem; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; margin-bottom: 16px;">
                        {{ $paper->abstract }}
                    </p>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                        <!-- Analytics counters -->
                        <div class="d-flex gap-4">
                            <span class="text-muted" style="font-size: 0.78rem;"><i class="bi bi-eye"></i> {{ $paper->view_count }} Views</span>
                            <span class="text-muted" style="font-size: 0.78rem;"><i class="bi bi-download"></i> {{ $paper->download_count }} Downloads</span>
                            <span class="text-muted" style="font-size: 0.78rem;"><i class="bi bi-quote"></i> {{ $paper->citation_count }} Citations</span>
                        </div>

                        <div>
                            <a href="{{ route('research.show', $paper->id) }}" class="btn btn-sm btn-ghost" style="font-size: 0.78rem; padding: 6px 14px;">
                                View Abstract
                            </a>
                            @if($paper->pdf_path)
                                <a href="{{ route('research.download', $paper->id) }}" class="btn btn-sm btn-primary-glow ms-1" style="font-size: 0.78rem; padding: 6px 14px;">
                                    <i class="bi bi-file-pdf"></i> Download PDF
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-file-earmark-x" style="font-size: 3rem; color: var(--text-muted);"></i>
            <h5 class="mt-3" style="color: var(--text-primary);">No Papers Found</h5>
            <p class="text-muted">No academic papers match your current filters.</p>
        </div>
    @endforelse
</div>
@endsection
