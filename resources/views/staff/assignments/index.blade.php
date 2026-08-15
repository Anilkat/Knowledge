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
        <div class="glass-card">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0" style="background: transparent;">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--border-subtle);">
                            <th class="text-secondary">Title</th>
                            <th class="text-secondary">Course</th>
                            <th class="text-secondary">Due Date</th>
                            <th class="text-secondary">Marks</th>
                            <th class="text-secondary text-center">Submissions</th>
                            <th class="text-secondary text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignments as $assignment)
                        <tr>
                            <td class="align-middle">
                                <div class="fw-bold text-white">{{ $assignment->title }}</div>
                                <div class="small text-muted">Created: {{ $assignment->created_at->format('M d, Y') }}</div>
                            </td>
                            <td class="align-middle text-white">{{ $assignment->course->code ?? 'N/A' }}</td>
                            <td class="align-middle text-white">
                                <span class="{{ \Carbon\Carbon::parse($assignment->due_date)->isPast() ? 'text-danger' : 'text-success' }}">
                                    {{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y h:i A') }}
                                </span>
                            </td>
                            <td class="align-middle text-white">{{ $assignment->passing_marks }} / {{ $assignment->total_marks }}</td>
                            <td class="align-middle text-center">
                                <span class="badge bg-primary rounded-pill">{{ $assignment->submissions_count }}</span>
                            </td>
                            <td class="align-middle text-end">
                                <button class="btn btn-sm btn-outline-light" onclick="window.dispatchEvent(new CustomEvent('open-grader', { detail: { id: {{ $assignment->id }} } }))">
                                    <i class="bi bi-check2-square"></i> View / Grade
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No assignments found.</td>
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
