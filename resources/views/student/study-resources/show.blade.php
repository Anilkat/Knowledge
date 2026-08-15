@extends('layouts.app')
@section('title', $resource->title)

@section('content')
<div class="row g-4">
    <div class="col-lg-8 animate-in">
        <div class="glass-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h4 style="font-weight: 800; color: var(--text-primary); margin: 0;">
                        {{ $resource->title }}
                    </h4>
                    <span class="badge" style="background: rgba(99, 102, 241, 0.15); color: var(--primary-light);">
                        {{ $resource->type }}
                    </span>
                </div>
                
                <div class="d-flex gap-4 flex-wrap mb-4 text-secondary small">
                    <div><i class="bi bi-person text-primary"></i> Faculty: {{ $resource->uploader->name ?? 'Admin' }}</div>
                    <div><i class="bi bi-calendar-event text-warning"></i> Uploaded: {{ $resource->created_at->format('M d, Y') }}</div>
                    <div><i class="bi bi-eye text-info"></i> Views: {{ $resource->view_count }}</div>
                    @if($resource->course)
                        <div><i class="bi bi-journal-bookmark text-success"></i> Course: {{ $resource->course->name }}</div>
                    @endif
                </div>

                <hr style="border-color: var(--border-subtle);">

                <div class="my-4 text-primary-light" style="line-height: 1.6; font-size: 1.05rem;">
                    {!! nl2br(e($resource->description)) !!}
                </div>
                
                @if($resource->tags)
                    <div class="mt-4">
                        @foreach(explode(',', $resource->tags) as $tag)
                            <span class="badge bg-secondary me-1" style="opacity: 0.8;">#{{ trim($tag) }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Actions / Preview Sidebar -->
    <div class="col-lg-4 animate-in" style="animation-delay: 0.1s;">
        <div class="glass-card">
            <div class="card-body">
                <h5 style="font-weight: 700; color: var(--text-primary); margin-bottom: 20px;">
                    <i class="bi bi-box-arrow-down text-primary me-2"></i> Resource File
                </h5>
                
                @if($resource->file_path)
                    <div class="text-center p-4 rounded mb-4" style="background: var(--bg-glass); border: 1px dashed var(--border-subtle);">
                        @if($resource->file_type == 'pdf')
                            <i class="bi bi-file-earmark-pdf-fill text-danger d-block mb-2" style="font-size: 4rem;"></i>
                        @elseif(in_array($resource->file_type, ['mp4', 'mkv', 'webm']))
                            <i class="bi bi-file-play-fill text-info d-block mb-2" style="font-size: 4rem;"></i>
                        @else
                            <i class="bi bi-file-earmark-text-fill text-primary d-block mb-2" style="font-size: 4rem;"></i>
                        @endif
                        
                        <div class="text-secondary small mt-2 fw-bold">
                            {{ strtoupper($resource->file_type) }} File &bull; {{ number_format($resource->file_size / 1024, 2) }} KB
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        @if($resource->allow_preview)
                            <a href="{{ Storage::url($resource->file_path) }}" target="_blank" class="btn btn-outline-primary">
                                <i class="bi bi-eye"></i> Preview
                            </a>
                        @endif
                        
                        @if($resource->allow_download)
                            <!-- Normally this would point to a download route to increment counter -->
                            <a href="{{ Storage::url($resource->file_path) }}" download class="btn-primary-glow">
                                <i class="bi bi-download"></i> Download Resource
                            </a>
                        @endif
                    </div>
                @elseif($resource->external_url)
                    <div class="alert-glass info">
                        <i class="bi bi-link-45deg fs-4 d-block text-center mb-2"></i>
                        <p class="text-center mb-3 small">This resource is hosted externally.</p>
                        <div class="text-center">
                            <a href="{{ $resource->external_url }}" target="_blank" class="btn btn-sm btn-primary">Open Link <i class="bi bi-box-arrow-up-right ms-1"></i></a>
                        </div>
                    </div>
                @else
                    <div class="text-center text-muted p-4">
                        <i class="bi bi-file-x" style="font-size: 2rem;"></i>
                        <p class="mt-2 small">No file attached to this resource.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
