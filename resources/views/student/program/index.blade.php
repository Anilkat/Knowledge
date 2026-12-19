@extends('layouts.app')
@section('title', $program->name . ' — Academic Program')

@section('content')
<!-- Header Banner -->
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="hero-banner p-4" style="background: linear-gradient(135deg, rgba(79, 70, 229, 0.12) 0%, rgba(6, 214, 160, 0.08) 100%); border: 1px solid var(--border-subtle); border-radius: 20px;">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-primary text-white px-3 py-1 rounded-pill" style="font-size: 0.76rem; letter-spacing: 0.03em;">
                            <i class="bi bi-mortarboard-fill me-1"></i> ENROLLED PROGRAM
                        </span>
                        @if($isCivil)
                            <!-- <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 rounded-pill" style="font-size: 0.74rem;">
                                <i class="bi bi-shield-check me-1"></i> Civil Engineering Program Access Active
                            </span> -->
                        @endif
                        <!-- <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.74rem;">
                            {{ $program->code }}
                        </span> -->
                    </div>

                    <h2 class="h3 fw-bold mb-1" style="color: var(--text-primary);">
                        {{ $program->name }}
                    </h2>
                    <p class="text-secondary mb-0 small">
                        <i class="bi bi-building me-1 text-primary"></i> {{ $program->department->name ?? 'Civil Engineering Department' }} &bull; 
                        <i class="bi bi-clock-history me-1 ms-2 text-primary"></i> {{ $program->duration_years }} Years Duration &bull;
                        <i class="bi bi-journal-bookmark me-1 ms-2 text-primary"></i> {{ $totalCourses }} Curriculum Courses
                    </p>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('student.study-resources.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1">
                        <i class="bi bi-folder2-open"></i> Study Resources
                    </a>
                    <a href="{{ route('student.assignments.index') }}" class="btn btn-primary-glow btn-sm rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1">
                        <i class="bi bi-pencil-square"></i> Assignments
                    </a>
                </div>
            </div>

            @if($isCivil)
                <!-- <div class="alert alert-info mt-3 mb-0 d-flex align-items-center gap-2 py-2 px-3 rounded-3" style="background: rgba(37, 99, 235, 0.08); border: 1px solid rgba(37, 99, 235, 0.2); font-size: 0.82rem; color: #1e40af;">
                    <i class="bi bi-info-circle-fill text-primary fs-6"></i>
                    <div>
                 <strong>Enrollment Policy:</strong> As an enrolled student in Civil Engineering, your academic access is scoped strictly to the <strong>Civil Engineering</strong> curriculum, courses, assignments, and learning resources. 
                    </div> 
                </div> -->
            @endif
        </div>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6 animate-in">
        <div class="glass-card p-3 d-flex align-items-center gap-3">
            <div class="p-3 rounded-4" style="background: rgba(99, 102, 241, 0.12); color: #6366f1; font-size: 1.5rem;">
                <i class="bi bi-journal-check"></i>
            </div>
            <div>
                <span class="text-secondary small d-block">Curriculum Courses</span>
                <span class="h4 fw-bold mb-0" style="color: var(--text-primary);">{{ $totalCourses }}</span>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 animate-in">
        <div class="glass-card p-3 d-flex align-items-center gap-3">
            <div class="p-3 rounded-4" style="background: rgba(6, 214, 160, 0.12); color: #059669; font-size: 1.5rem;">
                <i class="bi bi-award"></i>
            </div>
            <div>
                <span class="text-secondary small d-block">Total Credits</span>
                <span class="h4 fw-bold mb-0" style="color: var(--text-primary);">{{ $totalCredits }}</span>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 animate-in">
        <div class="glass-card p-3 d-flex align-items-center gap-3">
            <div class="p-3 rounded-4" style="background: rgba(245, 158, 11, 0.12); color: #d97706; font-size: 1.5rem;">
                <i class="bi bi-calendar-event"></i>
            </div>
            <div>
                <span class="text-secondary small d-block">Current Semester</span>
                <span class="h4 fw-bold mb-0" style="color: var(--text-primary);">{{ Auth::user()->student?->semester ?: '1st Semester' }}</span>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 animate-in">
        <div class="glass-card p-3 d-flex align-items-center gap-3">
            <div class="p-3 rounded-4" style="background: rgba(59, 130, 246, 0.12); color: #2563eb; font-size: 1.5rem;">
                <i class="bi bi-patch-check"></i>
            </div>
            <div>
                <span class="text-secondary small d-block">Enrollment Status</span>
                <span class="badge bg-success text-white px-2 py-1" style="font-size: 0.78rem;">Active Enrolled</span>
            </div>
        </div>
    </div>
</div>

<!-- Main Curriculum & Content Grid -->
<div class="row g-4 mb-4">
    <!-- Left: Semester Curriculum -->
    <div class="col-lg-8 animate-in">
        <div class="glass-card h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0" style="color: var(--text-primary);">
                    <i class="bi bi-diagram-3 text-primary me-2"></i> Semester-wise Curriculum & Courses
                </h5>
                <span class="badge bg-light text-secondary border small">{{ count($coursesBySemester) }} Semesters</span>
            </div>
            <p class="text-secondary small mb-4">
                Explore the prescribed courses, credit weights, and course modules for your program.
            </p>

            @forelse($coursesBySemester as $semesterName => $courses)
                <div class="mb-4">
                    <div class="d-flex align-items-center gap-2 pb-2 mb-2 border-bottom" style="border-color: var(--border-subtle) !important;">
                        <span class="badge bg-primary text-white rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                            {{ $semesterName }}
                        </span>
                        <span class="text-muted small">({{ $courses->sum('credits') }} Credits &bull; {{ $courses->count() }} Courses)</span>
                    </div>

                    <div class="row g-2">
                        @foreach($courses as $course)
                            <div class="col-md-6">
                                <div class="p-3 rounded-3" style="background: var(--bg-input, #f8fafc); border: 1px solid var(--border-subtle, #e2e8f0); transition: all 0.2s;">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <span class="font-monospace small fw-bold text-primary">{{ $course->code }}</span>
                                        <span class="badge bg-secondary-subtle text-secondary" style="font-size: 0.7rem;">{{ $course->credits }} Credits</span>
                                    </div>
                                    <h6 class="fw-bold mb-1" style="color: var(--text-primary); font-size: 0.92rem;">
                                        {{ $course->name }}
                                    </h6>
                                    <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top" style="border-color: rgba(0,0,0,0.05) !important;">
                                        <small class="text-muted" style="font-size: 0.75rem;">
                                            <i class="bi bi-mortarboard me-1"></i> Core Subject
                                        </small>
                                        <a href="{{ route('student.study-resources.index') }}" class="small text-primary text-decoration-none fw-semibold" style="font-size: 0.75rem;">
                                            Resources <i class="bi bi-chevron-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="bi bi-journal-x fs-1 text-muted d-block mb-2"></i>
                    <p class="text-secondary small">No curriculum courses currently configured for this program.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Right: Program Study Resources & Assignments -->
    <div class="col-lg-4 animate-in">
        <!-- Related Resources -->
        <div class="glass-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0" style="color: var(--text-primary);">
                    <i class="bi bi-folder2-open text-primary me-2"></i> Program Study Materials
                </h6>
                <a href="{{ route('student.study-resources.index') }}" class="small text-primary text-decoration-none fw-semibold">View All</a>
            </div>

            @forelse($studyResources as $res)
                <div class="p-3 rounded-3 mb-2" style="background: var(--bg-input, #f8fafc); border: 1px solid var(--border-subtle, #e2e8f0);">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <span class="badge bg-primary-subtle text-primary" style="font-size: 0.68rem;">{{ $res->type }}</span>
                        <small class="text-muted" style="font-size: 0.7rem;">{{ $res->created_at?->diffForHumans() }}</small>
                    </div>
                    <a href="{{ route('student.study-resources.show', $res->id) }}" class="fw-bold text-decoration-none d-block text-truncate" style="color: var(--text-primary); font-size: 0.88rem;">
                        {{ $res->title }}
                    </a>
                </div>
            @empty
                <p class="text-secondary small mb-0">No resources uploaded for this program yet.</p>
            @endforelse
        </div>

        <!-- Related Assignments -->
        <div class="glass-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0" style="color: var(--text-primary);">
                    <i class="bi bi-pencil-square text-warning me-2"></i> Program Assignments
                </h6>
                <a href="{{ route('student.assignments.index') }}" class="small text-primary text-decoration-none fw-semibold">View All</a>
            </div>

            @forelse($assignments as $assign)
                <div class="p-3 rounded-3 mb-2" style="background: var(--bg-input, #f8fafc); border: 1px solid var(--border-subtle, #e2e8f0);">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge bg-warning-subtle text-dark" style="font-size: 0.68rem;">Due: {{ $assign->due_date ? \Carbon\Carbon::parse($assign->due_date)->format('M d') : 'N/A' }}</span>
                        <span class="text-muted" style="font-size: 0.72rem;">{{ $assign->total_marks }} Marks</span>
                    </div>
                    <a href="{{ route('student.assignments.show', $assign->id) }}" class="fw-bold text-decoration-none d-block text-truncate" style="color: var(--text-primary); font-size: 0.88rem;">
                        {{ $assign->title }}
                    </a>
                </div>
            @empty
                <p class="text-secondary small mb-0">No active assignments for this program.</p>
            @endforelse
        </div>

        <!-- Program Contact & Department Info -->
        <div class="glass-card p-4">
            <h6 class="fw-bold mb-3" style="color: var(--text-primary);">
                <i class="bi bi-info-circle text-primary me-2"></i> Department Information
            </h6>
            <div class="small text-secondary mb-2">
                <strong class="text-dark d-block">Department Name:</strong>
                {{ $program->department->name ?? 'Civil Engineering' }}
            </div>
            <div class="small text-secondary mb-2">
                <strong class="text-dark d-block">Academic Code:</strong>
                <span class="font-monospace">{{ $program->department->code ?? 'CE' }}</span>
            </div>
            <div class="small text-secondary mb-0">
                <strong class="text-dark d-block">Student Support:</strong>
                Academic administration desk &bull; Mon - Fri (9:00 AM - 5:00 PM)
            </div>
        </div>
    </div>
</div>
@endsection
