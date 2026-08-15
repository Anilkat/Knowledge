@extends('layouts.app')
@section('title', 'Study Resources')

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="glass-card">
            <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
                <h4 style="font-weight: 800; color: var(--text-primary); margin: 0;">
                    <i class="bi bi-journals text-primary me-2"></i> Study Resources
                </h4>
                
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('student.study-resources.index') }}" class="btn {{ $type == 'all' ? 'btn-primary-glow' : 'btn-outline-primary' }} btn-sm rounded-pill px-3">All</a>
                    <a href="{{ route('student.study-resources.index', ['type' => 'Notes']) }}" class="btn {{ $type == 'Notes' ? 'btn-primary-glow' : 'btn-outline-primary' }} btn-sm rounded-pill px-3">Notes</a>
                    <a href="{{ route('student.study-resources.index', ['type' => 'Lab Manuals']) }}" class="btn {{ $type == 'Lab Manuals' ? 'btn-primary-glow' : 'btn-outline-primary' }} btn-sm rounded-pill px-3">Lab Manuals</a>
                    <a href="{{ route('student.study-resources.index', ['type' => 'Previous Questions']) }}" class="btn {{ $type == 'Previous Questions' ? 'btn-primary-glow' : 'btn-outline-primary' }} btn-sm rounded-pill px-3">Questions</a>
                    <a href="{{ route('student.study-resources.index', ['type' => 'Videos']) }}" class="btn {{ $type == 'Videos' ? 'btn-primary-glow' : 'btn-outline-primary' }} btn-sm rounded-pill px-3">Videos</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    @forelse($resources as $resource)
        <div class="col-lg-4 col-md-6 animate-in">
            <div class="glass-card h-100 hover-lift">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge" style="background: rgba(99, 102, 241, 0.15); color: var(--primary-light);">
                            {{ $resource->type }}
                        </span>
                        @if($resource->file_type == 'pdf')
                            <i class="bi bi-file-earmark-pdf-fill text-danger fs-5"></i>
                        @elseif(in_array($resource->file_type, ['mp4', 'mkv', 'webm']))
                            <i class="bi bi-file-play-fill text-info fs-5"></i>
                        @else
                            <i class="bi bi-file-earmark-text-fill text-primary fs-5"></i>
                        @endif
                    </div>
                    
                    <h5 style="font-weight: 700; color: var(--text-primary); font-size: 1.1rem; line-height: 1.4;">
                        <a href="{{ route('student.study-resources.show', $resource->id) }}" style="color: inherit; text-decoration: none;">
                            {{ $resource->title }}
                        </a>
                    </h5>
                    
                    <p class="text-secondary small mt-2 mb-4 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $resource->description }}
                    </p>
                    
                    <hr style="border-color: var(--border-subtle); margin: 0 0 15px 0;">
                    
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <small class="text-muted"><i class="bi bi-person me-1"></i> {{ $resource->uploader->name ?? 'Faculty' }}</small>
                        <a href="{{ route('student.study-resources.show', $resource->id) }}" class="btn btn-sm btn-ghost px-2 py-1">
                            <i class="bi bi-arrow-right"></i> View
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5 animate-in">
            <div class="glass-card p-5">
                <i class="bi bi-folder-x mb-3 d-block" style="font-size: 3rem; color: var(--text-muted);"></i>
                <h4 style="font-weight: 700; color: var(--text-primary);">No Resources Found</h4>
                <p class="text-muted">There are no study resources matching this category for your department yet.</p>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $resources->links('pagination::bootstrap-5') }}
</div>
@endsection
