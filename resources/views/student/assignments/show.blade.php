@extends('layouts.app')
@section('title', 'View Assignment')

@section('content')
<div class="row g-4">
    <!-- Assignment Details -->
    <div class="col-lg-8 animate-in">
        <div class="glass-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h4 style="font-weight: 800; color: var(--text-primary); margin: 0;">
                        {{ $assignment->title }}
                    </h4>
                    <span class="badge" style="background: rgba(99, 102, 241, 0.15); color: var(--primary-light);">
                        {{ $assignment->course->name ?? 'General' }}
                    </span>
                </div>
                
                <div class="d-flex gap-4 mb-4 text-secondary small">
                    <div><i class="bi bi-calendar-event text-primary"></i> Due: {{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y h:i A') }}</div>
                    <div><i class="bi bi-star text-warning"></i> Marks: {{ $assignment->total_marks }}</div>
                    <div><i class="bi bi-person text-info"></i> By: {{ $assignment->creator->name ?? 'System' }}</div>
                </div>

                <hr style="border-color: var(--border-subtle);">

                <div class="my-4 text-primary-light" style="line-height: 1.6;">
                    {!! nl2br(e($assignment->description)) !!}
                </div>
                
                @if($assignment->attachment_path)
                    <div class="mt-4 p-3 rounded" style="background: var(--bg-glass); border: 1px solid var(--border-subtle);">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <i class="bi bi-paperclip text-primary fs-4 me-2"></i>
                                <span class="text-secondary fw-bold">Attached Material</span>
                            </div>
                            <a href="{{ Storage::url($assignment->attachment_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-download"></i> Download
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Submission Portal -->
    <div class="col-lg-4 animate-in" style="animation-delay: 0.1s;">
        @livewire('student.assignment-submission', ['assignment' => $assignment])
        
        @php
            $submission = $assignment->submissions->where('student_id', Auth::id())->first();
        @endphp
        
        @if($submission && $submission->status == 'graded')
            <div class="glass-card mt-4 animate-in">
                <div class="card-body">
                    <h5 style="font-weight: 800; color: var(--success);"><i class="bi bi-check-circle-fill me-2"></i> Graded!</h5>
                    <div class="display-4 font-weight-bold text-center my-3" style="color: var(--text-primary);">
                        {{ $submission->marks_obtained }} <span class="text-secondary fs-5">/ {{ $assignment->total_marks }}</span>
                    </div>
                    @if($submission->feedback)
                        <div class="p-3 mt-3 rounded" style="background: rgba(16, 185, 129, 0.1); border-left: 4px solid var(--success);">
                            <h6 class="text-success mb-1 small text-uppercase fw-bold">Feedback</h6>
                            <p class="mb-0 text-secondary small">{{ $submission->feedback }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
