@extends('layouts.app')
@section('title', $resource->title)

@section('content')
<div class="mb-3 animate-in">
    <a href="{{ route('student.study-resources.index') }}" class="btn btn-sm btn-ghost text-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to Study Resources
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8 animate-in">
        <div class="glass-card h-100">
            <div class="card-body p-4">
                <!-- Academic Badges -->
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge" style="background: rgba(99, 102, 241, 0.15); color: var(--primary-light); font-weight: 600; font-size: 0.85rem;">
                        <i class="bi bi-tag-fill me-1"></i> {{ $resource->type }}
                    </span>
                    <span class="badge" style="background: rgba(99, 102, 241, 0.12); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.25); font-size: 0.85rem;">
                        <i class="bi bi-mortarboard-fill me-1"></i> {{ $resource->program->name ?? ($resource->course->program->name ?? ($programName ?? 'General')) }}
                    </span>
                    @if($resource->semester || $resource->course?->semester)
                        <span class="badge" style="background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.25); font-size: 0.85rem;">
                            <i class="bi bi-calendar3 me-1"></i> {{ $resource->semester->name ?? $resource->course->semester->name }}
                        </span>
                    @endif
                </div>

                <h3 style="font-weight: 800; color: var(--text-primary); line-height: 1.3;" class="mb-3">
                    {{ $resource->title }}
                </h3>
                
                <div class="d-flex gap-4 flex-wrap mb-4 text-secondary small py-2 px-3 rounded" style="background: var(--bg-glass); border: 1px solid var(--border-subtle);">
                    <div><i class="bi bi-person-circle text-primary me-1"></i> Faculty: <strong>{{ $resource->uploader->name ?? 'Faculty Staff' }}</strong></div>
                    <div><i class="bi bi-calendar-event text-warning me-1"></i> Uploaded: <strong>{{ $resource->created_at ? $resource->created_at->format('M d, Y') : 'N/A' }}</strong></div>
                    <div><i class="bi bi-eye text-info me-1"></i> Views: <strong>{{ $resource->view_count }}</strong></div>
                    @if($resource->course)
                        <div><i class="bi bi-journal-bookmark text-success me-1"></i> Course: <strong>{{ $resource->course->code }} - {{ $resource->course->name }}</strong></div>
                    @elseif($resource->subject)
                        <div><i class="bi bi-book text-success me-1"></i> Subject: <strong>{{ $resource->subject }}</strong></div>
                    @endif
                </div>

                <h6 class="fw-bold text-secondary text-uppercase small mb-2" style="letter-spacing: 0.5px;">Resource Description & Overview</h6>
                <div class="my-3 text-primary-light" style="line-height: 1.7; font-size: 1.05rem;">
                    {!! nl2br(e($resource->description ?: 'No additional description provided.')) !!}
                </div>
                
                @if($resource->keywords || $resource->tags)
                    <div class="mt-4 pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                        <small class="text-muted d-block mb-2">Tags / Keywords:</small>
                        @foreach(array_filter(array_merge(explode(',', $resource->tags ?? ''), explode(',', $resource->keywords ?? ''))) as $tag)
                            <span class="badge bg-secondary me-1 mb-1" style="opacity: 0.85;">#{{ trim($tag) }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Actions / Preview Sidebar -->
    <div class="col-lg-4 animate-in" style="animation-delay: 0.1s;">
        <div class="glass-card">
            <div class="card-body p-4">
                <h5 style="font-weight: 700; color: var(--text-primary); margin-bottom: 20px;">
                    <i class="bi bi-box-arrow-down text-primary me-2"></i> Resource File
                </h5>
                
                @if($resource->file_path)
                    <div class="text-center p-4 rounded mb-4" style="background: var(--bg-glass); border: 1px dashed var(--border-subtle);">
                        @if($resource->file_type == 'pdf')
                            <i class="bi bi-file-earmark-pdf-fill text-danger d-block mb-2" style="font-size: 4rem;"></i>
                        @elseif(in_array($resource->file_type, ['mp4', 'mkv', 'webm']))
                            <i class="bi bi-file-play-fill text-info d-block mb-2" style="font-size: 4rem;"></i>
                        @elseif(in_array($resource->file_type, ['doc', 'docx']))
                            <i class="bi bi-file-earmark-word-fill text-primary d-block mb-2" style="font-size: 4rem;"></i>
                        @elseif(in_array($resource->file_type, ['ppt', 'pptx']))
                            <i class="bi bi-file-earmark-slides-fill text-warning d-block mb-2" style="font-size: 4rem;"></i>
                        @else
                            <i class="bi bi-file-earmark-text-fill text-primary d-block mb-2" style="font-size: 4rem;"></i>
                        @endif
                        
                        <div class="text-secondary small mt-2 fw-bold">
                            {{ strtoupper($resource->file_type) }} File &bull; {{ number_format($resource->file_size / 1024, 2) }} KB
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        @if($resource->allow_preview)
                            <a href="{{ Storage::url($resource->file_path) }}" target="_blank" class="btn btn-outline-primary py-2">
                                <i class="bi bi-eye me-1"></i> Preview Online
                            </a>
                        @endif
                        
                        @if($resource->allow_download)
                            <a href="{{ Storage::url($resource->file_path) }}" download class="btn btn-primary-glow py-2">
                                <i class="bi bi-download me-1"></i> Download Resource
                            </a>
                        @endif
                    </div>
                @elseif($resource->external_url)
                    <div class="alert-glass info">
                        <i class="bi bi-link-45deg fs-4 d-block text-center mb-2"></i>
                        <p class="text-center mb-3 small">This resource is hosted on an external service.</p>
                        <div class="text-center">
                            <a href="{{ $resource->external_url }}" target="_blank" class="btn btn-sm btn-primary">
                                Open External Link <i class="bi bi-box-arrow-up-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                @else
                    <div class="text-center text-muted p-4">
                        <i class="bi bi-file-x" style="font-size: 2.5rem; opacity: 0.5;"></i>
                        <p class="mt-2 small">No digital file attached to this resource record.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
