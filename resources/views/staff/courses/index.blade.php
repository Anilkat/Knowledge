@extends('layouts.app')
@section('title', 'My Courses')

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="glass-card" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(6, 214, 160, 0.1)); border-color: rgba(99, 102, 241, 0.25);">
            <div class="card-body p-4">
                <h2 class="h4 mb-1" style="font-weight: 800; color: var(--text-primary);">My Assigned Courses</h2>
                <p class="text-secondary mb-0">Manage your course materials, assignments, and students.</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    @forelse($courses as $course)
    <div class="col-md-4 animate-in">
        <div class="glass-card h-100 feature-card position-relative overflow-hidden">
            <div class="card-body">
                <span class="badge" style="background: rgba(99,102,241,0.2); color: #818cf8; position: absolute; top: 15px; right: 15px;">{{ $course->code }}</span>
                <div class="feature-icon mb-3">
                    <i class="bi bi-journal-bookmark" style="font-size: 2rem; color: var(--primary);"></i>
                </div>
                <h5 class="card-title text-white mb-2">{{ $course->name }}</h5>
                <p class="text-secondary small mb-3">
                    <i class="bi bi-diagram-3"></i> {{ $course->program->name ?? 'N/A' }} <br>
                    <i class="bi bi-clock"></i> {{ $course->semester->name ?? 'N/A' }} <br>
                    <i class="bi bi-star"></i> {{ $course->credits }} Credits
                </p>
                <div class="d-flex gap-2 mt-auto">
                    <a href="{{ route('staff.resources.index', ['course_id' => $course->id]) }}" class="btn btn-sm btn-outline-light w-100" style="border-radius: 8px;">
                        <i class="bi bi-folder2-open"></i> Resources
                    </a>
                    <a href="{{ route('staff.assignments.index', ['course_id' => $course->id]) }}" class="btn btn-sm btn-primary-glow w-100" style="border-radius: 8px;">
                        <i class="bi bi-pencil-square"></i> Assignments
                    </a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 animate-in">
        <div class="glass-card text-center p-5">
            <i class="bi bi-journal-x mb-3" style="font-size: 3rem; color: var(--text-muted);"></i>
            <h5 class="text-white">No Courses Assigned</h5>
            <p class="text-secondary">You haven't been assigned to any courses yet. Please contact the department head.</p>
        </div>
    </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $courses->links('pagination::bootstrap-5') }}
</div>
@endsection
