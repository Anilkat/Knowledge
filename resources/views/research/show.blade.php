@extends('layouts.app')
@section('title', $researchPaper->title)

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12">
        <a href="{{ route('research.index') }}" class="btn-ghost text-decoration-none" style="display:inline-flex; align-items:center; gap:8px;">
            <i class="bi bi-arrow-left"></i> Back to Repository
        </a>
    </div>
</div>

<div class="row g-4 animate-in">
    <!-- Main Abstract details -->
    <div class="col-lg-8">
        <div class="glass-card mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge" style="background: rgba(245,158,11,0.15); color: var(--warning); font-size: 0.72rem; text-transform: uppercase;">{{ $researchPaper->paper_type }}</span>
                    <span class="text-muted" style="font-size: 0.8rem;">•</span>
                    <span class="text-secondary" style="font-size: 0.8rem;">Published: {{ $researchPaper->publication_year }}</span>
                </div>

                <h3 style="font-weight: 850; line-height: 1.3; color: var(--text-primary); margin-bottom: 8px;">{{ $researchPaper->title }}</h3>
                <p class="text-secondary mb-4" style="font-size: 0.95rem; font-weight: 600;">By {{ $researchPaper->authors }}</p>

                <div class="mb-4">
                    <h5 style="font-weight: 800; color: var(--text-primary); margin-bottom: 12px; border-bottom: 1px solid var(--border-subtle); padding-bottom: 8px;">Abstract</h5>
                    <p class="text-secondary" style="font-size: 0.9rem; line-height: 1.7; text-align: justify;">
                        {{ $researchPaper->abstract ?: 'No abstract registered for this research paper.' }}
                    </p>
                </div>

                @if($researchPaper->keywords)
                    <div>
                        <h6 style="font-weight: 800; color: var(--text-primary); margin-bottom: 8px;">Keywords</h6>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach(explode(',', $researchPaper->keywords) as $keyword)
                                <span class="badge" style="background: rgba(255,255,255,0.03); color: var(--text-secondary); border: 1px solid var(--border-subtle); font-size: 0.75rem; font-weight: 500; padding: 6px 12px;">
                                    {{ trim($keyword) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Sidebar Metadata & Download -->
    <div class="col-lg-4">
        <!-- Metrics -->
        <div class="glass-card mb-4">
            <div class="card-body p-4">
                <h5 style="font-weight: 800; margin-bottom: 20px; color: var(--text-primary);">Metrics & Citations</h5>
                <div class="row text-center g-3">
                    <div class="col-4">
                        <div class="p-2 rounded-3" style="background: var(--bg-glass); border: 1px solid var(--border-subtle);">
                            <div style="font-size: 1.4rem; font-weight: 800; color: var(--text-primary);">{{ $researchPaper->view_count }}</div>
                            <small class="text-muted" style="font-size: 0.68rem; text-transform: uppercase;">Views</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded-3" style="background: var(--bg-glass); border: 1px solid var(--border-subtle);">
                            <div style="font-size: 1.4rem; font-weight: 800; color: var(--primary-light);">{{ $researchPaper->download_count }}</div>
                            <small class="text-muted" style="font-size: 0.68rem; text-transform: uppercase;">Downloads</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded-3" style="background: var(--bg-glass); border: 1px solid var(--border-subtle);">
                            <div style="font-size: 1.4rem; font-weight: 800; color: var(--accent);">{{ $researchPaper->citation_count }}</div>
                            <small class="text-muted" style="font-size: 0.68rem; text-transform: uppercase;">Citations</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Download Details -->
        <div class="glass-card mb-4">
            <div class="card-body p-4 text-center">
                <h6 style="font-weight: 800; text-align: left; margin-bottom: 16px; color: var(--text-primary);">Document Access</h6>
                <div class="p-3 mb-3 rounded-3 text-start" style="background: var(--bg-glass); border: 1px solid var(--border-subtle);">
                    <small class="text-muted d-block" style="font-size: 0.72rem;">Digital Object Identifier (DOI)</small>
                    <span style="font-size: 0.82rem; font-weight: 600; color: var(--text-secondary);">{{ $researchPaper->doi ?: 'N/A' }}</span>
                </div>

                @if($researchPaper->pdf_path)
                    <a href="{{ route('research.download', $researchPaper->id) }}" class="btn-primary-glow w-100 d-flex align-items-center justify-content-center gap-2 py-2">
                        <i class="bi bi-file-pdf" style="font-size: 1.2rem;"></i> Download Full Paper
                    </a>
                @else
                    <button class="btn btn-ghost w-100" disabled>
                        <i class="bi bi-file-earmark-lock"></i> PDF Attachment Missing
                    </button>
                    <small class="text-muted mt-2 d-block" style="font-size: 0.75rem;">This entry does not have a downloadable file attached.</small>
                @endif
            </div>
        </div>

        <!-- Department Metadata -->
        <div class="glass-card">
            <div class="card-body p-4">
                <h6 style="font-weight: 800; margin-bottom: 16px; color: var(--text-primary);">Academic Info</h6>
                <div class="d-flex flex-column gap-2">
                    <div class="d-flex justify-content-between">
                        <span class="text-secondary" style="font-size: 0.85rem;">Division:</span>
                        <span style="font-weight:600; font-size:0.85rem; color: var(--text-primary);">Department of {{ $researchPaper->department }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-secondary" style="font-size: 0.85rem;">Document Type:</span>
                        <span style="font-weight:600; font-size:0.85rem; text-transform: capitalize; color: var(--text-primary);">{{ $researchPaper->paper_type }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
