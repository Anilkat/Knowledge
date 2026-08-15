@extends('layouts.app')
@section('title', 'Publish Research Manuscript')

@section('content')
<style>
    .submission-card {
        background: var(--bg-card, #ffffff);
        border: 1px solid var(--border-subtle, #e2e8f0);
        border-radius: 20px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.03);
    }
</style>

<div class="row mb-3 animate-in">
    <div class="col-12">
        <a href="{{ route('research.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Research Repository
        </a>
    </div>
</div>

<div class="row g-4 justify-content-center animate-in">
    <div class="col-lg-9">
        <div class="submission-card p-4">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="badge bg-primary-subtle text-primary border rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                    <i class="bi bi-cloud-arrow-up-fill me-1"></i>Manuscript Submission
                </span>
            </div>
            
            <h4 class="fw-bold text-dark mb-1">Publish Research Manuscript</h4>
            <p class="text-secondary small mb-4">Deposit theses, dissertations, and peer-reviewed faculty papers into the institutional academic repository.</p>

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

            <form action="{{ route('research.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                @csrf

                <!-- Title -->
                <div class="col-12">
                    <label for="title" class="form-label small fw-bold text-dark">Research / Project Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" placeholder="e.g. Attention Is All You Need: Transformer Architecture" required style="border-radius: 12px; background: #f8fafc; border-color: #cbd5e1;">
                </div>

                <!-- Authors -->
                <div class="col-12">
                    <label for="authors" class="form-label small fw-bold text-dark">Author(s) <span class="text-danger">*</span> (Comma-separated)</label>
                    <input type="text" class="form-control" id="authors" name="authors" value="{{ old('authors') }}" placeholder="e.g. Anil Yadav, Hari Prasad, Dr. Sharma" required style="border-radius: 12px; background: #f8fafc; border-color: #cbd5e1;">
                </div>

                <!-- Department & Type -->
                <div class="col-md-6">
                    <label for="department" class="form-label small fw-bold text-dark">Faculty / Academic Department <span class="text-danger">*</span></label>
                    <select class="form-select" id="department" name="department" required style="border-radius: 12px; background: #f8fafc; border-color: #cbd5e1;">
                        <option value="">-- Select Department --</option>
                        <option value="Computer Science & Engineering" {{ old('department') == 'Computer Science & Engineering' ? 'selected' : '' }}>Computer Science & Engineering</option>
                        <option value="Information Technology" {{ old('department') == 'Information Technology' ? 'selected' : '' }}>Information Technology</option>
                        <option value="Electronics Engineering" {{ old('department') == 'Electronics Engineering' ? 'selected' : '' }}>Electronics Engineering</option>
                        <option value="Civil Engineering" {{ old('department') == 'Civil Engineering' ? 'selected' : '' }}>Civil Engineering</option>
                        <option value="Mechanical Engineering" {{ old('department') == 'Mechanical Engineering' ? 'selected' : '' }}>Mechanical Engineering</option>
                        <option value="Mathematics & Physics" {{ old('department') == 'Mathematics & Physics' ? 'selected' : '' }}>Mathematics & Physics</option>
                        <option value="General Studies" {{ old('department') == 'General Studies' ? 'selected' : '' }}>General Studies</option>
                    </select>
                </div>
                
                <div class="col-md-6">
                    <label for="paper_type" class="form-label small fw-bold text-dark">Document Classification <span class="text-danger">*</span></label>
                    <select class="form-select" id="paper_type" name="paper_type" required style="border-radius: 12px; background: #f8fafc; border-color: #cbd5e1;">
                        <option value="">-- Choose Type --</option>
                        <option value="thesis" {{ old('paper_type') == 'thesis' ? 'selected' : '' }}>Thesis</option>
                        <option value="dissertation" {{ old('paper_type') == 'dissertation' ? 'selected' : '' }}>Dissertation</option>
                        <option value="journal" {{ old('paper_type') == 'journal' ? 'selected' : '' }}>Journal Paper</option>
                        <option value="conference" {{ old('paper_type') == 'conference' ? 'selected' : '' }}>Conference Paper</option>
                        <option value="report" {{ old('paper_type') == 'report' ? 'selected' : '' }}>Technical Project Report</option>
                    </select>
                </div>

                <!-- DOI and Publication Year -->
                <div class="col-md-6">
                    <label for="doi" class="form-label small fw-bold text-dark">DOI (Digital Object Identifier - Optional)</label>
                    <input type="text" class="form-control" id="doi" name="doi" value="{{ old('doi') }}" placeholder="e.g. 10.48550/arXiv.1706.03762" style="border-radius: 12px; background: #f8fafc; border-color: #cbd5e1;">
                </div>
                
                <div class="col-md-6">
                    <label for="publication_year" class="form-label small fw-bold text-dark">Publication Year <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="publication_year" name="publication_year" value="{{ old('publication_year', date('Y')) }}" required style="border-radius: 12px; background: #f8fafc; border-color: #cbd5e1;">
                </div>

                <!-- Keywords -->
                <div class="col-12">
                    <label for="keywords" class="form-label small fw-bold text-dark">Keywords (Comma-separated for Semantic AI indexing)</label>
                    <input type="text" class="form-control" id="keywords" name="keywords" value="{{ old('keywords') }}" placeholder="e.g. transformers, deep learning, attention mechanism, NLP" style="border-radius: 12px; background: #f8fafc; border-color: #cbd5e1;">
                </div>

                <!-- Abstract -->
                <div class="col-12">
                    <label for="abstract" class="form-label small fw-bold text-dark">Abstract &amp; Summary</label>
                    <textarea class="form-control" id="abstract" name="abstract" rows="4" placeholder="Paste the comprehensive abstract or executive summary..." style="border-radius: 12px; background: #f8fafc; border-color: #cbd5e1;">{{ old('abstract') }}</textarea>
                </div>

                <!-- PDF File Upload -->
                <div class="col-12">
                    <label for="pdf_file" class="form-label small fw-bold text-dark">Full Manuscript PDF Attachment</label>
                    <div class="p-3 rounded-3" style="background: rgba(99, 102, 241, 0.04); border: 2px dashed rgba(99, 102, 241, 0.3);">
                        <input class="form-control" type="file" id="pdf_file" name="pdf_file" accept=".pdf">
                        <small class="text-muted d-block mt-1" style="font-size: 0.74rem;">
                            <i class="bi bi-info-circle me-1"></i>Supports PDF files up to 20MB.
                        </small>
                    </div>
                </div>

                <div class="col-12 mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('research.index') }}" class="btn btn-light border px-4 rounded-pill">Cancel</a>
                    <button type="submit" class="btn btn-primary-glow px-4 rounded-pill">
                        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Publish Manuscript
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
