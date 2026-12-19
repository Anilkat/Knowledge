@extends('layouts.app')
@section('title', 'Study Resources - ' . $programName)

@section('content')
<!-- Page Header with Student Program & Semester Assignment -->
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="glass-card">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                    <div>
                        <h4 style="font-weight: 800; color: var(--text-primary); margin: 0 0 6px 0;">
                            <i class="bi bi-journals text-primary me-2"></i> Learning & Study Resources
                        </h4>
                        <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                            <span class="badge d-inline-flex align-items-center px-3 py-2" style="background: rgba(99, 102, 241, 0.15); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.3); border-radius: 8px; font-weight: 600;">
                                <i class="bi bi-mortarboard-fill me-2"></i> {{ $programName }}
                            </span>
                            <span class="badge d-inline-flex align-items-center px-3 py-2" style="background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 8px; font-weight: 600;">
                                <i class="bi bi-calendar3 me-2"></i> Enrolled: {{ $studentSemester }}
                            </span>
                            @if($semesterFilter !== 'current' && $semesterFilter !== 'all')
                                <span class="badge d-inline-flex align-items-center px-3 py-2" style="background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3); border-radius: 8px; font-weight: 600;">
                                    <i class="bi bi-funnel-fill me-1"></i> Viewing Semester {{ $semesterFilter }}
                                </span>
                            @elseif($semesterFilter === 'all')
                                <span class="badge d-inline-flex align-items-center px-3 py-2" style="background: rgba(139, 92, 246, 0.15); color: #c084fc; border: 1px solid rgba(139, 92, 246, 0.3); border-radius: 8px; font-weight: 600;">
                                    <i class="bi bi-collection-fill me-1"></i> Viewing All Semesters
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Search Input -->
                    <form method="GET" action="{{ route('student.study-resources.index') }}" class="d-flex align-items-center gap-2" style="min-width: 260px;">
                        @if(request('semester'))
                            <input type="hidden" name="semester" value="{{ request('semester') }}">
                        @endif
                        @if(request('type') && request('type') !== 'all')
                            <input type="hidden" name="type" value="{{ request('type') }}">
                        @endif
                        <div class="input-group">
                            <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control styled-input" placeholder="Search resources..." style="border-radius: 20px 0 0 20px;">
                            <button type="submit" class="btn btn-primary" style="border-radius: 0 20px 20px 0;">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                        @if(!empty($search))
                            <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="btn btn-sm btn-ghost text-muted" title="Clear Search">
                                <i class="bi bi-x-circle-fill"></i>
                            </a>
                        @endif
                    </form>
                </div>

                <hr style="border-color: var(--border-subtle); margin: 15px 0;">

                <!-- Semester Selector Navigation -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <small class="text-secondary fw-semibold me-1"><i class="bi bi-calendar-range me-1"></i> Semester:</small>
                        <a href="{{ request()->fullUrlWithQuery(['semester' => 'current', 'page' => null]) }}" 
                           class="btn btn-sm rounded-pill px-3 {{ ($semesterFilter === 'current' || empty($semesterFilter)) ? 'btn-primary-glow' : 'btn-outline-secondary' }}">
                            <i class="bi bi-check2-circle me-1"></i> Current ({{ $studentSemester }})
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['semester' => 'all', 'page' => null]) }}" 
                           class="btn btn-sm rounded-pill px-3 {{ $semesterFilter === 'all' ? 'btn-primary-glow' : 'btn-outline-secondary' }}">
                            All Semesters
                        </a>
                        @foreach($semesters as $sem)
                            @php
                                $semIndex = $sem->order_index;
                                $isSemActive = ($semesterFilter == $semIndex || $semesterFilter === $sem->name);
                            @endphp
                            <a href="{{ request()->fullUrlWithQuery(['semester' => $semIndex, 'page' => null]) }}" 
                               class="btn btn-sm rounded-pill px-3 {{ $isSemActive ? 'btn-primary-glow' : 'btn-outline-secondary' }}">
                                {{ $sem->name }}
                            </a>
                        @endforeach
                    </div>

                    <!-- Type Filter Pills -->
                    <div class="d-flex gap-2 flex-wrap">
                        <small class="text-secondary fw-semibold me-1 d-flex align-items-center"><i class="bi bi-tags me-1"></i> Type:</small>
                        <a href="{{ request()->fullUrlWithQuery(['type' => 'all', 'page' => null]) }}" 
                           class="btn btn-sm rounded-pill px-3 {{ ($type == 'all' || empty($type)) ? 'btn-primary' : 'btn-ghost' }}">
                            All
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['type' => 'Notes', 'page' => null]) }}" 
                           class="btn btn-sm rounded-pill px-3 {{ $type == 'Notes' ? 'btn-primary' : 'btn-ghost' }}">
                            Notes
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['type' => 'Lab Manuals', 'page' => null]) }}" 
                           class="btn btn-sm rounded-pill px-3 {{ $type == 'Lab Manuals' ? 'btn-primary' : 'btn-ghost' }}">
                            Lab Manuals
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['type' => 'Question Papers', 'page' => null]) }}" 
                           class="btn btn-sm rounded-pill px-3 {{ $type == 'Question Papers' ? 'btn-primary' : 'btn-ghost' }}">
                            Questions
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['type' => 'Presentations', 'page' => null]) }}" 
                           class="btn btn-sm rounded-pill px-3 {{ $type == 'Presentations' ? 'btn-primary' : 'btn-ghost' }}">
                            Slides
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['type' => 'Videos', 'page' => null]) }}" 
                           class="btn btn-sm rounded-pill px-3 {{ $type == 'Videos' ? 'btn-primary' : 'btn-ghost' }}">
                            Videos
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Resources Grid -->
<div class="row g-4">
    @forelse($resources as $resource)
        @php
            $resProgName = $resource->program->name ?? ($resource->course->program->name ?? $programName);
            $resSemName = $resource->semester->name ?? ($resource->course->semester->name ?? null);
        @endphp
        <div class="col-lg-4 col-md-6 animate-in">
            <div class="glass-card h-100 hover-lift d-flex flex-column">
                <div class="card-body d-flex flex-column">
                    <!-- Badges Row -->
                    <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                        <div class="d-flex flex-wrap gap-1">
                            <span class="badge" style="background: rgba(99, 102, 241, 0.15); color: var(--primary-light); font-weight: 600;">
                                {{ $resource->type }}
                            </span>
                            @if($resSemName)
                                <span class="badge" style="background: rgba(16, 185, 129, 0.15); color: #34d399; font-weight: 600;">
                                    <i class="bi bi-calendar3 me-1"></i> {{ $resSemName }}
                                </span>
                            @endif
                        </div>
                        <div>
                            @if($resource->file_type == 'pdf')
                                <i class="bi bi-file-earmark-pdf-fill text-danger fs-5" title="PDF Document"></i>
                            @elseif(in_array($resource->file_type, ['mp4', 'mkv', 'webm']))
                                <i class="bi bi-file-play-fill text-info fs-5" title="Video Lecture"></i>
                            @elseif(in_array($resource->file_type, ['doc', 'docx']))
                                <i class="bi bi-file-earmark-word-fill text-primary fs-5" title="Word Document"></i>
                            @elseif(in_array($resource->file_type, ['ppt', 'pptx']))
                                <i class="bi bi-file-earmark-slides-fill text-warning fs-5" title="Presentation"></i>
                            @elseif($resource->external_url)
                                <i class="bi bi-link-45deg text-success fs-5" title="External Link"></i>
                            @else
                                <i class="bi bi-file-earmark-text-fill text-secondary fs-5"></i>
                            @endif
                        </div>
                    </div>

                    <!-- Program and Course Tag -->
                    <div class="mb-2">
                        @if($resource->course)
                            <span class="badge bg-dark text-light border border-secondary" style="font-size: 0.75rem;">
                                <i class="bi bi-book me-1"></i> {{ $resource->course->code }} &bull; {{ Str::limit($resource->course->name, 26) }}
                            </span>
                        @elseif($resource->subject)
                            <span class="badge bg-dark text-light border border-secondary" style="font-size: 0.75rem;">
                                <i class="bi bi-journal-text me-1"></i> {{ Str::limit($resource->subject, 28) }}
                            </span>
                        @else
                            <span class="badge bg-dark text-light border border-secondary" style="font-size: 0.75rem;">
                                <i class="bi bi-mortarboard me-1"></i> {{ Str::limit($resProgName, 28) }}
                            </span>
                        @endif
                    </div>
                    
                    <!-- Title -->
                    <h5 style="font-weight: 700; color: var(--text-primary); font-size: 1.05rem; line-height: 1.4;" class="mb-2">
                        <a href="{{ route('student.study-resources.show', $resource->id) }}" style="color: inherit; text-decoration: none;" class="hover-underline">
                            {{ $resource->title }}
                        </a>
                    </h5>
                    
                    <!-- Description -->
                    <p class="text-secondary small mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.5;">
                        {{ $resource->description ?: 'No description provided for this resource.' }}
                    </p>
                    
                    <hr style="border-color: var(--border-subtle); margin: 0 0 12px 0;">
                    
                    <!-- Footer Info & Actions -->
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <div class="d-flex flex-column">
                            <small class="text-muted" style="font-size: 0.78rem;">
                                <i class="bi bi-person me-1"></i> {{ $resource->uploader->name ?? 'Faculty Staff' }}
                            </small>
                            <small class="text-muted" style="font-size: 0.72rem;">
                                <i class="bi bi-clock me-1"></i> {{ $resource->created_at ? $resource->created_at->format('M d, Y') : 'Recent' }}
                            </small>
                        </div>
                        <div class="d-flex gap-2">
                            @if($resource->file_path && $resource->allow_download)
                                <a href="{{ Storage::url($resource->file_path) }}" download class="btn btn-sm btn-outline-primary px-2 py-1" title="Download">
                                    <i class="bi bi-download"></i>
                                </a>
                            @endif
                            <a href="{{ route('student.study-resources.show', $resource->id) }}" class="btn btn-sm btn-primary px-3 py-1">
                                View <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5 animate-in">
            <div class="glass-card p-5">
                <i class="bi bi-folder-x mb-3 d-block" style="font-size: 3.5rem; color: var(--text-muted); opacity: 0.6;"></i>
                <h4 style="font-weight: 700; color: var(--text-primary);">No Resources Available</h4>
                <p class="text-muted mb-4" style="max-width: 520px; margin: 0 auto;">
                    There are no resources uploaded yet for <strong>{{ $programName }}</strong> 
                    @if($semesterFilter === 'current' || empty($semesterFilter))
                        in <strong>{{ $studentSemester }}</strong>.
                    @elseif($semesterFilter !== 'all')
                        in <strong>Semester {{ $semesterFilter }}</strong>.
                    @else
                        across any semester.
                    @endif
                </p>
                <div class="d-flex justify-content-center gap-3">
                    @if($semesterFilter !== 'all')
                        <a href="{{ request()->fullUrlWithQuery(['semester' => 'all', 'type' => 'all', 'search' => null]) }}" class="btn btn-primary-glow px-4">
                            <i class="bi bi-collection me-1"></i> View All Semesters in {{ $programName }}
                        </a>
                    @endif
                    <a href="{{ route('student.study-resources.index') }}" class="btn btn-outline-secondary px-3">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filters
                    </a>
                </div>
            </div>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($resources->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $resources->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection

