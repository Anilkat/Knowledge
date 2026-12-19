@extends('layouts.app')
@section('title', 'Course Assigned Dashboard')

@section('content')
<div class="courses-dashboard-wrapper animate-in">
    <!-- Top Hero Banner -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="glass-card course-hero-banner p-4 position-relative overflow-hidden" style="background: linear-gradient(135deg, rgba(79, 70, 229, 0.12) 0%, rgba(6, 214, 160, 0.08) 100%); border: 1px solid rgba(99, 102, 241, 0.22); border-radius: var(--radius);">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative" style="z-index: 2;">
                    <div>
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2" style="background: rgba(99, 102, 241, 0.12); border: 1px solid rgba(99, 102, 241, 0.25);">
                            <i class="bi bi-mortarboard-fill text-primary"></i>
                            <span class="small fw-semibold text-primary">
                                {{ $programName }} • Faculty Dashboard
                            </span>
                        </div>
                        <h1 class="h3 fw-bold mb-1" style="color: var(--text-primary); letter-spacing: -0.02em;">
                            Course Assigned Dashboard
                        </h1> 
                        <!-- <p class="text-secondary mb-0 small" style="max-width: 680px;">
                            Manage your assigned teaching curriculum, distribute course learning resources, publish student assignments, and track class progress.
                        </p> -->
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <!-- View Toggle -->
                        <div class="btn-group view-toggle-group me-1" role="group" aria-label="View toggle">
                            <button type="button" class="btn btn-sm btn-outline-secondary active" id="btnGridView" title="Grid View" onclick="switchCourseView('grid')">
                                <i class="bi bi-grid-fill"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="btnTableView" title="Table View" onclick="switchCourseView('table')">
                                <i class="bi bi-list-ul"></i>
                            </button>
                        </div>

                        <!-- Manage Courses Modal Trigger -->
                        <button type="button" class="btn btn-sm btn-outline-primary fw-semibold d-inline-flex align-items-center gap-1.5 px-3 py-2 rounded-pill" data-bs-toggle="modal" data-bs-target="#manageCoursesModal">
                            <i class="bi bi-gear-fill"></i>
                            <span>Manage Assigned Courses</span>
                        </button>

                        <!-- Upload Resource Button -->
                        <a href="{{ route('staff.resources.create') }}" class="btn btn-sm btn-primary-glow d-inline-flex align-items-center gap-1.5 px-3 py-2 rounded-pill">
                            <i class="bi bi-cloud-arrow-up-fill"></i>
                            <span>Upload Material</span>
                        </a>
                    </div>
                </div>

                <!-- Decorative blur element -->
                <div style="position: absolute; right: -40px; top: -40px; width: 180px; height: 180px; background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, transparent 70%); pointer-events: none;"></div>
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
        <!-- Stat 1: Assigned Courses -->
        <div class="col-sm-6 col-xl-3">
            <div class="glass-card course-stat-card h-100 p-3 d-flex align-items-center gap-3">
                <div class="stat-icon-wrapper stat-indigo">
                    <i class="bi bi-journal-bookmark-fill"></i>
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="text-secondary small fw-medium text-uppercase letter-spacing-1">Teaching Courses</div>
                    <div class="h4 fw-bold mb-0 text-truncate" style="color: var(--text-primary);">{{ number_format($totalAssignedCourses) }}</div>
                    <div class="text-muted small text-truncate">{{ $totalCredits }} Total Credits</div>
                </div>
            </div>
        </div>

        <!-- Stat 2: Enrolled Students -->
        <div class="col-sm-6 col-xl-3">
            <div class="glass-card course-stat-card h-100 p-3 d-flex align-items-center gap-3">
                <div class="stat-icon-wrapper stat-emerald">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="text-secondary small fw-medium text-uppercase letter-spacing-1">Enrolled Students</div>
                    <div class="h4 fw-bold mb-0 text-truncate" style="color: var(--text-primary);">{{ number_format($totalStudents) }}</div>
                    <div class="text-muted small text-truncate">Active in <br/>{{ $programName }}</div>
                </div>
            </div>
        </div>

        <!-- Stat 3: Learning Materials -->
        <div class="col-sm-6 col-xl-3">
            <div class="glass-card course-stat-card h-100 p-3 d-flex align-items-center gap-3">
                <div class="stat-icon-wrapper stat-amber">
                    <i class="bi bi-folder2-open"></i>
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="text-secondary small fw-medium text-uppercase letter-spacing-1">Course Materials</div>
                    <div class="h4 fw-bold mb-0 text-truncate" style="color: var(--text-primary);">{{ number_format($totalResources) }}</div>
                    <div class="text-muted small text-truncate">Notes, Lab Manuals & Slides</div>
                </div>
            </div>
        </div>

        <!-- Stat 4: Active Assignments -->
        <div class="col-sm-6 col-xl-3">
            <div class="glass-card course-stat-card h-100 p-3 d-flex align-items-center gap-3">
                <div class="stat-icon-wrapper stat-rose">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="text-secondary small fw-medium text-uppercase letter-spacing-1">Assignments</div>
                    <div class="h4 fw-bold mb-0 text-truncate" style="color: var(--text-primary);">{{ number_format($totalAssignments) }}</div>
                    <div class="text-muted small text-truncate">Tasks & Submissions</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="glass-card p-3 mb-4">
        <form method="GET" action="{{ route('staff.courses.index') }}" class="row g-2 align-items-center" id="courseFilterForm">
            <!-- Search Input -->
            <div class="col-md-5 col-12">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-transparent border-end-0" style="color: var(--text-muted);"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" id="courseSearchInput" class="form-control border-start-0 ps-0" placeholder="Search by course code or title..." value="{{ request('search') }}">
                    @if(request('search'))
                        <a href="{{ route('staff.courses.index', request()->except('search')) }}" class="input-group-text bg-transparent text-secondary text-decoration-none">
                            <i class="bi bi-x-circle-fill"></i>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Semester Filter Dropdown -->
            <div class="col-md-4 col-sm-6 col-12">
                <div class="input-group input-group-sm">
                    <label class="input-group-text bg-transparent" for="semesterSelect"><i class="bi bi-calendar3 me-1"></i> Semester</label>
                    <select name="semester_id" id="semesterSelect" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="all">All Semesters</option>
                        @foreach($semesters as $sem)
                            <option value="{{ $sem->id }}" {{ request('semester_id') == $sem->id ? 'selected' : '' }}>
                                {{ $sem->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="col-md-3 col-sm-6 col-12 d-flex justify-content-md-end gap-2">
                <button type="submit" class="btn btn-sm btn-primary px-3 rounded-pill">
                    <i class="bi bi-funnel-fill me-1"></i> Filter
                </button>
                <!-- @if(request('search') || request('semester_id'))
                    <a href="{{ route('staff.courses.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-2.5" title="Reset Filters">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif -->
            </div>
        </form>

        <!-- Semester Quick Filter Pills -->
        <div class="d-flex align-items-center gap-1.5 mt-3 pt-2 border-top flex-wrap" style="border-color: var(--border-subtle) !important;">
            <span class="small text-muted me-1"><i class="bi bi-tags-fill me-1"></i>Quick Semesters:</span>
            <a href="{{ route('staff.courses.index', array_merge(request()->except('semester_id', 'page'), ['semester_id' => 'all'])) }}" class="badge text-decoration-none rounded-pill px-2.5 py-1.5 {{ empty(request('semester_id')) || request('semester_id') === 'all' ? 'bg-primary text-white' : 'bg-light text-secondary border' }}">
                All ({{ $totalAssignedCourses }})
            </a>
            @foreach($semesters as $sem)
                <a href="{{ route('staff.courses.index', array_merge(request()->except('semester_id', 'page'), ['semester_id' => $sem->id])) }}" class="badge text-decoration-none rounded-pill px-2.5 py-1.5 {{ request('semester_id') == $sem->id ? 'bg-primary text-white' : 'bg-light text-secondary border' }}">
                    {{ $sem->name }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Grid View of Courses -->
    <div id="coursesGridView" class="row g-4">
        @forelse($courses as $course)
        <div class="col-xl-4 col-md-6 animate-in course-card-col">
            <div class="glass-card h-100 course-card position-relative d-flex flex-column overflow-hidden">
                <!-- Top Card Header -->
                <div class="p-3.5 pb-2 d-flex align-items-center justify-content-between gap-2 border-bottom" style="border-color: var(--border-subtle) !important;">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge font-monospace text-primary px-2.5 py-1.5 rounded-pill" style="background: rgba(99, 102, 241, 0.12); border: 1px solid rgba(99, 102, 241, 0.25); font-size: 0.8rem; font-weight: 700;">
                            {{ $course->code }}
                        </span>
                        <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1" style="font-size: 0.73rem;">
                            <i class="bi bi-calendar3 me-1 text-primary"></i>{{ $course->semester->name ?? 'Semester ' . $course->semester_id }}
                        </span>
                    </div>
                    <span class="d-inline-flex align-items-center gap-1.5 small text-success fw-medium" style="font-size: 0.72rem;">
                        <span class="pulse-dot"></span> Active
                    </span>
                </div>

                <!-- Card Body -->
                <div class="card-body p-3.5 d-flex flex-column flex-grow-1">
                    <h5 class="card-title fw-bold mb-1.5 text-truncate-2" style="color: var(--text-primary); font-size: 1.05rem; line-height: 1.4;">
                        {{ $course->name }}
                    </h5>
                    
                    <p class="text-secondary small mb-3 d-flex align-items-center gap-2">
                        <span class="text-truncate">
                            <i class="bi bi-mortarboard me-1 text-primary"></i> {{ $course->program->name ?? $programName }}
                        </span>
                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill ms-auto" style="font-size: 0.72rem;">
                            {{ $course->credits }} Credits
                        </span>
                    </p>

                    <!-- Course Micro-Analytics Row -->
                    <div class="course-metrics-row mb-3 p-2.5 rounded-3 d-flex justify-content-between align-items-center gap-2" style="background: rgba(241, 245, 249, 0.6); border: 1px solid var(--border-subtle);">
                        <div class="text-center flex-grow-1">
                            <div class="fw-bold fs-6" style="color: var(--text-primary);">{{ $course->students_count }}</div>
                            <div class="text-muted" style="font-size: 0.68rem; text-transform: uppercase;">Students</div>
                        </div>
                        <div class="vr opacity-25"></div>
                        <div class="text-center flex-grow-1">
                            <div class="fw-bold fs-6 text-primary">{{ $course->learning_resources_count }}</div>
                            <div class="text-muted" style="font-size: 0.68rem; text-transform: uppercase;">Materials</div>
                        </div>
                        <div class="vr opacity-25"></div>
                        <div class="text-center flex-grow-1">
                            <div class="fw-bold fs-6 text-success">{{ $course->assignments_count }}</div>
                            <div class="text-muted" style="font-size: 0.68rem; text-transform: uppercase;">Tasks</div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2 mt-auto pt-2">
                        <a href="{{ route('staff.resources.index', ['course_id' => $course->id]) }}" class="btn btn-sm btn-outline-secondary flex-grow-1 rounded-pill d-inline-flex align-items-center justify-content-center gap-1" style="font-size: 0.78rem;">
                            <i class="bi bi-folder2-open text-primary"></i>
                            <span>Resources</span>
                            @if($course->learning_resources_count > 0)
                                <span class="badge bg-primary text-white rounded-pill ms-1" style="font-size: 0.65rem;">{{ $course->learning_resources_count }}</span>
                            @endif
                        </a>
                        <a href="{{ route('staff.assignments.index', ['course_id' => $course->id]) }}" class="btn btn-sm btn-outline-secondary flex-grow-1 rounded-pill d-inline-flex align-items-center justify-content-center gap-1" style="font-size: 0.78rem;">
                            <i class="bi bi-pencil-square text-success"></i>
                            <span>Assignments</span>
                            @if($course->assignments_count > 0)
                                <span class="badge bg-success text-white rounded-pill ms-1" style="font-size: 0.65rem;">{{ $course->assignments_count }}</span>
                            @endif
                        </a>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-circle p-1 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" data-bs-toggle="modal" data-bs-target="#courseDetailsModal{{ $course->id }}" title="View Course Details">
                            <i class="bi bi-info-circle-fill"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Course Details Modal -->
        <div class="modal fade" id="courseDetailsModal{{ $course->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $course->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content glass-card border-0" style="border-radius: var(--radius); box-shadow: 0 20px 40px rgba(0,0,0,0.2);">
                    <div class="modal-header border-bottom pb-3" style="border-color: var(--border-subtle) !important;">
                        <div>
                            <span class="badge font-monospace text-primary px-2 py-1 rounded-pill mb-1" style="background: rgba(99, 102, 241, 0.12); border: 1px solid rgba(99, 102, 241, 0.25);">
                                {{ $course->code }}
                            </span>
                            <h5 class="modal-title fw-bold" id="modalLabel{{ $course->id }}" style="color: var(--text-primary);">{{ $course->name }}</h5>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                        <div class="d-flex flex-column gap-2 mb-3">
                            <div class="d-flex justify-content-between p-2 rounded-2 bg-light">
                                <span class="text-secondary small"><i class="bi bi-diagram-3 text-primary me-1"></i> Program</span>
                                <span class="fw-semibold small" style="color: var(--text-primary);">{{ $course->program->name ?? $programName }}</span>
                            </div>
                            <div class="d-flex justify-content-between p-2 rounded-2 bg-light">
                                <span class="text-secondary small"><i class="bi bi-calendar3 text-primary me-1"></i> Semester</span>
                                <span class="fw-semibold small" style="color: var(--text-primary);">{{ $course->semester->name ?? 'Semester ' . $course->semester_id }}</span>
                            </div>
                            <div class="d-flex justify-content-between p-2 rounded-2 bg-light">
                                <span class="text-secondary small"><i class="bi bi-award text-warning me-1"></i> Academic Credits</span>
                                <span class="fw-semibold small text-warning-emphasis">{{ $course->credits }} Credits</span>
                            </div>
                            <div class="d-flex justify-content-between p-2 rounded-2 bg-light">
                                <span class="text-secondary small"><i class="bi bi-people text-info me-1"></i> Class Enrollment</span>
                                <span class="fw-semibold small text-info">{{ $course->students_count }} Active Students</span>
                            </div>
                        </div>

                        <div class="p-3 rounded-3 mb-3" style="background: rgba(99, 102, 241, 0.05); border: 1px dashed rgba(99, 102, 241, 0.3);">
                            <h6 class="fw-bold mb-1 small text-primary"><i class="bi bi-journal-text me-1"></i> Syllabus & Delivery Highlights</h6>
                            <p class="text-secondary mb-0" style="font-size: 0.8rem; line-height: 1.5;">
                                Standard curriculum delivery including classroom theory, laboratory experiments, continuous formative assessments, and semester examination preparations.
                            </p>
                        </div>

                        <div class="row g-2">
                            <div class="col-6">
                                <a href="{{ route('staff.resources.create', ['course_id' => $course->id]) }}" class="btn btn-sm btn-outline-primary w-100 rounded-pill py-2">
                                    <i class="bi bi-cloud-arrow-up me-1"></i> Upload File
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('staff.assignments.create', ['course_id' => $course->id]) }}" class="btn btn-sm btn-primary-glow w-100 rounded-pill py-2">
                                    <i class="bi bi-plus-circle me-1"></i> Add Task
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 animate-in">
            <div class="glass-card text-center p-5">
                <div class="mb-3 d-inline-flex p-3 rounded-circle" style="background: rgba(99, 102, 241, 0.1);">
                    <i class="bi bi-journal-x" style="font-size: 2.5rem; color: var(--primary);"></i>
                </div>
                <h4 class="fw-bold mb-1" style="color: var(--text-primary);">No Courses Found</h4>
                <p class="text-secondary mb-4 mx-auto" style="max-width: 500px;">
                    No courses match your active search or filter criteria. You can reset filters or assign curriculum courses to your teaching roster.
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('staff.courses.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-2">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filters
                    </a>
                    <button type="button" class="btn btn-sm btn-primary-glow rounded-pill px-3 py-2" data-bs-toggle="modal" data-bs-target="#manageCoursesModal">
                        <i class="bi bi-gear-fill me-1"></i> Manage Courses
                    </button>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Table View of Courses -->
    <div id="coursesTableView" class="glass-card p-0 overflow-hidden mb-4" style="display: none;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="background: transparent;">
                <thead style="background: rgba(241, 245, 249, 0.6); border-bottom: 1px solid var(--border-subtle);">
                    <tr>
                        <th class="ps-3 py-3 text-secondary small fw-bold">Course Code</th>
                        <th class="py-3 text-secondary small fw-bold">Title & Program</th>
                        <th class="py-3 text-secondary small fw-bold">Semester</th>
                        <th class="py-3 text-secondary small fw-bold text-center">Credits</th>
                        <th class="py-3 text-secondary small fw-bold text-center">Students</th>
                        <th class="py-3 text-secondary small fw-bold text-center">Materials</th>
                        <th class="py-3 text-secondary small fw-bold text-center">Tasks</th>
                        <th class="pe-3 py-3 text-secondary small fw-bold text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                    <tr style="border-bottom: 1px solid var(--border-subtle);">
                        <td class="ps-3">
                            <span class="badge font-monospace text-primary px-2.5 py-1.5 rounded-pill" style="background: rgba(99, 102, 241, 0.12); border: 1px solid rgba(99, 102, 241, 0.25);">
                                {{ $course->code }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-bold" style="color: var(--text-primary);">{{ $course->name }}</div>
                            <div class="text-secondary small">{{ $course->program->name ?? $programName }}</div>
                        </td>
                        <td>
                            <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1">
                                <i class="bi bi-calendar3 me-1 text-primary"></i>{{ $course->semester->name ?? 'Semester ' . $course->semester_id }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill">
                                {{ $course->credits }} Cr
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="fw-semibold small" style="color: var(--text-primary);">{{ $course->students_count }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">
                                {{ $course->learning_resources_count }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">
                                {{ $course->assignments_count }}
                            </span>
                        </td>
                        <td class="pe-3 text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('staff.resources.index', ['course_id' => $course->id]) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-2.5" title="Resources">
                                    <i class="bi bi-folder2-open text-primary"></i>
                                </a>
                                <a href="{{ route('staff.assignments.index', ['course_id' => $course->id]) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-2.5" title="Assignments">
                                    <i class="bi bi-pencil-square text-success"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2.5" data-bs-toggle="modal" data-bs-target="#courseDetailsModal{{ $course->id }}" title="Details">
                                    <i class="bi bi-info-circle"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            No courses found matching your criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($courses->hasPages())
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 pt-2">
        <div class="text-secondary small">
            Showing <strong>{{ $courses->firstItem() }}</strong> to <strong>{{ $courses->lastItem() }}</strong> of <strong>{{ $courses->total() }}</strong> courses
        </div>
        <div>
            {{ $courses->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>

<!-- Modal: Manage Assigned Courses -->
<div class="modal fade" id="manageCoursesModal" tabindex="-1" aria-labelledby="manageCoursesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content glass-card border-0" style="border-radius: var(--radius); box-shadow: 0 20px 40px rgba(0,0,0,0.25);">
            <form method="POST" action="{{ route('staff.courses.assign') }}">
                @csrf
                <div class="modal-header border-bottom pb-3" style="border-color: var(--border-subtle) !important;">
                    <div>
                        <div class="d-inline-flex align-items-center gap-1.5 px-2 py-0.5 rounded-pill mb-1 small text-primary" style="background: rgba(99, 102, 241, 0.1);">
                            <i class="bi bi-gear-fill"></i> Teaching Load Management
                        </div>
                        <h5 class="modal-title fw-bold" id="manageCoursesModalLabel" style="color: var(--text-primary);">
                            Select Your Assigned Courses
                        </h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body py-3" style="max-height: 65vh; overflow-y: auto;">
                    <p class="text-secondary small mb-3">
                        Choose the courses from <strong>{{ $programName }}</strong> that you are actively teaching. Selected courses will appear on your dashboard, learning materials center, and assignments management.
                    </p>

                    <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                        <span class="small fw-semibold text-secondary">Curriculum Course List ({{ $availableCourses->count() }} Available)</span>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-link text-decoration-none p-0 small" onclick="toggleAllCourses(true)">Select All</button>
                            <span class="text-muted">•</span>
                            <button type="button" class="btn btn-sm btn-link text-decoration-none p-0 small text-danger" onclick="toggleAllCourses(false)">Deselect All</button>
                        </div>
                    </div>

                    <div class="list-group list-group-flush border rounded-3 overflow-hidden" style="border-color: var(--border-subtle) !important;">
                        @foreach($availableCourses as $avCourse)
                        <label class="list-group-item list-group-item-action d-flex align-items-center gap-3 p-3 course-select-item" style="cursor: pointer; background: transparent; border-color: var(--border-subtle);">
                            <input class="form-check-input flex-shrink-0 course-checkbox" type="checkbox" name="course_ids[]" value="{{ $avCourse->id }}" {{ in_array($avCourse->id, $assignedCourseIds) ? 'checked' : '' }} style="width: 1.25rem; height: 1.25rem; cursor: pointer;">
                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                    <span class="badge font-monospace text-primary px-2 py-0.5 rounded-pill" style="background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.2);">
                                        {{ $avCourse->code }}
                                    </span>
                                    <span class="badge bg-light text-secondary border rounded-pill px-2 py-0.5" style="font-size: 0.72rem;">
                                        {{ $avCourse->semester->name ?? 'Semester ' . $avCourse->semester_id }}
                                    </span>
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2 py-0.5" style="font-size: 0.72rem;">
                                        {{ $avCourse->credits }} Credits
                                    </span>
                                </div>
                                <div class="fw-bold text-truncate" style="color: var(--text-primary); font-size: 0.95rem;">
                                    {{ $avCourse->name }}
                                </div>
                                <div class="text-secondary small text-truncate">
                                    {{ $avCourse->program->name ?? $programName }}
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="modal-footer border-top pt-3" style="border-color: var(--border-subtle) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary-glow rounded-pill px-4">
                        <i class="bi bi-check2-circle me-1"></i> Save Assigned Courses
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Course Dashboard Styling */
.course-stat-card {
    background: var(--bg-card);
    border: 1px solid var(--border-subtle);
    border-radius: var(--radius-sm);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.course-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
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
    color: #ffffff;
}
.stat-indigo {
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
}
.stat-emerald {
    background: linear-gradient(135deg, #059669, #10b981);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
}
.stat-amber {
    background: linear-gradient(135deg, #d97706, #f59e0b);
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
}
.stat-rose {
    background: linear-gradient(135deg, #e11d48, #f43f5e);
    box-shadow: 0 4px 12px rgba(225, 29, 72, 0.3);
}

.course-card {
    background: var(--bg-card);
    border: 1px solid var(--border-subtle);
    border-radius: var(--radius);
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease, border-color 0.25s ease;
}
.course-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 32px rgba(79, 70, 229, 0.12);
    border-color: rgba(99, 102, 241, 0.35);
}

.text-truncate-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.pulse-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10b981;
    display: inline-block;
    box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    animation: pulseGlow 1.8s infinite;
}

@keyframes pulseGlow {
    0% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    }
    70% {
        transform: scale(1);
        box-shadow: 0 0 0 6px rgba(16, 185, 129, 0);
    }
    100% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
    }
}

.letter-spacing-1 {
    letter-spacing: 0.05em;
}

.course-select-item:hover {
    background: rgba(99, 102, 241, 0.04) !important;
}
</style>

<script>
function switchCourseView(view) {
    const gridView = document.getElementById('coursesGridView');
    const tableView = document.getElementById('coursesTableView');
    const btnGrid = document.getElementById('btnGridView');
    const btnTable = document.getElementById('btnTableView');

    if (view === 'grid') {
        gridView.style.display = 'flex';
        tableView.style.display = 'none';
        btnGrid.classList.add('active');
        btnTable.classList.remove('active');
        localStorage.setItem('staff_courses_view', 'grid');
    } else {
        gridView.style.display = 'none';
        tableView.style.display = 'block';
        btnTable.classList.add('active');
        btnGrid.classList.remove('active');
        localStorage.setItem('staff_courses_view', 'table');
    }
}

function toggleAllCourses(checked) {
    const checkboxes = document.querySelectorAll('.course-checkbox');
    checkboxes.forEach(cb => cb.checked = checked);
}

// Restore saved view on load
document.addEventListener('DOMContentLoaded', function() {
    const savedView = localStorage.getItem('staff_courses_view');
    if (savedView === 'table') {
        switchCourseView('table');
    }
});
</script>
@endsection
