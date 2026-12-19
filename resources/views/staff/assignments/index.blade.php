@extends('layouts.app')
@section('title', 'Assignments')

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="h4 mb-1" style="font-weight: 800; color: var(--text-primary);">
                <i class="bi bi-pencil-square text-primary"></i> Assignments & Grading
            </h2>
            <p class="text-secondary mb-0">Manage course assignments and student submissions.</p>
        </div>
        <a href="{{ route('staff.assignments.create') }}" class="btn btn-primary-glow">
            <i class="bi bi-plus-square"></i> Create Assignment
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
    <div class="col-12">
        <div class="glass-card p-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="background: transparent;">
                    <thead style="background: rgba(241, 245, 249, 0.7); border-bottom: 1px solid var(--border-subtle);">
                        <tr>
                            <th class="ps-3 py-3 text-secondary small fw-bold">Title</th>
                            <th class="py-3 text-secondary small fw-bold">Course</th>
                            <th class="py-3 text-secondary small fw-bold">Due Date</th>
                            <th class="py-3 text-secondary small fw-bold text-center">Marks</th>
                            <th class="py-3 text-secondary small fw-bold text-center">Submissions</th>
                            <th class="pe-3 py-3 text-secondary small fw-bold text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignments as $assignment)
                        <tr style="border-bottom: 1px solid var(--border-subtle);">
                            <td class="ps-3 py-3 align-middle">
                                <div class="fw-bold" style="color: var(--text-primary); font-size: 0.95rem;">
                                    {{ $assignment->title ?: 'Assignment #' . $assignment->id }}
                                </div>
                                <div class="d-flex align-items-center gap-1.5 mt-1 flex-wrap">
                                    @if($assignment->program)
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle py-0.5 px-2" style="font-size: 0.72rem; font-weight: 600;">
                                            <i class="bi bi-mortarboard-fill me-1"></i>{{ $assignment->program->name }}
                                        </span>
                                    @endif
                                    @if($assignment->semester)
                                        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle py-0.5 px-2" style="font-size: 0.72rem; font-weight: 600;">
                                            <i class="bi bi-calendar3 me-1"></i>{{ $assignment->semester->name }}
                                        </span>
                                    @endif
                                    @if(!empty($assignment->assigned_student_ids))
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle py-0.5 px-2" style="font-size: 0.72rem; font-weight: 600;">
                                            <i class="bi bi-person-fill me-1"></i>{{ count($assignment->assigned_student_ids) }} Targeted Students
                                        </span>
                                    @else
                                        <span class="badge bg-success-subtle text-success border border-success-subtle py-0.5 px-2" style="font-size: 0.72rem; font-weight: 600;">
                                            <i class="bi bi-people-fill me-1"></i>Class Enrolled
                                        </span>
                                    @endif
                                    <span class="small text-muted ms-1 font-monospace" style="font-size: 0.75rem;">Created: {{ $assignment->created_at->format('M d, Y') }}</span>
                                </div>
                            </td>
                            <td class="py-3 align-middle">
                                @if($assignment->course)
                                    <span class="badge font-monospace text-primary px-2.5 py-1 rounded-pill" style="background: rgba(99, 102, 241, 0.12); border: 1px solid rgba(99, 102, 241, 0.25); font-size: 0.8rem; font-weight: 700;">
                                        {{ $assignment->course->code }}
                                    </span>
                                    <div class="small fw-medium mt-0.5 text-truncate" style="max-width: 170px; color: var(--text-primary);" title="{{ $assignment->course->name }}">
                                        {{ $assignment->course->name }}
                                    </div>
                                @elseif($assignment->course_id)
                                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-0.5 rounded-pill" style="font-size: 0.78rem;">Course #{{ $assignment->course_id }}</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-0.5 rounded-pill" style="font-size: 0.78rem;">General</span>
                                @endif
                            </td>
                            <td class="py-3 align-middle">
                                <div class="fw-semibold small {{ \Carbon\Carbon::parse($assignment->due_date)->isPast() ? 'text-danger' : 'text-success' }}">
                                    <i class="bi bi-calendar-event me-1"></i>{{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y') }}
                                </div>
                                <div class="small text-muted font-monospace" style="font-size: 0.75rem;">
                                    {{ \Carbon\Carbon::parse($assignment->due_date)->format('h:i A') }}
                                    @if(\Carbon\Carbon::parse($assignment->due_date)->isPast())
                                        <span class="badge bg-danger-subtle text-danger ms-1" style="font-size: 0.65rem;">Closed</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 align-middle text-center">
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2.5 py-1" style="font-size: 0.8rem; font-weight: 600;">
                                    <i class="bi bi-award me-1"></i>Pass: {{ (int)($assignment->passing_marks ?? 0) }} / {{ (int)($assignment->total_marks ?? 100) }}
                                </span>
                            </td>
                            <td class="py-3 align-middle text-center">
                                <span class="badge rounded-pill px-3 py-1.5" style="background: rgba(99, 102, 241, 0.12); color: #4f46e5; border: 1px solid rgba(99, 102, 241, 0.25); font-size: 0.82rem; font-weight: 700;">
                                    <i class="bi bi-file-earmark-arrow-up me-1"></i>{{ $assignment->submissions_count ?? 0 }}
                                </span>
                            </td>
                            <td class="pe-3 py-3 align-middle text-end text-nowrap">
                                <div class="d-inline-flex align-items-center gap-2">
                                    <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 py-1.5 d-inline-flex align-items-center gap-1.5 fw-semibold shadow-sm" style="font-size: 0.82rem;" onclick="if (window.Livewire) { Livewire.dispatch('open-grader', { id: {{ $assignment->id }} }); } else { window.dispatchEvent(new CustomEvent('open-grader', { detail: { id: {{ $assignment->id }} } })); }">
                                        <i class="bi bi-check2-square"></i>
                                        <span>View / Grade</span>
                                    </button>
                                    
                                    <form action="{{ route('staff.assignments.destroy', $assignment->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to permanently delete assignment: \'{{ addslashes($assignment->title) }}\'? This action cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 py-1.5 d-inline-flex align-items-center gap-1 fw-semibold" style="font-size: 0.82rem;" title="Delete Assignment">
                                            <i class="bi bi-trash3"></i>
                                            <span>Delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>


                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-pencil-square mb-2 d-block text-secondary" style="font-size: 2rem; opacity: 0.5;"></i>
                                <div class="fw-bold">No assignments found.</div>
                                <div class="small text-muted mt-1">Create an assignment to get started.</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    {{ $assignments->links('pagination::bootstrap-5') }}
</div>

<!-- Livewire Modal Component -->
@livewire('staff.assignment-submissions')
@endsection
