@extends('layouts.app')
@section('title', 'Question Bank')

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="h4 mb-1" style="font-weight: 800; color: var(--text-primary);">
                <i class="bi bi-question-square text-primary"></i> Question Bank
            </h2>
            <p class="text-secondary mb-0">Manage reusable questions for quizzes and assignments.</p>
        </div>
        <button class="btn btn-primary-glow">
            <i class="bi bi-plus-circle"></i> Add Question
        </button>
    </div>
</div>

<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="glass-card p-3">
            <form action="{{ route('staff.communication.question-bank') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label text-secondary small">Filter by Course</label>
                    <select name="course_id" class="form-select form-select-sm" style="background: var(--bg-input); border: 1px solid var(--border-subtle); color: white;">
                        <option value="">All Courses</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                                {{ $course->code }} - {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-outline-light w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row g-4">
    @forelse($questions as $question)
    <div class="col-12 animate-in">
        <div class="glass-card p-3">
            <div class="d-flex justify-content-between mb-2">
                <span class="badge bg-secondary">{{ strtoupper(str_replace('_', ' ', $question->type)) }}</span>
                <span class="badge {{ $question->difficulty_level == 'easy' ? 'bg-success' : ($question->difficulty_level == 'medium' ? 'bg-warning' : 'bg-danger') }}">
                    {{ ucfirst($question->difficulty_level) }}
                </span>
            </div>
            <p class="text-white mb-2">{{ $question->question }}</p>
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top border-secondary">
                <small class="text-secondary">Course: {{ $question->course->code ?? 'N/A' }} | Marks: {{ $question->marks }}</small>
                <div>
                    <button class="btn btn-sm btn-outline-light"><i class="bi bi-pencil"></i> Edit</button>
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 animate-in">
        <div class="glass-card text-center p-5">
            <i class="bi bi-journal-text mb-3 text-secondary" style="font-size: 3rem;"></i>
            <h5 class="text-white">No Questions Found</h5>
            <p class="text-secondary">Start building your question bank by adding new questions.</p>
        </div>
    </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $questions->appends(request()->query())->links('pagination::bootstrap-5') }}
</div>
@endsection
