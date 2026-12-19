@extends('layouts.app')
@section('title', 'Project Reports & Research')

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="glass-card">
            <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
                <h4 style="font-weight: 800; color: var(--text-primary); margin: 0;">
                    <i class="bi bi-folder2-open text-primary me-2"></i> Project Reports &amp; Research
                </h4>
                
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('student.research.index') }}" class="btn {{ $type == 'all' ? 'btn-primary-glow' : 'btn-outline-primary' }} btn-sm rounded-pill px-3">All</a>
                    <a href="{{ route('student.research.index', ['type' => 'Project Reports']) }}" class="btn {{ $type == 'Project Reports' ? 'btn-primary-glow' : 'btn-outline-primary' }} btn-sm rounded-pill px-3">Project Reports</a>
                    <a href="{{ route('student.research.index', ['type' => 'Thesis']) }}" class="btn {{ $type == 'Thesis' ? 'btn-primary-glow' : 'btn-outline-primary' }} btn-sm rounded-pill px-3">Thesis</a>
                    <a href="{{ route('student.research.index', ['type' => 'Journals']) }}" class="btn {{ $type == 'Journals' ? 'btn-primary-glow' : 'btn-outline-primary' }} btn-sm rounded-pill px-3">Journals</a>
                    <a href="{{ route('student.research.index', ['type' => 'Conference Papers']) }}" class="btn {{ $type == 'Conference Papers' ? 'btn-primary-glow' : 'btn-outline-primary' }} btn-sm rounded-pill px-3">Conference Papers</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    @forelse($papers as $paper)
        <div class="col-lg-6 col-xl-4 animate-in">
            <div class="glass-card h-100 hover-lift d-flex flex-column">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge" style="background: rgba(99, 102, 241, 0.15); color: var(--primary-light);">
                            {{ $paper->paper_type ?? 'Research Paper' }}
                        </span>
                        <div class="text-secondary small fw-bold">
                            {{ $paper->publication_year }}
                        </div>
                    </div>
                    
                    <h5 style="font-weight: 700; color: var(--text-primary); font-size: 1.15rem; line-height: 1.4;">
                        <a href="{{ route('student.research.show', $paper->id) }}" style="color: inherit; text-decoration: none;">
                            {{ $paper->title }}
                        </a>
                    </h5>
                    
                    <p class="text-muted small fw-bold mb-3"><i class="bi bi-people-fill me-1"></i> {{ $paper->authors }}</p>
                    
                    <p class="text-secondary small mb-4 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $paper->abstract }}
                    </p>
                    
                    <hr style="border-color: var(--border-subtle); margin: 0 0 15px 0;">
                    
                    <div class="d-flex justify-content-between align-items-center mt-auto text-muted small">
                        <div>
                            <span class="me-3" title="Views"><i class="bi bi-eye"></i> {{ $paper->view_count }}</span>
                            <span title="Downloads"><i class="bi bi-download"></i> {{ $paper->download_count }}</span>
                        </div>
                        <a href="{{ route('student.research.show', $paper->id) }}" class="btn btn-sm btn-ghost px-2 py-1">
                            Read More <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5 animate-in">
            <div class="glass-card p-5">
                <i class="bi bi-folder-x mb-3 d-block" style="font-size: 3rem; color: var(--text-muted);"></i>
                <h4 style="font-weight: 700; color: var(--text-primary);">No Project Reports Found</h4>
                <p class="text-muted">We couldn't find any projects matching the selected type.</p>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $papers->links('pagination::bootstrap-5') }}
</div>
@endsection
