@extends('layouts.app')
@section('title', $researchPaper->title . ' — Project Details')

@section('content')
<style>
    .research-detail-card {
        background: var(--bg-card, #ffffff);
        border: 1px solid var(--border-subtle, #e2e8f0);
        border-radius: 20px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.03);
    }
</style>

<div class="row mb-3 animate-in">
    <div class="col-12 d-flex align-items-center justify-content-between">
        <a href="{{ route('project.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Project Repository
        </a>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('project.edit', $researchPaper->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 d-inline-flex align-items-center gap-1">
                <i class="bi bi-pencil-square"></i> Edit
            </a>
            <form action="{{ route('project.destroy', $researchPaper->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this project report? This cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 d-inline-flex align-items-center gap-1">
                    <i class="bi bi-trash3"></i> Delete
                </button>
            </form>
        </div>
    </div>
</div>

<div class="row g-4 animate-in">
    <!-- Main Abstract details -->
    <div class="col-lg-8">
        <div class="research-detail-card p-4 mb-4">
            <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
                @php
                    $pType = strtolower($researchPaper->paper_type ?? 'project');
                    $displayType = match($pType) {
                        'project', 'report' => 'Project Report',
                        'thesis' => 'Academic Thesis',
                        'dissertation' => 'PhD Dissertation',
                        'journal' => 'Journal Paper',
                        'conference' => 'Conference Paper',
                        default => ucfirst($pType),
                    };
                @endphp
                <span class="badge bg-primary-subtle text-primary border rounded-pill px-3 py-1 font-monospace" style="font-size: 0.75rem;">
                    {{ $displayType }}
                </span>
                <span class="text-muted">•</span>
                <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.72rem;">
                    <i class="bi bi-building me-1"></i>Dept. of {{ $researchPaper->department }}
                </span>
                @if(!empty($researchPaper->program))
                    <span class="text-muted">•</span>
                    <span class="badge bg-indigo-subtle border font-monospace" style="font-size: 0.72rem; background: rgba(99, 102, 241, 0.1); color: #4f46e5; border-color: rgba(99, 102, 241, 0.25) !important;">
                        <i class="bi bi-mortarboard-fill me-1"></i>{{ $researchPaper->program }}
                    </span>
                @endif
                <span class="text-muted">•</span>
                <span class="badge bg-light text-muted border font-monospace" style="font-size: 0.72rem;">
                    <i class="bi bi-calendar3 me-1"></i>Published {{ $researchPaper->publication_year }}
                </span>
            </div>

            <h2 class="h3 fw-bold text-dark mb-2" style="line-height: 1.35;">{{ $researchPaper->title }}</h2>
            <p class="text-secondary mb-4 small fw-semibold">
                <i class="bi bi-people-fill text-muted me-1"></i>Authors / Team: <strong class="text-dark">{{ $researchPaper->authors }}</strong>
            </p>

            <div class="p-4 rounded-3 mb-4" style="background: rgba(241, 245, 249, 0.5); border: 1px solid rgba(226, 232, 240, 0.7);">
                <h6 class="fw-bold text-dark mb-2 d-flex align-items-center gap-2">
                    <i class="bi bi-card-text text-primary"></i> Project Abstract &amp; Executive Summary
                </h6>
                <p class="text-secondary mb-0 small" style="line-height: 1.75; text-align: justify;">
                    {{ $researchPaper->abstract ?: 'No abstract or summary registered for this project report.' }}
                </p>
            </div>

            @if($researchPaper->keywords)
                <div>
                    <h6 class="fw-bold text-dark mb-2 small text-uppercase" style="letter-spacing: 0.5px;">Indexed Keywords</h6>
                    <div class="d-flex flex-wrap gap-1.5">
                        @foreach(explode(',', $researchPaper->keywords) as $keyword)
                            <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.72rem; padding: 6px 12px;">
                                {{ trim($keyword) }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Right Sidebar Metadata & Download -->
    <div class="col-lg-4">
        <!-- Metrics -->
        <div class="research-detail-card p-4 mb-4">
            <h6 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-graph-up-arrow text-success"></i> Project Readership Metrics
            </h6>
            <div class="row text-center g-2">
                <div class="col-4">
                    <div class="p-2.5 rounded-3" style="background: rgba(99, 102, 241, 0.08); border: 1px solid rgba(99, 102, 241, 0.2);">
                        <div class="fw-bold text-primary fs-5">{{ $researchPaper->view_count }}</div>
                        <small class="text-muted" style="font-size: 0.68rem; text-transform: uppercase;">Views</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-2.5 rounded-3" style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.2);">
                        <div class="fw-bold text-success fs-5">{{ $researchPaper->download_count }}</div>
                        <small class="text-muted" style="font-size: 0.68rem; text-transform: uppercase;">Downloads</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-2.5 rounded-3" style="background: rgba(245, 158, 11, 0.08); border: 1px solid rgba(245, 158, 11, 0.2);">
                        <div class="fw-bold text-warning text-dark fs-5">{{ $researchPaper->citation_count }}</div>
                        <small class="text-muted" style="font-size: 0.68rem; text-transform: uppercase;">Citations</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Full Document Access -->
        <div class="research-detail-card p-4 mb-4 text-center">
            <h6 class="fw-bold text-dark text-start mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-pdf-fill text-danger"></i> Project Document Access
            </h6>
            
            <div class="p-3 mb-3 rounded-3 text-start" style="background: rgba(241, 245, 249, 0.5); border: 1px solid rgba(226, 232, 240, 0.7);">
                <small class="text-muted d-block" style="font-size: 0.72rem;">Project Reference / DOI</small>
                <code class="text-primary fw-semibold" style="font-size: 0.8rem;">{{ $researchPaper->doi ?: 'Reference Not Registered' }}</code>
            </div>

            @if($researchPaper->pdf_path)
                <a href="{{ route('project.download', $researchPaper->id) }}" class="btn btn-primary-glow w-100 d-flex align-items-center justify-content-center gap-2 py-2.5" style="border-radius: 12px; font-weight: 600;">
                    <i class="bi bi-file-pdf-fill fs-5"></i> Download Full Project PDF
                </a>
            @else
                <button class="btn btn-light border text-muted w-100 py-2" disabled style="border-radius: 12px;">
                    <i class="bi bi-file-earmark-lock"></i> PDF File Unavailable
                </button>
                <small class="text-muted mt-2 d-block" style="font-size: 0.72rem;">No electronic PDF attached to this entry.</small>
            @endif
        </div>

        <!-- Academic Info -->
        <div class="research-detail-card p-4">
            <h6 class="fw-bold text-dark mb-3">Project Classification</h6>
            <div class="d-flex flex-column gap-2 small">
                <div class="d-flex justify-content-between">
                    <span class="text-secondary">Department:</span>
                    <strong class="text-dark">{{ $researchPaper->department }}</strong>
                </div>
                @if(!empty($researchPaper->program))
                <div class="d-flex justify-content-between">
                    <span class="text-secondary">Program:</span>
                    <strong class="text-primary">{{ $researchPaper->program }}</strong>
                </div>
                @endif
                <div class="d-flex justify-content-between">
                    <span class="text-secondary">Type:</span>
                    <strong class="text-dark text-capitalize">{{ $displayType }}</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-secondary">Year:</span>
                    <strong class="text-dark">{{ $researchPaper->publication_year }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
