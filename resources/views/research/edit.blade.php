@extends('layouts.app')
@section('title', 'Edit Project: ' . $researchPaper->title)

@section('content')
<style>
    .submission-card {
        background: var(--bg-card, #ffffff);
        border: 1px solid var(--border-subtle, #e2e8f0);
        border-radius: 20px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.03);
    }

    /* Subtle blurred / muted placeholder styling */
    .form-control::placeholder,
    input::placeholder,
    textarea::placeholder {
        color: #94a3b8 !important;
        opacity: 0.55 !important;
        font-weight: 400 !important;
        /* Soft, slightly unfocused / blur effect */
        text-shadow: 0 0 1px rgba(148, 163, 184, 0.4);
        transition: opacity 0.2s ease, text-shadow 0.2s ease;
    }

    .form-control:focus::placeholder,
    input:focus::placeholder,
    textarea:focus::placeholder {
        opacity: 0.3 !important;
        text-shadow: 0 0 2px rgba(148, 163, 184, 0.6);
    }

    .form-control, .form-select {
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }

    .form-control:focus, .form-select:focus {
        background-color: #ffffff !important;
        border-color: #6366f1 !important;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15) !important;
        outline: none;
    }
</style>

<div class="row mb-3 animate-in">
    <div class="col-12 d-flex align-items-center justify-content-between">
        <a href="{{ route('project.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Project Repository
        </a>
        <a href="{{ route('project.show', $researchPaper->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 d-inline-flex align-items-center gap-2">
            <i class="bi bi-eye"></i> View Project Record
        </a>
    </div>
</div>

<div class="row g-4 justify-content-center animate-in">
    <div class="col-lg-9">
        <div class="submission-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h4 class="fw-bold text-dark mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>Edit Project Report &amp; Research
                </h4>
                <span class="badge bg-secondary-subtle text-secondary font-monospace">
                    ID #{{ $researchPaper->id }}
                </span>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger border-0 rounded-3 mb-4" style="background: rgba(239, 68, 68, 0.1); color: #dc2626;">
                    <strong class="d-block mb-1 small"><i class="bi bi-exclamation-triangle-fill me-1"></i>Please correct the following errors:</strong>
                    <ul class="mb-0 ps-3 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('project.update', $researchPaper->id) }}" method="POST" enctype="multipart/form-data" class="row g-3">
                @csrf
                @method('PUT')

                <!-- Title -->
                <div class="col-12">
                    <label for="title" class="form-label small fw-bold text-dark">Project / Research Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $researchPaper->title) }}" placeholder="e.g. Smart Library Management System Using Artificial Intelligence" required style="border-radius: 12px; background: #f8fafc; border-color: #cbd5e1;">
                </div>

                <!-- Authors -->
                <div class="col-12">
                    <label for="authors" class="form-label small fw-bold text-dark">Project Author(s) / Team Member(s) <span class="text-danger">*</span> (Comma-separated)</label>
                    <input type="text" class="form-control" id="authors" name="authors" value="{{ old('authors', $researchPaper->authors) }}" placeholder="e.g. Anil Kathariya, Rajesh Sharma, Hari Prasad" required style="border-radius: 12px; background: #f8fafc; border-color: #cbd5e1;">
                </div>

                <!-- Department & Program -->
                <div class="col-md-6">
                    <label for="department" class="form-label small fw-bold text-dark">Faculty / Academic Department <span class="text-danger">*</span></label>
                    <select class="form-select" id="department" name="department" required style="border-radius: 12px; background: #f8fafc; border-color: #cbd5e1;">
                        <option value="">-- Select Department --</option>
                        @php
                            $deptList = isset($departments) ? $departments : \App\Models\Department::with('programs')->orderBy('name')->get();
                        @endphp
                        @foreach($deptList as $dept)
                            @php $dName = is_string($dept) ? $dept : $dept->name; @endphp
                            <option value="{{ $dName }}" {{ old('department', $researchPaper->department) == $dName ? 'selected' : '' }}>{{ $dName }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="program" class="form-label small fw-bold text-dark">
                        <i class="bi bi-mortarboard-fill text-primary me-1"></i>Related Academic Program <span class="text-danger">*</span>
                    </label>
                    <input type="text" list="programSuggestions" class="form-control" id="program" name="program" value="{{ old('program', $researchPaper->program) }}" placeholder="e.g. BSc in Computer Science, BCA, B.E. Civil" required style="border-radius: 12px; background: #f8fafc; border-color: #cbd5e1;">
                    <datalist id="programSuggestions">
                        @php
                            $progList = isset($programs) ? $programs : \App\Models\Program::orderBy('name')->get();
                        @endphp
                        @foreach($progList as $prog)
                            @php $pName = is_string($prog) ? $prog : $prog->name; @endphp
                            <option value="{{ $pName }}">{{ $pName }}</option>
                        @endforeach
                    </datalist>
                    <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">
                        <i class="bi bi-info-circle me-1"></i>Select from the list or type the degree/study program this project belongs to.
                    </small>
                </div>
                
                <!-- Classification & Year -->
                <div class="col-md-6">
                    <label for="paper_type" class="form-label small fw-bold text-dark">Project Type / Classification <span class="text-danger">*</span></label>
                    <select class="form-select" id="paper_type" name="paper_type" required style="border-radius: 12px; background: #f8fafc; border-color: #cbd5e1;">
                        @php $currentType = old('paper_type', $researchPaper->paper_type); @endphp
                        <option value="project" {{ $currentType == 'project' ? 'selected' : '' }}>Project Report / Capstone</option>
                        <option value="thesis" {{ $currentType == 'thesis' ? 'selected' : '' }}>Academic Thesis</option>
                        <option value="dissertation" {{ $currentType == 'dissertation' ? 'selected' : '' }}>PhD Dissertation</option>
                        <option value="journal" {{ $currentType == 'journal' ? 'selected' : '' }}>Journal Paper</option>
                        <option value="conference" {{ $currentType == 'conference' ? 'selected' : '' }}>Conference Proceeding</option>
                        <option value="report" {{ $currentType == 'report' ? 'selected' : '' }}>Technical Report</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="publication_year" class="form-label small fw-bold text-dark">Year of Submission / Completion <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="publication_year" name="publication_year" value="{{ old('publication_year', $researchPaper->publication_year) }}" required style="border-radius: 12px; background: #f8fafc; border-color: #cbd5e1;">
                </div>

                <!-- DOI -->
                <div class="col-12">
                    <label for="doi" class="form-label small fw-bold text-dark">Project Reference Code / DOI (Optional)</label>
                    <input type="text" class="form-control" id="doi" name="doi" value="{{ old('doi', $researchPaper->doi) }}" placeholder="e.g. PRJ-2026-CSE-001 or 10.48550/arXiv..." style="border-radius: 12px; background: #f8fafc; border-color: #cbd5e1;">
                </div>

                <!-- Keywords -->
                <div class="col-12">
                    <label for="keywords" class="form-label small fw-bold text-dark">Keywords (Comma-separated for Semantic AI indexing)</label>
                    <input type="text" class="form-control" id="keywords" name="keywords" value="{{ old('keywords', $researchPaper->keywords) }}" placeholder="e.g. web application, machine learning, laravel, automation" style="border-radius: 12px; background: #f8fafc; border-color: #cbd5e1;">
                </div>

                <!-- Abstract -->
                <div class="col-12">
                    <label for="abstract" class="form-label small fw-bold text-dark">Project Abstract &amp; Executive Summary</label>
                    <textarea class="form-control" id="abstract" name="abstract" rows="4" placeholder="Paste the comprehensive project description or executive summary..." style="border-radius: 12px; background: #f8fafc; border-color: #cbd5e1;">{{ old('abstract', $researchPaper->abstract) }}</textarea>
                </div>

                <!-- PDF File Upload (Replace or Keep) -->
                <div class="col-12">
                    <label for="pdf_file" class="form-label small fw-bold text-dark">Project PDF Report File</label>
                    <div class="p-3 rounded-3" style="background: rgba(99, 102, 241, 0.04); border: 2px dashed rgba(99, 102, 241, 0.3);">
                        @if($researchPaper->pdf_path)
                            <div class="d-flex align-items-center justify-content-between mb-2 p-2 rounded-2 bg-white border">
                                <span class="small text-truncate">
                                    <i class="bi bi-file-earmark-pdf-fill text-danger me-2"></i>
                                    <strong>Attached PDF:</strong> {{ basename($researchPaper->pdf_path) }}
                                </span>
                                <a href="{{ route('project.download', $researchPaper->id) }}" class="btn btn-sm btn-outline-primary rounded-pill py-0 px-2" style="font-size: 0.75rem;">
                                    <i class="bi bi-download me-1"></i>Download Current
                                </a>
                            </div>
                        @endif
                        <input class="form-control" type="file" id="pdf_file" name="pdf_file" accept=".pdf">
                        <small class="text-muted d-block mt-1" style="font-size: 0.74rem;">
                            <i class="bi bi-info-circle me-1"></i>Upload a new PDF only if you want to replace the current file (up to 20MB). Leave empty to keep existing PDF.
                        </small>
                    </div>
                </div>

                <div class="col-12 mt-4 d-flex justify-content-between align-items-center">
                    <button type="button" class="btn btn-outline-danger px-4 rounded-pill" onclick="if(confirm('Are you sure you want to delete this project report? This cannot be undone.')) document.getElementById('deleteProjectForm').submit();">
                        <i class="bi bi-trash3 me-1"></i> Delete Project
                    </button>
                    <div class="d-flex gap-2">
                        <a href="{{ route('project.index') }}" class="btn btn-light border px-4 rounded-pill">Cancel</a>
                        <button type="submit" class="btn btn-primary-glow px-4 rounded-pill">
                            <i class="bi bi-check2-circle me-1"></i> Update &amp; Save Changes
                        </button>
                    </div>
                </div>
            </form>

            <form id="deleteProjectForm" action="{{ route('project.destroy', $researchPaper->id) }}" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deptMap = {
            @foreach($deptList as $d)
                @if(is_object($d) && isset($d->name))
                    "{{ addslashes($d->name) }}": [
                        @if(isset($d->programs))
                            @foreach($d->programs as $p)
                                "{{ addslashes($p->name) }}",
                            @endforeach
                        @endif
                    ],
                @endif
            @endforeach
        };

        const allPrograms = [
            @foreach($progList as $p)
                "{{ addslashes(is_string($p) ? $p : $p->name) }}",
            @endforeach
        ];

        const deptSelect = document.getElementById('department');
        const datalist = document.getElementById('programSuggestions');

        if (deptSelect && datalist) {
            deptSelect.addEventListener('change', function() {
                const selectedDept = this.value;
                datalist.innerHTML = '';
                
                const list = (selectedDept && deptMap[selectedDept] && deptMap[selectedDept].length > 0)
                    ? deptMap[selectedDept]
                    : allPrograms;

                list.forEach(name => {
                    const opt = document.createElement('option');
                    opt.value = name;
                    datalist.appendChild(opt);
                });
            });
        }
    });
</script>
@endsection
