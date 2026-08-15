@extends('layouts.app')
@section('title', 'Create Assignment')

@section('content')
<div class="row justify-content-center animate-in">
    <div class="col-lg-8">
        <div class="glass-card" style="border-color: rgba(99, 102, 241, 0.25);">
            <div class="card-header border-bottom border-secondary p-4">
                <h4 class="mb-0 text-white"><i class="bi bi-plus-square text-primary me-2"></i> Create Assignment</h4>
            </div>
            
            <div class="card-body p-4">
                @if ($errors->any())
                <div class="alert alert-danger" style="background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.2); color: #ef4444;">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('staff.assignments.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label text-secondary">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" style="background: var(--bg-input); border: 1px solid var(--border-subtle); color: white;" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary">Select Course <span class="text-danger">*</span></label>
                        <select name="course_id" class="form-select" style="background: var(--bg-input); border: 1px solid var(--border-subtle); color: white;" required>
                            <option value="">Choose Course...</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary">Description / Instructions</label>
                        <textarea name="description" class="form-control" rows="5" style="background: var(--bg-input); border: 1px solid var(--border-subtle); color: white;"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary">Total Marks <span class="text-danger">*</span></label>
                            <input type="number" name="total_marks" class="form-control" step="0.5" min="0" value="100" style="background: var(--bg-input); border: 1px solid var(--border-subtle); color: white;" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary">Passing Marks <span class="text-danger">*</span></label>
                            <input type="number" name="passing_marks" class="form-control" step="0.5" min="0" value="40" style="background: var(--bg-input); border: 1px solid var(--border-subtle); color: white;" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label text-secondary">Due Date & Time <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="due_date" class="form-control" style="background: var(--bg-input); border: 1px solid var(--border-subtle); color: white;" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label text-secondary">Attachment (Optional)</label>
                            <input type="file" name="attachment" class="form-control" style="background: var(--bg-input); border: 1px solid var(--border-subtle); color: white;">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('staff.assignments.index') }}" class="btn btn-outline-light" style="border-radius: 8px;">Cancel</a>
                        <button type="submit" class="btn btn-primary-glow" style="border-radius: 8px;">
                            <i class="bi bi-save"></i> Save Assignment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
