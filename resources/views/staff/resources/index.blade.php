@extends('layouts.app')
@section('title', 'Learning Resources')

@section('content')
<div class="learning-resources-wrapper animate-in">
    <!-- Hero Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="glass-card resource-hero-banner p-4 position-relative overflow-hidden">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative" style="z-index: 2;">
                    <div>
                        <!-- <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 hero-tag">
                            <i class="bi bi-mortarboard-fill text-primary"></i>
                            <span class="small fw-semibold text-primary">Faculty LMS • Course Materials</span>
                        </div> -->
                        <h2 class="h3 fw-bold mb-1" style="color: var(--text-primary); letter-spacing: -0.02em;">
                            Learning Resources
                        </h2>
                        <!-- <p class="text-secondary mb-0 small" style="max-width: 650px;">
                            Curate, organize, and distribute lecture notes, presentations, lab manuals, and question papers to your enrolled students.
                        </p> -->
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <!-- View Switcher -->
                        <div class="btn-group view-toggle-group me-1" role="group" aria-label="View toggle">
                            <button type="button" class="btn btn-sm btn-ghost view-btn active" id="btnGridView" title="Grid View" onclick="switchView('grid')">
                                <i class="bi bi-grid-fill"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-ghost view-btn" id="btnTableView" title="Table View" onclick="switchView('table')">
                                <i class="bi bi-list-ul"></i>
                            </button>
                        </div>

                        <!-- Action Buttons -->
                        <a href="{{ route('staff.resources.create') }}" class="btn btn-sm btn-ghost" title="Full Upload Page">
                            <i class="bi bi-sliders"></i> Full Page
                        </a>
                        <button type="button" class="btn btn-primary-glow d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#uploadResourceModal">
                            <i class="bi bi-cloud-arrow-up-fill"></i>
                            <span>Upload Resource</span>
                        </button>
                    </div>
                </div>

                <!-- Subtle decorative background blob -->
                <div class="hero-decorative-shape"></div>
            </div>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4 animate-in" role="alert" style="background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.3); color: #059669; border-radius: var(--radius-sm);">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4 animate-in" role="alert" style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); color: #dc2626; border-radius: var(--radius-sm);">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Metric Stat Cards -->
    <div class="row g-3 mb-4">
        <!-- Stat 1: Total Resources -->
        <div class="col-sm-6 col-xl-3">
            <div class="glass-card stat-widget h-100 p-3 d-flex align-items-center gap-3">
                <div class="stat-icon-wrapper stat-indigo">
                    <i class="bi bi-folder2-open"></i>
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="text-secondary small fw-medium text-uppercase letter-spacing-1">Materials</div>
                    <div class="h4 fw-bold mb-0 text-truncate" style="color: var(--text-primary);">{{ number_format($totalResources) }}</div>
                    <div class="text-muted small text-truncate">{{ $courses->count() }} Active Course(s)</div>
                </div>
            </div>
        </div>

        <!-- Stat 2: Total Views -->
        <div class="col-sm-6 col-xl-3">
            <div class="glass-card stat-widget h-100 p-3 d-flex align-items-center gap-3">
                <div class="stat-icon-wrapper stat-emerald">
                    <i class="bi bi-eye-fill"></i>
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="text-secondary small fw-medium text-uppercase letter-spacing-1">Student Views</div>
                    <div class="h4 fw-bold mb-0 text-truncate" style="color: var(--text-primary);">{{ number_format($totalViews) }}</div>
                    <div class="text-muted small text-truncate">Total read reach</div>
                </div>
            </div>
        </div>

        <!-- Stat 3: Downloads -->
        <div class="col-sm-6 col-xl-3">
            <div class="glass-card stat-widget h-100 p-3 d-flex align-items-center gap-3">
                <div class="stat-icon-wrapper stat-amber">
                    <i class="bi bi-cloud-arrow-down-fill"></i>
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="text-secondary small fw-medium text-uppercase letter-spacing-1">Downloads</div>
                    <div class="h4 fw-bold mb-0 text-truncate" style="color: var(--text-primary);">{{ number_format($totalDownloads) }}</div>
                    <div class="text-muted small text-truncate">Offline access</div>
                </div>
            </div>
        </div>

        <!-- Stat 4: Storage Used -->
        <div class="col-sm-6 col-xl-3">
            <div class="glass-card stat-widget h-100 p-3 d-flex align-items-center gap-3">
                <div class="stat-icon-wrapper stat-sky">
                    <i class="bi bi-hdd-network-fill"></i>
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="text-secondary small fw-medium text-uppercase letter-spacing-1">Storage Used</div>
                    <div class="h4 fw-bold mb-0 text-truncate" style="color: var(--text-primary);">{{ $totalStorageMb }} <span class="fs-6 fw-normal text-muted">MB</span></div>
                    <div class="text-muted small text-truncate">Cloud file repository</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters, Search & Categories Bar -->
    <div class="glass-card p-3 p-md-4 mb-4 filter-control-card">
        <!-- Search & Filter Controls Form -->
        <form method="GET" action="{{ route('staff.resources.index') }}" id="filterForm">
            <input type="hidden" name="type" id="filterTypeInput" value="{{ $selectedType }}">

            <div class="row g-3 align-items-center">
                <!-- Search Input -->
                <div class="col-12 col-md-5 col-lg-4">
                    <div class="position-relative">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        <input type="text" name="search" value="{{ $search }}" class="form-control ps-5 resource-search-input" placeholder="    Search by title, code, course..." onkeydown="if(event.key==='Enter') this.form.submit()">
                        @if($search)
                        <a href="{{ route('staff.resources.index', array_merge(request()->except('search'), ['type' => $selectedType])) }}" class="position-absolute top-50 end-0 translate-middle-y me-3 text-muted hover-opacity" title="Clear search">
                            <i class="bi bi-x-circle-fill"></i>
                        </a>
                        @endif
                    </div>
                </div>

                <!-- Course Dropdown -->
                <div class="col-6 col-md-4 col-lg-3">
                    <select name="course_id" class="form-select filter-select" onchange="this.form.submit()">
                        <option value="">All Assigned Courses</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ $selectedCourseId == $course->id ? 'selected' : '' }}>
                                {{ $course->code }} - {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Sort Dropdown -->
                <div class="col-6 col-md-3 col-lg-3">
                    <select name="sort" class="form-select filter-select" onchange="this.form.submit()">
                        <option value="newest" {{ $sort == 'newest' ? 'selected' : '' }}>Sort: Newest First</option>
                        <option value="oldest" {{ $sort == 'oldest' ? 'selected' : '' }}>Sort: Oldest First</option>
                        <option value="views" {{ $sort == 'views' ? 'selected' : '' }}>Sort: Most Viewed</option>
                        <option value="downloads" {{ $sort == 'downloads' ? 'selected' : '' }}>Sort: Most Downloaded</option>
                        <option value="title" {{ $sort == 'title' ? 'selected' : '' }}>Sort: Title (A-Z)</option>
                        <option value="size" {{ $sort == 'size' ? 'selected' : '' }}>Sort: Largest File</option>
                    </select>
                </div>

                <!-- Reset / Action -->
                <div class="col-12 col-lg-2 text-lg-end">
                    @if($search || $selectedCourseId || ($selectedType && $selectedType !== 'All'))
                    <a href="{{ route('staff.resources.index') }}" class="btn btn-sm btn-ghost w-100 w-lg-auto text-danger border-danger-subtle">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset Filters
                    </a>
                    @else
                    <span class="small text-muted d-none d-lg-inline-block">Showing {{ $resources->total() }} items</span>
                    @endif
                </div>
            </div>

            <!-- Category Pills Row -->
            <div class="category-pills-scroll mt-3 pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                <div class="d-flex align-items-center gap-2 overflow-auto pb-1 no-scrollbar">
                    <button type="button" 
                            class="btn btn-sm pill-filter {{ in_array($selectedType, ['All', '', 'All Resources']) ? 'active' : '' }}" 
                            onclick="selectType('All')">
                        <i class="bi bi-collection-fill me-1"></i> All
                        <span class="badge rounded-pill ms-1 pill-count">{{ $totalResources }}</span>
                    </button>

                    @foreach($types as $t)
                        @php
                            $count = $typeCounts[$t] ?? 0;
                            $icon = match($t) {
                                'Notes' => 'bi-journal-text',
                                'Lab Manuals' => 'bi-cpu',
                                'Presentations' => 'bi-file-earmark-slides',
                                'Question Papers' => 'bi-patch-question',
                                'Syllabus' => 'bi-diagram-3',
                                'Assignments' => 'bi-pencil-square',
                                'Videos' => 'bi-play-circle',
                                default => 'bi-file-earmark'
                            };
                        @endphp
                        <button type="button" 
                                class="btn btn-sm pill-filter {{ $selectedType === $t ? 'active' : '' }}" 
                                onclick="selectType('{{ $t }}')">
                            <i class="bi {{ $icon }} me-1"></i> {{ $t }}
                            @if($count > 0)
                                <span class="badge rounded-pill ms-1 pill-count">{{ $count }}</span>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>
        </form>
    </div>

    <!-- Active Filters Summary Chips (if any filter active) -->
    @if($search || $selectedCourseId || ($selectedType && $selectedType !== 'All'))
    <div class="d-flex align-items-center gap-2 flex-wrap mb-3 px-1">
        <span class="small text-muted fw-semibold"><i class="bi bi-funnel-fill text-primary"></i> Active Filters:</span>
        @if($selectedType && $selectedType !== 'All')
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle d-inline-flex align-items-center gap-1 py-1 px-2">
            Type: {{ $selectedType }}
            <a href="javascript:void(0)" onclick="selectType('All')" class="text-primary text-decoration-none ms-1">&times;</a>
        </span>
        @endif

        @if($selectedCourseId)
        @php $activeCourse = $courses->firstWhere('id', $selectedCourseId); @endphp
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle d-inline-flex align-items-center gap-1 py-1 px-2">
            Course: {{ $activeCourse ? $activeCourse->code : 'Course #' . $selectedCourseId }}
            <a href="{{ route('staff.resources.index', array_merge(request()->except('course_id'), ['type' => $selectedType])) }}" class="text-primary text-decoration-none ms-1">&times;</a>
        </span>
        @endif

        @if($search)
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle d-inline-flex align-items-center gap-1 py-1 px-2">
            Query: "{{ $search }}"
            <a href="{{ route('staff.resources.index', array_merge(request()->except('search'), ['type' => $selectedType])) }}" class="text-primary text-decoration-none ms-1">&times;</a>
        </span>
        @endif
    </div>
    @endif

    <!-- Content Section: Grid View -->
    <div id="resourcesGridView" class="view-container">
        <div class="row g-4">
            @forelse($resources as $resource)
            @php
                $ext = strtolower($resource->file_type ?? '');
                if (!$ext && $resource->file_path) {
                    $ext = pathinfo($resource->file_path, PATHINFO_EXTENSION);
                }

                // File type styling
                $formatBadge = match(true) {
                    in_array($ext, ['pdf']) => [
                        'class' => 'format-pdf', 
                        'label' => 'PDF', 
                        'icon' => 'bi-file-earmark-pdf-fill',
                        'gradient' => 'linear-gradient(135deg, #ef4444, #b91c1c)'
                    ],
                    in_array($ext, ['ppt', 'pptx']) => [
                        'class' => 'format-ppt', 
                        'label' => 'PPT', 
                        'icon' => 'bi-file-earmark-slides-fill',
                        'gradient' => 'linear-gradient(135deg, #f97316, #c2410c)'
                    ],
                    in_array($ext, ['doc', 'docx']) => [
                        'class' => 'format-doc', 
                        'label' => 'DOC', 
                        'icon' => 'bi-file-earmark-word-fill',
                        'gradient' => 'linear-gradient(135deg, #3b82f6, #1d4ed8)'
                    ],
                    in_array($ext, ['zip', 'rar', '7z', 'tar']) => [
                        'class' => 'format-zip', 
                        'label' => 'ZIP', 
                        'icon' => 'bi-file-earmark-zip-fill',
                        'gradient' => 'linear-gradient(135deg, #f59e0b, #b45309)'
                    ],
                    in_array($ext, ['mp4', 'mkv', 'webm', 'mov']) => [
                        'class' => 'format-video', 
                        'label' => 'VIDEO', 
                        'icon' => 'bi-file-play-fill',
                        'gradient' => 'linear-gradient(135deg, #8b5cf6, #6d28d9)'
                    ],
                    !empty($resource->external_url) => [
                        'class' => 'format-link', 
                        'label' => 'LINK', 
                        'icon' => 'bi-link-45deg',
                        'gradient' => 'linear-gradient(135deg, #06b6d4, #0e7490)'
                    ],
                    default => [
                        'class' => 'format-other', 
                        'label' => strtoupper($ext ?: 'FILE'), 
                        'icon' => 'bi-file-earmark-text-fill',
                        'gradient' => 'linear-gradient(135deg, #6366f1, #4338ca)'
                    ]
                };

                // Type pill colors
                $typeBadgeClass = match($resource->type) {
                    'Notes' => 'badge-type-notes',
                    'Lab Manuals' => 'badge-type-lab',
                    'Presentations' => 'badge-type-presentation',
                    'Question Papers' => 'badge-type-questions',
                    'Syllabus' => 'badge-type-syllabus',
                    'Assignments' => 'badge-type-assignment',
                    'Videos' => 'badge-type-video',
                    default => 'badge-type-default'
                };
            @endphp
            <div class="col-md-6 col-xl-4 resource-item-col animate-in">
                <div class="glass-card resource-card h-100 d-flex flex-column position-relative">
                    
                    <!-- Card Top Accent Bar -->
                    <div class="card-accent-bar" style="background: {{ $formatBadge['gradient'] }};"></div>

                    <div class="card-body p-4 d-flex flex-column flex-grow-1">
                        <!-- Header Row: Type Badge, File Emblem & Dropdown -->
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="file-format-emblem shadow-sm" style="background: {{ $formatBadge['gradient'] }};" title="{{ $formatBadge['label'] }} Format">
                                    <i class="bi {{ $formatBadge['icon'] }}"></i>
                                </div>
                                <span class="badge {{ $typeBadgeClass }} px-2 py-1 rounded-pill">
                                    {{ $resource->type }}
                                </span>
                            </div>

                            <div class="dropdown">
                                <button class="btn btn-sm btn-icon-ghost" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Options">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 py-2" style="background: var(--bg-card); border-radius: var(--radius-sm); border: 1px solid var(--border-subtle) !important;">
                                    <li>
                                        <button class="dropdown-item d-flex align-items-center gap-2 py-2" onclick="previewResource({{ json_encode($resource) }}, '{{ $resource->course->name ?? '' }}')">
                                            <i class="bi bi-eye text-primary"></i> Preview & Details
                                        </button>
                                    </li>
                                    @if($resource->file_path)
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('staff.resources.download', $resource->id) }}">
                                            <i class="bi bi-download text-success"></i> Download File
                                        </a>
                                    </li>
                                    @elseif($resource->external_url)
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ $resource->external_url }}" target="_blank">
                                            <i class="bi bi-box-arrow-up-right text-info"></i> Open Link
                                        </a>
                                    </li>
                                    @endif
                                    <li><hr class="dropdown-divider my-1"></li>
                                    <li>
                                        <button class="dropdown-item d-flex align-items-center gap-2 py-2" onclick="openEditModal({{ json_encode($resource) }})">
                                            <i class="bi bi-pencil text-warning"></i> Edit Details
                                        </button>
                                    </li>
                                    <li>
                                        <button class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger" onclick="confirmDelete({{ $resource->id }}, '{{ addslashes($resource->title) }}')">
                                            <i class="bi bi-trash3"></i> Delete Resource
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Course & Code Badges -->
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                            @if($resource->course)
                                <span class="badge course-badge" title="{{ $resource->course->name }}">
                                    <i class="bi bi-journal-bookmark-fill me-1 text-primary"></i> {{ $resource->course->code }}
                                </span>
                            @else
                                <span class="badge general-badge">
                                    <i class="bi bi-globe me-1 text-secondary"></i> General
                                </span>
                            @endif

                            @if($resource->program)
                                <span class="badge bg-info-subtle text-info border border-info-subtle" style="font-size: 0.72rem;" title="{{ $resource->program->name }}">
                                    <i class="bi bi-mortarboard me-1"></i>{{ $resource->program->code ?? $resource->program->name }}
                                </span>
                            @endif

                            @if($resource->semester)
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle" style="font-size: 0.72rem;">
                                    <i class="bi bi-calendar-event me-1"></i>{{ $resource->semester->name }}
                                </span>
                            @endif

                            <span class="resource-code-text" title="Resource Identifier">
                                #{{ $resource->resource_code ?? 'RES-'.$resource->id }}
                            </span>
                        </div>

                        <!-- Title -->
                        <h5 class="resource-title mb-2">
                            <a href="javascript:void(0)" onclick="previewResource({{ json_encode($resource) }}, '{{ $resource->course->name ?? '' }}')" class="resource-title-link">
                                {{ $resource->title }}
                            </a>
                        </h5>

                        <!-- Description Snippet -->
                        <p class="resource-description mb-3 flex-grow-1">
                            {{ $resource->description ?: 'No detailed description provided for this resource.' }}
                        </p>

                        <!-- Metadata Row (Size, Date, Engagement) -->
                        <div class="resource-meta-bar pt-3 mt-auto border-top" style="border-color: var(--border-subtle) !important;">
                            <div class="d-flex align-items-center justify-content-between small text-secondary">
                                <div class="d-flex align-items-center gap-2">
                                    @if($resource->file_size)
                                        <span title="File Size"><i class="bi bi-hdd me-1"></i>{{ round($resource->file_size / 1024, 2) }} MB</span>
                                    @elseif($resource->external_url)
                                        <span title="External Web Link"><i class="bi bi-link-45deg me-1"></i>Web Link</span>
                                    @else
                                        <span><i class="bi bi-file-earmark me-1"></i>Document</span>
                                    @endif
                                    <span>•</span>
                                    <span title="{{ $resource->created_at->format('M d, Y h:i A') }}">{{ $resource->created_at->diffForHumans() }}</span>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <span class="meta-counter" title="Student Views">
                                        <i class="bi bi-eye"></i> {{ $resource->view_count }}
                                    </span>
                                    <span class="meta-counter" title="Total Downloads">
                                        <i class="bi bi-download"></i> {{ $resource->download_count }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Action Footer Buttons -->
                        <div class="d-flex gap-2 mt-3 pt-2">
                            @if($resource->file_path)
                            <a href="{{ asset('storage/' . $resource->file_path) }}" target="_blank" class="btn btn-sm btn-primary-glow flex-grow-1 d-inline-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-eye"></i> View
                            </a>
                            <a href="{{ route('staff.resources.download', $resource->id) }}" class="btn btn-sm btn-ghost action-icon-btn" title="Download Resource">
                                <i class="bi bi-download"></i>
                            </a>
                            @elseif($resource->external_url)
                            <a href="{{ $resource->external_url }}" target="_blank" class="btn btn-sm btn-primary-glow flex-grow-1 d-inline-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-box-arrow-up-right"></i> Open Link
                            </a>
                            @else
                            <button type="button" class="btn btn-sm btn-primary-glow flex-grow-1" onclick="previewResource({{ json_encode($resource) }}, '{{ $resource->course->name ?? '' }}')">
                                <i class="bi bi-info-circle"></i> Details
                            </button>
                            @endif

                            <button type="button" class="btn btn-sm btn-ghost action-icon-btn" onclick="openEditModal({{ json_encode($resource) }})" title="Edit Details">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-ghost action-icon-btn text-danger" onclick="confirmDelete({{ $resource->id }}, '{{ addslashes($resource->title) }}')" title="Delete">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 animate-in">
                <div class="glass-card text-center p-5 empty-resource-state">
                    <div class="empty-icon-circle mx-auto mb-3">
                        <i class="bi bi-folder-x"></i>
                    </div>
                    <h4 class="fw-bold mb-2" style="color: var(--text-primary);">No Learning Resources Found</h4>
                    <p class="text-secondary mb-4 mx-auto" style="max-width: 480px;">
                        @if($search || $selectedCourseId || ($selectedType && $selectedType !== 'All'))
                            We couldn't find any resources matching your search or filters. Try adjusting your search query or reset filters.
                        @else
                            You haven't uploaded any study materials or course files yet. Upload notes, presentations, lab manuals, or question papers to share with your students.
                        @endif
                    </p>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        @if($search || $selectedCourseId || ($selectedType && $selectedType !== 'All'))
                            <a href="{{ route('staff.resources.index') }}" class="btn btn-ghost px-4">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Clear Filters
                            </a>
                        @endif
                        <button type="button" class="btn btn-primary-glow px-4" data-bs-toggle="modal" data-bs-target="#uploadResourceModal">
                            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload First Resource
                        </button>
                    </div>
                </div>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Content Section: Table View (Hidden by default, switched via toggle) -->
    <div id="resourcesTableView" class="view-container d-none">
        <div class="glass-card overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Resource Details</th>
                            <th>Category</th>
                            <th>Course</th>
                            <th>Format & Size</th>
                            <th>Stats</th>
                            <th>Uploaded</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($resources as $resource)
                        @php
                            $ext = strtolower($resource->file_type ?? '');
                            if (!$ext && $resource->file_path) {
                                $ext = pathinfo($resource->file_path, PATHINFO_EXTENSION);
                            }
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="table-file-icon">
                                        @if(in_array($ext, ['pdf']))
                                            <i class="bi bi-file-earmark-pdf-fill text-danger fs-4"></i>
                                        @elseif(in_array($ext, ['ppt', 'pptx']))
                                            <i class="bi bi-file-earmark-slides-fill text-warning fs-4"></i>
                                        @elseif(in_array($ext, ['doc', 'docx']))
                                            <i class="bi bi-file-earmark-word-fill text-primary fs-4"></i>
                                        @elseif(in_array($ext, ['mp4', 'mkv']))
                                            <i class="bi bi-play-circle-fill text-purple fs-4"></i>
                                        @elseif($resource->external_url)
                                            <i class="bi bi-link-45deg text-info fs-4"></i>
                                        @else
                                            <i class="bi bi-file-earmark-text-fill text-secondary fs-4"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <a href="javascript:void(0)" onclick="previewResource({{ json_encode($resource) }}, '{{ $resource->course->name ?? '' }}')" class="fw-semibold text-decoration-none resource-table-title">
                                            {{ $resource->title }}
                                        </a>
                                        <div class="small text-muted">
                                            Code: {{ $resource->resource_code ?? 'RES-'.$resource->id }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1">
                                    {{ $resource->type }}
                                </span>
                            </td>
                            <td>
                                @if($resource->course)
                                    <span class="badge course-badge">
                                        {{ $resource->course->code }}
                                    </span>
                                @else
                                    <span class="badge general-badge">General</span>
                                @endif

                                @if($resource->program || $resource->semester)
                                    <div class="small text-muted mt-1" style="font-size: 0.72rem;">
                                        {{ $resource->program?->code ?? $resource->program?->name }} {{ $resource->semester ? '• ' . $resource->semester->name : '' }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="small fw-semibold text-uppercase">{{ $ext ?: 'Link' }}</div>
                                <div class="small text-muted">{{ $resource->file_size ? round($resource->file_size / 1024, 2) . ' MB' : 'External' }}</div>
                            </td>
                            <td>
                                <div class="small">
                                    <span class="me-2" title="Views"><i class="bi bi-eye text-muted"></i> {{ $resource->view_count }}</span>
                                    <span title="Downloads"><i class="bi bi-download text-muted"></i> {{ $resource->download_count }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="small text-muted">{{ $resource->created_at->format('M d, Y') }}</div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex align-items-center gap-1">
                                    @if($resource->file_path)
                                    <a href="{{ asset('storage/' . $resource->file_path) }}" target="_blank" class="btn btn-sm btn-ghost p-1 px-2" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('staff.resources.download', $resource->id) }}" class="btn btn-sm btn-ghost p-1 px-2" title="Download">
                                        <i class="bi bi-download"></i>
                                    </a>
                                    @elseif($resource->external_url)
                                    <a href="{{ $resource->external_url }}" target="_blank" class="btn btn-sm btn-ghost p-1 px-2" title="Open Link">
                                        <i class="bi bi-box-arrow-up-right"></i>
                                    </a>
                                    @endif
                                    <button class="btn btn-sm btn-ghost p-1 px-2" onclick="openEditModal({{ json_encode($resource) }})" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-ghost p-1 px-2 text-danger" onclick="confirmDelete({{ $resource->id }}, '{{ addslashes($resource->title) }}')" title="Delete">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-folder-x fs-2 d-block mb-2"></i>
                                No resources found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if($resources->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $resources->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

<!-- ================= MODALS ================= -->

<!-- 1. Quick Upload Modal -->
<div class="modal fade" id="uploadResourceModal" tabindex="-1" aria-labelledby="uploadResourceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-glass">
            <div class="modal-header border-bottom p-4" style="border-color: var(--border-subtle) !important;">
                <div class="d-flex align-items-center gap-2">
                    <div class="modal-header-icon bg-primary text-white">
                        <i class="bi bi-cloud-arrow-up-fill"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="uploadResourceModalLabel" style="color: var(--text-primary);">Upload Learning Material</h5>
                        <p class="text-secondary small mb-0">Share lecture notes, presentations, lab manuals or question papers.</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('staff.resources.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <!-- Title -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Resource Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control styled-input" placeholder="e.g., Operating Systems Unit 1 - Processes & Threads" required>
                    </div>

                    <div class="row">
                        <!-- Resource Type -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small text-secondary">Material Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-select styled-input" required>
                                <option value="">Select Resource Type...</option>
                                @foreach($types as $t)
                                    <option value="{{ $t }}">{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Course Selection -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small text-secondary">Assign To Course</label>
                            <select name="course_id" id="uploadCourseSelect" class="form-select styled-input" onchange="syncCourseProgramSemester(this, 'uploadProgramSelect', 'uploadSemesterSelect')">
                                <option value="" data-program-id="" data-semester-id="">General (Not course-specific)</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}"
                                            data-program-id="{{ $course->program_id ?? '' }}"
                                            data-semester-id="{{ $course->semester_id ?? '' }}"
                                            {{ $selectedCourseId == $course->id ? 'selected' : '' }}>
                                        {{ $course->code }} - {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Assigned to Program -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small text-secondary">Assigned to Program</label>
                            <select name="program_id" id="uploadProgramSelect" class="form-select styled-input">
                                <option value="">General (Not program-specific)</option>
                                @foreach($programs as $prog)
                                    <option value="{{ $prog->id }}">
                                        {{ $prog->name }} ({{ $prog->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Semester -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small text-secondary">Semester</label>
                            <select name="semester_id" id="uploadSemesterSelect" class="form-select styled-input">
                                <option value="">General (Not semester-specific)</option>
                                @foreach($semesters as $sem)
                                    <option value="{{ $sem->id }}">
                                        {{ $sem->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Description / Outline</label>
                        <textarea name="description" class="form-control styled-input" rows="3" placeholder="Brief summary of what this resource covers..."></textarea>
                    </div>

                    <!-- File Upload Dropzone -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Upload Document / File (Max 100MB)</label>
                        <div class="custom-dropzone position-relative p-4 text-center border-dashed rounded" id="uploadDropzone">
                            <i class="bi bi-cloud-arrow-up text-primary fs-1 mb-2 d-block"></i>
                            <div class="fw-semibold mb-1" style="color: var(--text-primary);">Click or drag file here to attach</div>
                            <div class="text-muted small mb-2">Supports PDF, DOCX, PPTX, MP4, ZIP, etc. (up to 100MB)</div>
                            <input type="file" name="file" id="resourceFileInput" class="file-drop-input" onchange="handleFileSelect(this)">
                            <div id="fileSelectionFeedback" class="small fw-semibold text-success mt-2 d-none">
                                <i class="bi bi-file-earmark-check-fill me-1"></i> <span id="fileNameSpan"></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- External URL -->
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-semibold small text-secondary">Or External Resource URL (Optional)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent" style="border-color: var(--border-subtle); color: var(--text-muted);"><i class="bi bi-link-45deg"></i></span>
                                <input type="url" name="external_url" class="form-control styled-input" placeholder="https://youtube.com/watch?... or https://drive.google.com/...">
                            </div>
                        </div>

                        <!-- Visibility -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold small text-secondary">Visibility</label>
                            <select name="visibility" class="form-select styled-input">
                                <option value="Course">Enrolled Course Students</option>
                                <option value="Public">Public (All Students)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top p-3 px-4" style="border-color: var(--border-subtle) !important;">
                    <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-glow px-4">
                        <i class="bi bi-cloud-check-fill me-1"></i> Publish Resource
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 2. Edit Resource Modal -->
<div class="modal fade" id="editResourceModal" tabindex="-1" aria-labelledby="editResourceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-glass">
            <div class="modal-header border-bottom p-4" style="border-color: var(--border-subtle) !important;">
                <div class="d-flex align-items-center gap-2">
                    <div class="modal-header-icon bg-warning text-dark">
                        <i class="bi bi-pencil-fill"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="editResourceModalLabel" style="color: var(--text-primary);">Edit Resource</h5>
                        <p class="text-secondary small mb-0" id="editResourceCodeDisplay">Update title, category, or file attachment.</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="editResourceForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Resource Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="editTitleInput" class="form-control styled-input" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small text-secondary">Material Type <span class="text-danger">*</span></label>
                            <select name="type" id="editTypeSelect" class="form-select styled-input" required>
                                @foreach($types as $t)
                                    <option value="{{ $t }}">{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small text-secondary">Course</label>
                            <select name="course_id" id="editCourseSelect" class="form-select styled-input" onchange="syncCourseProgramSemester(this, 'editProgramSelect', 'editSemesterSelect')">
                                <option value="" data-program-id="" data-semester-id="">General (No course)</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}"
                                            data-program-id="{{ $course->program_id ?? '' }}"
                                            data-semester-id="{{ $course->semester_id ?? '' }}">
                                        {{ $course->code }} - {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small text-secondary">Assigned to Program</label>
                            <select name="program_id" id="editProgramSelect" class="form-select styled-input">
                                <option value="">General (Not program-specific)</option>
                                @foreach($programs as $prog)
                                    <option value="{{ $prog->id }}">{{ $prog->name }} ({{ $prog->code }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small text-secondary">Semester</label>
                            <select name="semester_id" id="editSemesterSelect" class="form-select styled-input">
                                <option value="">General (Not semester-specific)</option>
                                @foreach($semesters as $sem)
                                    <option value="{{ $sem->id }}">{{ $sem->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Description</label>
                        <textarea name="description" id="editDescriptionTextarea" class="form-control styled-input" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Replace File Attachment (Optional)</label>
                        <input type="file" name="file" class="form-control styled-input">
                        <small class="text-muted mt-1 d-block" id="currentFileStatus">Leave blank to keep existing file.</small>
                    </div>

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-semibold small text-secondary">External URL (Optional)</label>
                            <input type="url" name="external_url" id="editExternalUrlInput" class="form-control styled-input" placeholder="https://...">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold small text-secondary">Visibility</label>
                            <select name="visibility" id="editVisibilitySelect" class="form-select styled-input">
                                <option value="Course">Enrolled Students</option>
                                <option value="Public">Public</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top p-3 px-4" style="border-color: var(--border-subtle) !important;">
                    <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary-glow px-4">
                        <i class="bi bi-save me-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 3. Resource Preview & Details Modal -->
<div class="modal fade" id="previewResourceModal" tabindex="-1" aria-labelledby="previewResourceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-glass">
            <div class="modal-header border-bottom p-4" style="border-color: var(--border-subtle) !important;">
                <div class="d-flex align-items-center gap-2">
                    <div class="modal-header-icon bg-info text-white">
                        <i class="bi bi-file-earmark-text-fill"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="previewTitle" style="color: var(--text-primary);">Resource Preview</h5>
                        <div class="d-flex align-items-center gap-2 mt-1 flex-wrap">
                            <span class="badge bg-primary-subtle text-primary" id="previewTypeBadge">Notes</span>
                            <span class="badge bg-secondary-subtle text-secondary" id="previewCourseBadge">General</span>
                            <span class="badge bg-info-subtle text-info d-none" id="previewProgramBadge">Program</span>
                            <span class="badge bg-secondary-subtle text-secondary d-none" id="previewSemesterBadge">Semester</span>
                            <span class="small text-muted" id="previewCode">#RES-000000</span>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <!-- Description Box -->
                <div class="mb-4">
                    <h6 class="fw-semibold text-secondary small text-uppercase">Description</h6>
                    <div class="p-3 rounded" style="background: var(--bg-input); border: 1px solid var(--border-subtle);" id="previewDescription">
                        No description provided.
                    </div>
                </div>

                <!-- File Info Grid -->
                <div class="row g-3 mb-4">
                    <div class="col-sm-4">
                        <div class="p-3 rounded text-center" style="background: var(--bg-input); border: 1px solid var(--border-subtle);">
                            <div class="text-muted small">File Format</div>
                            <div class="fw-bold mt-1 text-uppercase" id="previewFormat">PDF</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 rounded text-center" style="background: var(--bg-input); border: 1px solid var(--border-subtle);">
                            <div class="text-muted small">File Size</div>
                            <div class="fw-bold mt-1" id="previewSize">1.2 MB</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 rounded text-center" style="background: var(--bg-input); border: 1px solid var(--border-subtle);">
                            <div class="text-muted small">Views / Downloads</div>
                            <div class="fw-bold mt-1" id="previewStats">0 / 0</div>
                        </div>
                    </div>
                </div>

                <!-- External URL row if present -->
                <div id="previewExternalUrlContainer" class="d-none mb-3">
                    <h6 class="fw-semibold text-secondary small text-uppercase">External Web Resource</h6>
                    <a href="#" target="_blank" id="previewExternalUrlLink" class="btn btn-sm btn-ghost w-100 text-start text-truncate">
                        <i class="bi bi-box-arrow-up-right me-1 text-primary"></i> <span id="previewExternalUrlText"></span>
                    </a>
                </div>
            </div>

            <div class="modal-footer border-top p-3 px-4 d-flex justify-content-between" style="border-color: var(--border-subtle) !important;">
                <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Close</button>
                <div class="d-flex gap-2">
                    <a href="#" target="_blank" id="previewOpenTabBtn" class="btn btn-ghost">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Open File
                    </a>
                    <a href="#" id="previewDownloadBtn" class="btn btn-primary-glow">
                        <i class="bi bi-cloud-arrow-down me-1"></i> Download
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4. Delete Confirmation Modal -->
<div class="modal fade" id="deleteResourceModal" tabindex="-1" aria-labelledby="deleteResourceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-glass">
            <div class="modal-header border-bottom p-4" style="border-color: var(--border-subtle) !important;">
                <div class="d-flex align-items-center gap-2">
                    <div class="modal-header-icon bg-danger text-white">
                        <i class="bi bi-trash3-fill"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0 text-danger" id="deleteResourceModalLabel">Delete Learning Resource</h5>
                        <p class="text-secondary small mb-0">This action cannot be undone.</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="deleteResourceForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body p-4 text-center">
                    <i class="bi bi-exclamation-circle text-danger mb-3 d-block" style="font-size: 3rem;"></i>
                    <h6 class="fw-bold mb-2" style="color: var(--text-primary);">Are you sure you want to delete this resource?</h6>
                    <p class="text-secondary small mb-3">
                        <span id="deleteResourceTitle" class="fw-semibold text-dark"></span>
                    </p>
                    <div class="alert alert-warning py-2 small mb-0 text-start">
                        <i class="bi bi-info-circle me-1"></i> The file attachment and download records associated with this resource will be permanently removed.
                    </div>
                </div>

                <div class="modal-footer border-top p-3 px-4" style="border-color: var(--border-subtle) !important;">
                    <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger px-4" style="border-radius: var(--radius-sm);">
                        <i class="bi bi-trash3 me-1"></i> Confirm Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- CSS Styling & Micro-interactions -->
<style>
/* Hero Banner */
.resource-hero-banner {
    background: linear-gradient(135deg, rgba(79, 70, 229, 0.08) 0%, rgba(6, 214, 160, 0.04) 50%, rgba(99, 102, 241, 0.06) 100%);
    border: 1px solid rgba(99, 102, 241, 0.2);
    box-shadow: 0 8px 24px -6px rgba(79, 70, 229, 0.08);
}

.hero-tag {
    background: rgba(79, 70, 229, 0.1);
    border: 1px solid rgba(79, 70, 229, 0.2);
}

.hero-decorative-shape {
    position: absolute;
    right: -40px;
    bottom: -40px;
    width: 220px;
    height: 220px;
    background: radial-gradient(circle, rgba(99, 102, 241, 0.12) 0%, transparent 70%);
    border-radius: 50%;
    z-index: 1;
    pointer-events: none;
}

/* Stat Widgets */
.stat-widget {
    transition: all 0.25s ease;
    border-radius: var(--radius-sm);
}

.stat-widget:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px -4px rgba(79, 70, 229, 0.1);
}

.stat-icon-wrapper {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    flex-shrink: 0;
}

.stat-indigo {
    background: rgba(99, 102, 241, 0.12);
    color: #4f46e5;
}

.stat-emerald {
    background: rgba(16, 185, 129, 0.12);
    color: #10b981;
}

.stat-amber {
    background: rgba(245, 158, 11, 0.12);
    color: #f59e0b;
}

.stat-sky {
    background: rgba(56, 189, 248, 0.12);
    color: #0284c7;
}

.letter-spacing-1 {
    letter-spacing: 0.05em;
    font-size: 0.75rem;
}

/* Filter Bar */
.filter-control-card {
    border-radius: var(--radius);
}

.resource-search-input,
.filter-select {
    background: var(--bg-input);
    border: 1px solid var(--border-subtle);
    color: var(--text-primary);
    border-radius: var(--radius-sm);
    font-size: 0.9rem;
    padding-top: 0.55rem;
    padding-bottom: 0.55rem;
}

.resource-search-input:focus,
.filter-select:focus {
    background: var(--bg-card);
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    color: var(--text-primary);
}

/* Category Pills */
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}

.pill-filter {
    background: var(--bg-input);
    color: var(--text-secondary);
    border: 1px solid var(--border-subtle);
    border-radius: 9999px;
    padding: 6px 14px;
    font-size: 0.82rem;
    font-weight: 500;
    white-space: nowrap;
    transition: all 0.2s ease;
}

.pill-filter:hover {
    background: var(--bg-card);
    border-color: var(--primary);
    color: var(--primary);
}

.pill-filter.active {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: #ffffff;
    border-color: transparent;
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
}

.pill-count {
    background: rgba(0, 0, 0, 0.08);
    color: inherit;
    font-size: 0.7rem;
    font-weight: 600;
}

.pill-filter.active .pill-count {
    background: rgba(255, 255, 255, 0.25);
    color: #ffffff;
}

/* Resource Cards */
.resource-card {
    border-radius: var(--radius);
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    background: var(--bg-card);
    border: 1px solid var(--border-subtle);
    overflow: hidden;
}

.resource-card:hover {
    transform: translateY(-4px);
    border-color: rgba(99, 102, 241, 0.35);
    box-shadow: 0 16px 32px -8px rgba(79, 70, 229, 0.12);
}

.card-accent-bar {
    height: 4px;
    width: 100%;
}

.file-format-emblem {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 1.15rem;
    flex-shrink: 0;
}

/* Type Pill Variants */
.badge-type-notes { background: rgba(99, 102, 241, 0.12); color: #4f46e5; border: 1px solid rgba(99, 102, 241, 0.25); }
.badge-type-lab { background: rgba(16, 185, 129, 0.12); color: #059669; border: 1px solid rgba(16, 185, 129, 0.25); }
.badge-type-presentation { background: rgba(249, 115, 22, 0.12); color: #ea580c; border: 1px solid rgba(249, 115, 22, 0.25); }
.badge-type-questions { background: rgba(245, 158, 11, 0.12); color: #d97706; border: 1px solid rgba(245, 158, 11, 0.25); }
.badge-type-syllabus { background: rgba(6, 182, 212, 0.12); color: #0891b2; border: 1px solid rgba(6, 182, 212, 0.25); }
.badge-type-assignment { background: rgba(236, 72, 153, 0.12); color: #db2777; border: 1px solid rgba(236, 72, 153, 0.25); }
.badge-type-video { background: rgba(139, 92, 246, 0.12); color: #7c3aed; border: 1px solid rgba(139, 92, 246, 0.25); }
.badge-type-default { background: rgba(100, 116, 139, 0.12); color: #475569; border: 1px solid rgba(100, 116, 139, 0.25); }

.course-badge {
    background: rgba(79, 70, 229, 0.08);
    color: var(--primary);
    border: 1px solid rgba(79, 70, 229, 0.2);
    font-weight: 600;
    font-size: 0.75rem;
    padding: 3px 8px;
    border-radius: 6px;
}

.general-badge {
    background: rgba(148, 163, 184, 0.12);
    color: var(--text-secondary);
    border: 1px solid var(--border-subtle);
    font-weight: 500;
    font-size: 0.75rem;
    padding: 3px 8px;
    border-radius: 6px;
}

.resource-code-text {
    font-family: monospace;
    font-size: 0.75rem;
    color: var(--text-muted);
}

.resource-title {
    font-size: 1.05rem;
    font-weight: 700;
    line-height: 1.4;
    color: var(--text-primary);
}

.resource-title-link {
    color: var(--text-primary);
    text-decoration: none;
    transition: color 0.15s ease;
}

.resource-title-link:hover {
    color: var(--primary);
}

.resource-description {
    font-size: 0.85rem;
    color: var(--text-secondary);
    line-height: 1.5;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 2.6em;
}

.meta-counter {
    background: var(--bg-input);
    padding: 2px 7px;
    border-radius: 6px;
    font-size: 0.75rem;
    color: var(--text-secondary);
    border: 1px solid var(--border-subtle);
}

.btn-icon-ghost {
    background: transparent;
    border: none;
    color: var(--text-muted);
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

.btn-icon-ghost:hover {
    background: var(--bg-input);
    color: var(--text-primary);
}

.action-icon-btn {
    width: 36px;
    height: 36px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    flex-shrink: 0;
}

/* Table View Elements */
.table-file-icon {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.resource-table-title {
    color: var(--text-primary);
    font-size: 0.95rem;
}

.resource-table-title:hover {
    color: var(--primary);
}

/* Modals */
.modal-glass {
    background: var(--bg-card);
    border: 1px solid var(--border-subtle);
    border-radius: var(--radius);
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

.modal-header-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.styled-input {
    background: var(--bg-input);
    border: 1px solid var(--border-subtle);
    color: var(--text-primary) !important;
    border-radius: var(--radius-sm);
    font-size: 0.9rem;
    padding: 0.6rem 0.85rem;
}

.styled-input:focus {
    background: var(--bg-card);
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    color: var(--text-primary) !important;
}

/* Custom Dropzone */
.custom-dropzone {
    background: var(--bg-input);
    border: 2px dashed var(--border-subtle);
    border-radius: var(--radius-sm);
    cursor: pointer;
    transition: all 0.2s ease;
}

.custom-dropzone:hover {
    border-color: var(--primary);
    background: rgba(79, 70, 229, 0.03);
}

.file-drop-input {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}

/* View Switcher */
.view-btn.active {
    background: var(--primary);
    color: #ffffff !important;
    border-color: var(--primary);
}

/* Empty State */
.empty-resource-state {
    border-radius: var(--radius);
}

.empty-icon-circle {
    width: 76px;
    height: 76px;
    border-radius: 50%;
    background: rgba(99, 102, 241, 0.1);
    color: var(--primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.2rem;
}
</style>

<!-- JavaScript Interactions -->
<script>
// Switch between Grid and Table views
function switchView(mode) {
    const gridView = document.getElementById('resourcesGridView');
    const tableView = document.getElementById('resourcesTableView');
    const btnGrid = document.getElementById('btnGridView');
    const btnTable = document.getElementById('btnTableView');

    if (mode === 'table') {
        gridView.classList.add('d-none');
        tableView.classList.remove('d-none');
        btnTable.classList.add('active');
        btnGrid.classList.remove('active');
        localStorage.setItem('staff_resources_view', 'table');
    } else {
        tableView.classList.add('d-none');
        gridView.classList.remove('d-none');
        btnGrid.classList.add('active');
        btnTable.classList.remove('active');
        localStorage.setItem('staff_resources_view', 'grid');
    }
}

// Restore saved view preference
document.addEventListener('DOMContentLoaded', function() {
    const savedView = localStorage.getItem('staff_resources_view');
    if (savedView === 'table') {
        switchView('table');
    }
});

// Category Pill Filter handler
function selectType(type) {
    document.getElementById('filterTypeInput').value = type;
    document.getElementById('filterForm').submit();
}

// Custom file drop feedback
function handleFileSelect(input) {
    const feedback = document.getElementById('fileSelectionFeedback');
    const span = document.getElementById('fileNameSpan');
    if (input.files && input.files[0]) {
        span.textContent = input.files[0].name + ' (' + (input.files[0].size / (1024 * 1024)).toFixed(2) + ' MB)';
        feedback.classList.remove('d-none');
    } else {
        feedback.classList.add('d-none');
    }
}

// Preview Modal Data Population
function previewResource(resource, courseName) {
    document.getElementById('previewTitle').textContent = resource.title;
    document.getElementById('previewTypeBadge').textContent = resource.type;
    document.getElementById('previewCourseBadge').textContent = courseName ? courseName : (resource.course ? resource.course.code : 'General');
    document.getElementById('previewCode').textContent = '#' + (resource.resource_code || 'RES-' + resource.id);
    document.getElementById('previewDescription').textContent = resource.description || 'No detailed description provided for this resource.';
    
    const ext = resource.file_type ? resource.file_type.toUpperCase() : (resource.file_path ? resource.file_path.split('.').pop().toUpperCase() : 'URL');
    document.getElementById('previewFormat').textContent = ext;
    
    const size = resource.file_size ? (resource.file_size / 1024).toFixed(2) + ' MB' : (resource.external_url ? 'External Link' : 'N/A');
    document.getElementById('previewSize').textContent = size;
    
    document.getElementById('previewStats').textContent = (resource.view_count || 0) + ' views / ' + (resource.download_count || 0) + ' downloads';
    
    // File open and download buttons
    const openBtn = document.getElementById('previewOpenTabBtn');
    const downloadBtn = document.getElementById('previewDownloadBtn');
    const extUrlContainer = document.getElementById('previewExternalUrlContainer');
    const extUrlLink = document.getElementById('previewExternalUrlLink');
    const extUrlText = document.getElementById('previewExternalUrlText');

    if (resource.file_path) {
        openBtn.href = "{{ asset('storage') }}/" + resource.file_path;
        openBtn.classList.remove('d-none');
        downloadBtn.href = "/staff/resources/" + resource.id + "/download";
        downloadBtn.classList.remove('d-none');
    } else {
        openBtn.classList.add('d-none');
        downloadBtn.classList.add('d-none');
    }

    if (resource.external_url) {
        extUrlContainer.classList.remove('d-none');
        extUrlLink.href = resource.external_url;
        extUrlText.textContent = resource.external_url;
        if (!resource.file_path) {
            openBtn.href = resource.external_url;
            openBtn.classList.remove('d-none');
        }
    } else {
        extUrlContainer.classList.add('d-none');
    }

    // Program and Semester preview badges
    const progBadge = document.getElementById('previewProgramBadge');
    if (resource.program) {
        progBadge.textContent = resource.program.code || resource.program.name;
        progBadge.classList.remove('d-none');
    } else {
        progBadge.classList.add('d-none');
    }

    const semBadge = document.getElementById('previewSemesterBadge');
    if (resource.semester) {
        semBadge.textContent = resource.semester.name;
        semBadge.classList.remove('d-none');
    } else {
        semBadge.classList.add('d-none');
    }

    const modal = new bootstrap.Modal(document.getElementById('previewResourceModal'));
    modal.show();
}

// Auto sync program and semester when course selected
function syncCourseProgramSemester(courseSelect, programSelectId, semesterSelectId) {
    const selectedOption = courseSelect.options[courseSelect.selectedIndex];
    if (selectedOption) {
        const progId = selectedOption.getAttribute('data-program-id');
        const semId = selectedOption.getAttribute('data-semester-id');
        if (progId) {
            const progSelect = document.getElementById(programSelectId);
            if (progSelect) progSelect.value = progId;
        }
        if (semId) {
            const semSelect = document.getElementById(semesterSelectId);
            if (semSelect) semSelect.value = semId;
        }
    }
}

// Edit Modal Data Population
function openEditModal(resource) {
    document.getElementById('editResourceForm').action = "/staff/resources/" + resource.id;
    document.getElementById('editResourceCodeDisplay').textContent = "Updating resource: #" + (resource.resource_code || 'RES-' + resource.id);
    document.getElementById('editTitleInput').value = resource.title || '';
    document.getElementById('editTypeSelect').value = resource.type || '';
    document.getElementById('editCourseSelect').value = resource.course_id || '';
    document.getElementById('editProgramSelect').value = resource.program_id || '';
    document.getElementById('editSemesterSelect').value = resource.semester_id || '';
    document.getElementById('editDescriptionTextarea').value = resource.description || '';
    document.getElementById('editExternalUrlInput').value = resource.external_url || '';
    document.getElementById('editVisibilitySelect').value = resource.visibility || 'Course';

    const fileStatus = document.getElementById('currentFileStatus');
    if (resource.file_path) {
        fileStatus.innerHTML = '<span class="text-success"><i class="bi bi-file-earmark-check"></i> Current file: ' + (resource.file_path.split('/').pop()) + '</span> (Upload new file to replace)';
    } else {
        fileStatus.textContent = 'No file currently attached. You can attach one now.';
    }

    const modal = new bootstrap.Modal(document.getElementById('editResourceModal'));
    modal.show();
}

// Delete Confirmation
function confirmDelete(resourceId, resourceTitle) {
    document.getElementById('deleteResourceForm').action = "/staff/resources/" + resourceId;
    document.getElementById('deleteResourceTitle').textContent = '"' + resourceTitle + '"';
    const modal = new bootstrap.Modal(document.getElementById('deleteResourceModal'));
    modal.show();
}
</script>
@endsection
