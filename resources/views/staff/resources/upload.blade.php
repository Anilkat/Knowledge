@extends('layouts.app')
@section('title', 'Upload Learning Resource')

@section('content')
<div class="row justify-content-center animate-in">
    <div class="col-lg-8">
        <div class="glass-card" style="border-color: rgba(99, 102, 241, 0.25);">
            <div class="card-header border-bottom border-secondary p-4">
                <h4 class="mb-0 text-white"><i class="bi bi-cloud-upload text-primary me-2"></i> Upload Resource</h4>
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

                <form action="{{ route('staff.resources.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label text-secondary">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" style="background: var(--bg-input); border: 1px solid var(--border-subtle); color: white;" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary">Resource Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" style="background: var(--bg-input); border: 1px solid var(--border-subtle); color: white;" required>
                                <option value="">Select Type...</option>
                                @foreach($types as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary">Link to Course (Optional)</label>
                            <select name="course_id" class="form-select" style="background: var(--bg-input); border: 1px solid var(--border-subtle); color: white;">
                                <option value="">General (No specific course)</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary">Description</label>
                        <textarea name="description" class="form-control" rows="3" style="background: var(--bg-input); border: 1px solid var(--border-subtle); color: white;"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-secondary">File Upload (Max 100MB)</label>
                        <input type="file" name="file" class="form-control" style="background: var(--bg-input); border: 1px solid var(--border-subtle); color: white;">
                        <small class="text-muted mt-1 d-block">Or provide an external link below if the file is hosted elsewhere (e.g., YouTube).</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-secondary">External URL (Optional)</label>
                        <input type="url" name="external_url" class="form-control" placeholder="https://..." style="background: var(--bg-input); border: 1px solid var(--border-subtle); color: white;">
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('staff.resources.index') }}" class="btn btn-outline-light" style="border-radius: 8px;">Cancel</a>
                        <button type="submit" class="btn btn-primary-glow" style="border-radius: 8px;">
                            <i class="bi bi-upload"></i> Upload
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
