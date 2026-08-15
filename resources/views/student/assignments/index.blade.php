@extends('layouts.app')
@section('title', 'My Assignments')

@section('content')
<div class="row">
    <div class="col-12 animate-in">
        <div class="glass-card">
            <div class="card-body">
                <h4 style="font-weight: 800; color: var(--text-primary); margin-bottom: 24px;">
                    <i class="bi bi-pencil-square text-primary me-2"></i> My Assignments
                </h4>
                
                <div class="table-responsive">
                    <table class="table-modern w-100">
                        <thead>
                            <tr>
                                <th>Assignment Title</th>
                                <th>Course</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Marks</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assignments as $assignment)
                                @php
                                    $submission = $assignment->submissions->first();
                                    $status = $submission ? $submission->status : 'pending';
                                    $isOverdue = !$submission && \Carbon\Carbon::parse($assignment->due_date)->isPast();
                                @endphp
                                <tr>
                                    <td>
                                        <div style="font-weight: 600; font-size: 0.9rem; color: var(--text-primary);">
                                            {{ $assignment->title }}
                                        </div>
                                    </td>
                                    <td class="text-secondary small">{{ $assignment->course->name ?? 'General' }}</td>
                                    <td>
                                        <span class="{{ $isOverdue ? 'text-danger fw-bold' : '' }}">
                                            {{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y H:i') }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($isOverdue)
                                            <span class="badge-status badge-danger">overdue</span>
                                        @else
                                            <span class="badge-status badge-{{ $status == 'graded' ? 'success' : ($status == 'pending' ? 'warning' : 'primary') }}">
                                                {{ $status == 'pending' && $submission ? 'submitted' : $status }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-secondary small">
                                        @if($submission && $submission->status == 'graded')
                                            <strong class="text-success">{{ $submission->marks_obtained }}</strong> / {{ $assignment->total_marks }}
                                        @else
                                            — / {{ $assignment->total_marks }}
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('student.assignments.show', $assignment->id) }}" class="btn btn-sm btn-ghost px-2 py-1" style="font-size: 0.75rem;">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-file-earmark-check mb-2 d-block" style="font-size: 2rem;"></i>
                                        No assignments found for your department.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
