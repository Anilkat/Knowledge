@extends('layouts.app')
@section('title', 'Upload Learning Resource')

@section('content')
<div class="row justify-content-center animate-in">
    <div class="col-lg-9 col-xl-8">
        <!-- Back Breadcrumb -->
        <div class="mb-3">
            <a href="{{ route('staff.resources.index') }}" class="btn btn-sm btn-ghost d-inline-flex align-items-center gap-2">
                <i class="bi bi-arrow-left"></i> Back to Resources
            </a>
        </div>

        <div class="glass-card shadow-sm overflow-hidden" style="border-radius: var(--radius);">
            <div class="card-header p-4 border-bottom d-flex align-items-center gap-3" style="background: linear-gradient(135deg, rgba(79, 70, 229, 0.08) 0%, rgba(6, 214, 160, 0.04) 100%); border-color: var(--border-subtle) !important;">
                <div class="d-flex align-items-center justify-content-center rounded-3 bg-primary text-white" style="width: 44px; height: 44px; font-size: 1.3rem;">
                    <i class="bi bi-cloud-arrow-up-fill"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold" style="color: var(--text-primary);">Upload Learning Material</h4>
                    <p class="text-secondary small mb-0">Publish lecture notes, question papers, syllabus, or lab guides for students.</p>
                </div>
            </div>
            
            <div class="card-body p-4 p-md-5">
                @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert" style="background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.25); color: #dc2626; border-radius: var(--radius-sm);">
                    <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Please fix the following errors:</div>
                    <ul class="mb-0 small ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <form action="{{ route('staff.resources.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Title -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary">Resource Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" class="form-control form-control-lg styled-input" placeholder="e.g., Computer Networks Unit 3 - Transport Layer & TCP Congestion" required>
                    </div>

                    <div class="row g-3 mb-4">
                        <!-- Resource Type -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary">Resource Category <span class="text-danger">*</span></label>
                            <select name="type" class="form-select styled-input" required>
                                <option value="">Select Category...</option>
                                @foreach($types as $type)
                                    <option value="{{ $type }}" {{ old('type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Course Link -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary">Assign to Course</label>
                            <select name="course_id" id="uploadPageCourseSelect" class="form-select styled-input" onchange="syncCourseProgramSemester(this, 'uploadPageProgramSelect', 'uploadPageSemesterSelect')">
                                <option value="" data-program-id="" data-semester-id="">General (Not course-specific)</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" 
                                            data-program-id="{{ $course->program_id ?? '' }}" 
                                            data-semester-id="{{ $course->semester_id ?? '' }}" 
                                            {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                        {{ $course->code }} - {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <!-- Program Selection -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary">Assigned to Program</label>
                            <select name="program_id" id="uploadPageProgramSelect" class="form-select styled-input">
                                <option value="">General (Not program-specific)</option>
                                @foreach($programs as $prog)
                                    <option value="{{ $prog->id }}" {{ old('program_id') == $prog->id ? 'selected' : '' }}>
                                        {{ $prog->name }} ({{ $prog->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Semester Selection -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary">Semester</label>
                            <select name="semester_id" id="uploadPageSemesterSelect" class="form-select styled-input">
                                <option value="">General (Not semester-specific)</option>
                                @foreach($semesters as $sem)
                                    <option value="{{ $sem->id }}" {{ old('semester_id') == $sem->id ? 'selected' : '' }}>
                                        {{ $sem->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary">Description / Key Topics</label>
                        <textarea name="description" class="form-control styled-input" rows="4" placeholder="Provide notes outline, lecture summary, or instructions for students...">{{ old('description') }}</textarea>
                    </div>

                    <!-- File Upload Box -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary">File Attachment (Max 100MB)</label>
                        <div class="custom-file-box p-4 text-center border-dashed rounded" style="background: var(--bg-input); border: 2px dashed var(--border-subtle); border-radius: var(--radius-sm); position: relative;">
                            <i class="bi bi-file-earmark-arrow-up text-primary fs-1 mb-2 d-block"></i>
                            <div class="fw-semibold mb-1" style="color: var(--text-primary);">Click or drag file here to upload</div>
                            <div class="text-muted small mb-2">Supports PDF, PPTX, DOCX, ZIP, MP4, etc.</div>
                            <input type="file" name="file" id="fileInputEl" class="file-drop-input" onchange="showFilename(this)">
                            <div id="fileSelectedText" class="small fw-semibold text-success mt-2 d-none">
                                <i class="bi bi-check-circle-fill me-1"></i> <span id="fileNameTarget"></span>
                            </div>
                        </div>
                    </div>

                    <!-- External URL & Visibility -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-secondary">Or External Resource URL (Optional)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent" style="border-color: var(--border-subtle); color: var(--text-muted);"><i class="bi bi-link-45deg"></i></span>
                                <input type="url" name="external_url" value="{{ old('external_url') }}" class="form-control styled-input" placeholder="https://youtube.com/watch?... or https://drive.google.com/...">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-secondary">Audience Visibility</label>
                            <select name="visibility" class="form-select styled-input">
                                <option value="Course">Enrolled Course Students</option>
                                <option value="Public">Public (All Students)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex justify-content-end gap-3 pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                        <a href="{{ route('staff.resources.index') }}" class="btn btn-ghost px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary-glow px-4">
                            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Publish Resource
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.styled-input {
    background: var(--bg-input);
    border: 1px solid var(--border-subtle);
    color: var(--text-primary) !important;
    border-radius: var(--radius-sm);
}

.styled-input:focus {
    background: var(--bg-card);
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    color: var(--text-primary) !important;
}

.custom-file-box:hover {
    border-color: var(--primary) !important;
    background: rgba(79, 70, 229, 0.03) !important;
}

.file-drop-input {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    opacity: 0;
    cursor: pointer;
}
</style>

<script>
function syncCourseProgramSemester(courseSelect, programSelectId, semesterSelectId) {
    const selectedOption = courseSelect.options[courseSelect.selectedIndex];
    if (selectedOption) {
        const progId = selectedOption.getAttribute('data-program-id');
        const semId = selectedOption.getAttribute('data-semester-id');
        if (progId) {
            const progSelect = document.getElementById(programSelectId);
            if (progSelect) progSelect.value = progId;
        }
        if (semId) {
            const semSelect = document.getElementById(semesterSelectId);
            if (semSelect) semSelect.value = semId;
        }
    }
}

function showFilename(input) {
    const textDiv = document.getElementById('fileSelectedText');
    const targetSpan = document.getElementById('fileNameTarget');
    if (input.files && input.files[0]) {
        targetSpan.textContent = input.files[0].name + ' (' + (input.files[0].size / (1024 * 1024)).toFixed(2) + ' MB)';
        textDiv.classList.remove('d-none');
    } else {
        textDiv.classList.add('d-none');
    }
}
</script>
@endsection
