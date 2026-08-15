@extends('layouts.app')
@section('title', 'Learning Resources')

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <h2 class="h4 mb-0" style="font-weight: 800; color: var(--text-primary);">
            <i class="bi bi-folder2-open text-primary"></i> {{ $type }}
        </h2>
        <a href="{{ route('staff.resources.create') }}" class="btn btn-primary-glow">
            <i class="bi bi-cloud-upload"></i> Upload New Resource
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert" style="background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2); color: #10b981;">
    <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row g-4">
    @forelse($resources as $resource)
    <div class="col-md-6 col-lg-4 animate-in">
        <div class="glass-card h-100 position-relative">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <span class="badge" style="background: rgba(99,102,241,0.2); color: #818cf8;">{{ $resource->type }}</span>
                    <span class="text-secondary small"><i class="bi bi-eye"></i> {{ $resource->view_count }}</span>
                </div>
                <h5 class="card-title text-white mb-2">{{ $resource->title }}</h5>
                <p class="text-secondary small mb-3 text-truncate" style="max-height: 40px;">
                    {{ $resource->description ?? 'No description provided.' }}
                </p>
                <div class="text-secondary small mb-3">
                    @if($resource->course)
                        <i class="bi bi-journal-bookmark"></i> {{ $resource->course->code }}
                    @else
                        <i class="bi bi-globe"></i> General
                    @endif
                    <span class="mx-2">|</span>
                    <i class="bi bi-hdd"></i> {{ $resource->file_size ? round($resource->file_size / 1024, 2) . ' MB' : 'Link' }}
                </div>
                <div class="d-flex gap-2 mt-auto">
                    @if($resource->file_path)
                    <a href="{{ asset('storage/' . $resource->file_path) }}" target="_blank" class="btn btn-sm btn-outline-light w-100" style="border-radius: 8px;">
                        <i class="bi bi-box-arrow-up-right"></i> View
                    </a>
                    @elseif($resource->external_url)
                    <a href="{{ $resource->external_url }}" target="_blank" class="btn btn-sm btn-outline-light w-100" style="border-radius: 8px;">
                        <i class="bi bi-link-45deg"></i> Open Link
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 animate-in">
        <div class="glass-card text-center p-5">
            <i class="bi bi-folder-x mb-3" style="font-size: 3rem; color: var(--text-muted);"></i>
            <h5 class="text-white">No Resources Found</h5>
            <p class="text-secondary">You haven't uploaded any resources of this type yet.</p>
            <a href="{{ route('staff.resources.create') }}" class="btn btn-sm btn-primary-glow mt-2">
                <i class="bi bi-cloud-upload"></i> Upload Now
            </a>
        </div>
    </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $resources->links('pagination::bootstrap-5') }}
</div>
@endsection
