@extends('layouts.app')
@section('title', 'Upload Research Paper')

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12">
        <a href="{{ route('research.index') }}" class="btn-ghost text-decoration-none" style="display:inline-flex; align-items:center; gap:8px;">
            <i class="bi bi-arrow-left"></i> Back to Repository
        </a>
    </div>
</div>

<div class="row g-4 justify-content-center animate-in">
    <div class="col-lg-10">
        <div class="glass-card">
            <div class="card-body p-4">
                <h5 style="font-weight: 800; margin-bottom: 24px; color: var(--text-primary);"><i class="bi bi-file-earmark-arrow-up"></i> Research Paper Submission</h5>

                @if ($errors->any())
                    <div class="alert-glass error mb-4">
                        <ul class="mb-0" style="padding-left: 16px; font-size: 0.85rem;">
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
                        <label for="title" class="form-label">Research Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" placeholder="e.g. Attention Is All You Need" required>
                    </div>

                    <!-- Authors -->
                    <div class="col-12">
                        <label for="authors" class="form-label">Author(s) (Comma separated list)</label>
                        <input type="text" class="form-control" id="authors" name="authors" value="{{ old('authors') }}" placeholder="e.g. Ashish Vaswani, Noam Shazeer" required>
                    </div>

                    <!-- Department & Type -->
                    <div class="col-md-6">
                        <label for="department" class="form-label">Faculty Department</label>
                        <select class="form-select" id="department" name="department" required>
                            <option value="">-- Choose Department --</option>
                            <option value="Computer Science & Engineering" {{ old('department') == 'Computer Science & Engineering' ? 'selected' : '' }}>Computer Science & Engineering</option>
                            <option value="Information Technology" {{ old('department') == 'Information Technology' ? 'selected' : '' }}>Information Technology</option>
                            <option value="Electronics Engineering" {{ old('department') == 'Electronics Engineering' ? 'selected' : '' }}>Electronics Engineering</option>
                            <option value="Mathematics" {{ old('department') == 'Mathematics' ? 'selected' : '' }}>Mathematics</option>
                            <option value="General Studies" {{ old('department') == 'General Studies' ? 'selected' : '' }}>General Studies</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="paper_type" class="form-label">Document Type</label>
                        <select class="form-select" id="paper_type" name="paper_type" required>
                            <option value="">-- Choose Type --</option>
                            <option value="thesis" {{ old('paper_type') == 'thesis' ? 'selected' : '' }}>Thesis</option>
                            <option value="dissertation" {{ old('paper_type') == 'dissertation' ? 'selected' : '' }}>Dissertation</option>
                            <option value="journal" {{ old('paper_type') == 'journal' ? 'selected' : '' }}>Journal Paper</option>
                            <option value="conference" {{ old('paper_type') == 'conference' ? 'selected' : '' }}>Conference Paper</option>
                            <option value="report" {{ old('paper_type') == 'report' ? 'selected' : '' }}>Technical Report</option>
                        </select>
                    </div>

                    <!-- DOI and Publication Year -->
                    <div class="col-md-6">
                        <label for="doi" class="form-label">DOI (Digital Object Identifier - Optional)</label>
                        <input type="text" class="form-control" id="doi" name="doi" value="{{ old('doi') }}" placeholder="e.g. 10.48550/arXiv.1706.03762">
                    </div>
                    <div class="col-md-6">
                        <label for="publication_year" class="form-label">Publication Year</label>
                        <input type="number" class="form-control" id="publication_year" name="publication_year" value="{{ old('publication_year', date('Y')) }}" required>
                    </div>

                    <!-- Keywords -->
                    <div class="col-12">
                        <label for="keywords" class="form-label">Keywords (Comma separated, for semantic analysis)</label>
                        <input type="text" class="form-control" id="keywords" name="keywords" value="{{ old('keywords') }}" placeholder="transformer, self-attention, deep learning">
                    </div>

                    <!-- Abstract -->
                    <div class="col-12">
                        <label for="abstract" class="form-label">Abstract</label>
                        <textarea class="form-control" id="abstract" name="abstract" rows="5" placeholder="Paste the research abstract here..." required>{{ old('abstract') }}</textarea>
                    </div>

                    <!-- PDF Upload -->
                    <div class="col-12">
                        <label for="pdf_file" class="form-label">Select PDF Document</label>
                        <input class="form-control" type="file" id="pdf_file" name="pdf_file" accept=".pdf" required>
                        <small class="text-secondary d-block mt-1">Maximum file size: 20MB. Document must be in PDF format.</small>
                    </div>

                    <div class="col-12 mt-4 d-flex gap-2">
                        <button type="reset" class="btn btn-ghost px-4">Reset</button>
                        <button type="submit" class="btn-primary-glow px-4">Publish Manuscript</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
