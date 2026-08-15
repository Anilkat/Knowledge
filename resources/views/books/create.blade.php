@extends('layouts.app')
@section('title', 'Add New Book')

@section('extra-css')
<style>
    .animate-fade-in {
        animation: fadeIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Top Header Banner */
    .create-header-banner {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius);
        padding: 24px 28px;
        margin-bottom: 24px;
        backdrop-filter: blur(16px);
        box-shadow: var(--shadow-card);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        position: relative;
        overflow: hidden;
    }
    .create-header-banner::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary), var(--accent), #10b981);
    }
    .banner-title-group {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .banner-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(6, 214, 160, 0.15));
        border: 1px solid rgba(99, 102, 241, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: var(--primary-light);
        box-shadow: var(--shadow-glow);
    }
    .banner-title-group h2 {
        font-size: 1.35rem;
        font-weight: 800;
        margin: 0 0 2px 0;
        color: var(--text-primary);
        letter-spacing: -0.4px;
    }
    .banner-title-group p {
        margin: 0;
        font-size: 0.84rem;
        color: var(--text-muted);
    }

    /* Back Link Button */
    .btn-back-link {
        background: var(--bg-glass);
        color: var(--text-primary) !important;
        border: 1px solid var(--border-subtle);
        padding: 9px 18px;
        border-radius: var(--radius-sm);
        font-weight: 600;
        font-size: 0.86rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.25s ease;
    }
    .btn-back-link:hover {
        background: var(--bg-card-hover);
        border-color: var(--border-glow);
        transform: translateX(-3px);
    }

    /* Glass Cards */
    .glass-form-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius);
        padding: 28px;
        backdrop-filter: blur(16px);
        box-shadow: var(--shadow-card);
        margin-bottom: 24px;
    }

    /* Section Headers Inside Form */
    .form-section-header {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 12px;
        margin-bottom: 20px;
        border-bottom: 1px solid var(--border-subtle);
    }
    .form-section-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: rgba(99, 102, 241, 0.15);
        color: var(--primary-light);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }
    .form-section-header h5 {
        font-size: 1rem;
        font-weight: 800;
        color: var(--text-primary);
        margin: 0;
    }

    /* Custom Input Controls */
    .custom-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.6px;
        margin-bottom: 8px;
        display: block;
    }
    .custom-input-field {
        background: var(--bg-input);
        border: 1px solid var(--border-subtle);
        color: var(--text-primary);
        padding: 11px 16px;
        border-radius: var(--radius-sm);
        width: 100%;
        font-size: 0.9rem;
        transition: all 0.25s ease;
    }
    .custom-input-field:focus {
        background: var(--bg-card-hover);
        border-color: var(--primary-light);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        outline: none;
    }
    .custom-input-field::placeholder {
        color: var(--text-muted);
        opacity: 0.7;
    }
    select.custom-input-field option {
        background: var(--bg-card);
        color: var(--text-primary);
    }

    /* AI OCR Scanner Upload Box */
    .ocr-dropzone {
        border: 2px dashed rgba(99, 102, 241, 0.4);
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.05), rgba(6, 214, 160, 0.05));
        border-radius: var(--radius);
        padding: 32px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }
    .ocr-dropzone:hover {
        border-color: var(--primary-light);
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.12), rgba(6, 214, 160, 0.12));
        box-shadow: 0 0 20px rgba(99, 102, 241, 0.25);
    }
    .ocr-dropzone-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: rgba(99, 102, 241, 0.18);
        color: var(--primary-light);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin: 0 auto 14px auto;
        box-shadow: var(--shadow-glow);
    }

    /* Primary Action Buttons */
    .btn-submit-glow {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white !important;
        font-weight: 700;
        font-size: 0.92rem;
        padding: 12px 28px;
        border-radius: var(--radius-sm);
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 16px rgba(99, 102, 241, 0.38);
        transition: all 0.25s ease;
        cursor: pointer;
    }
    .btn-submit-glow:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 22px rgba(99, 102, 241, 0.55);
    }
    .btn-reset-ghost {
        background: var(--bg-glass);
        color: var(--text-secondary);
        border: 1px solid var(--border-subtle);
        font-weight: 600;
        font-size: 0.92rem;
        padding: 12px 24px;
        border-radius: var(--radius-sm);
        transition: all 0.2s ease;
    }
    .btn-reset-ghost:hover {
        background: var(--bg-card-hover);
        color: var(--text-primary);
    }
</style>
@endsection

@section('content')
<div class="animate-fade-in">

    {{-- Top Header Banner --}}
    <div class="create-header-banner">
        <div class="banner-title-group">
            <div class="banner-icon">
                <i class="bi bi-journal-plus"></i>
            </div>
            <div>
                <h2>New Book Registration</h2>
                <p>Add a new book title to the catalog or use AI OCR scanner to auto-extract details.</p>
            </div>
        </div>

        <a href="{{ route('books.index') }}" class="btn-back-link">
            <i class="bi bi-arrow-left"></i> Back to Catalog
        </a>
    </div>

    <div class="row g-4">

        {{-- Left Column: AI Cover Scanner & OCR --}}
        <div class="col-lg-4">
            <div class="glass-form-card" style="border-color: rgba(6, 214, 160, 0.3);">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge" style="background:rgba(6,214,160,0.2);color:var(--accent);padding:6px 12px;border-radius:20px;font-size:0.78rem;font-weight:700;">
                        <i class="bi bi-stars me-1"></i> AI Powered OCR
                    </span>
                </div>
                <h5 style="font-weight:800;color:var(--text-primary);margin-bottom:8px;">EasyOCR Cover Scan</h5>
                <p style="font-size:0.83rem;color:var(--text-muted);line-height:1.45;margin-bottom:20px;">
                    Upload a high-resolution photo or scan of the book cover. Our EasyOCR microservice will automatically parse the Title, Authors, and ISBN code.
                </p>

                {{-- Interactive Upload Box --}}
                <div id="ocrUploadZone" class="ocr-dropzone mb-3">
                    <div class="ocr-dropzone-icon" id="ocrIcon">
                        <i class="bi bi-camera-fill"></i>
                    </div>
                    <span id="ocrText" style="font-size:0.88rem;font-weight:700;color:var(--text-primary);display:block;">Click to Upload Cover Image</span>
                    <span style="font-size:0.78rem;color:var(--text-muted);display:block;margin-top:4px;">Supports PNG, JPG, WEBP up to 5MB</span>
                    <input type="file" id="ocrInput" accept="image/*" style="display: none;">
                </div>

                <div id="ocrStatus" style="display: none; padding: 12px 16px; border-radius: var(--radius-sm); font-size: 0.84rem; font-weight: 600;">
                    <i class="bi bi-arrow-repeat spin me-2"></i> Processing cover image...
                </div>

                <div class="mt-4 pt-3" style="border-top: 1px solid var(--border-subtle);">
                    <div style="font-size:0.76rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;margin-bottom:8px;">Tips for best results:</div>
                    <ul class="m-0 ps-3" style="font-size:0.8rem;color:var(--text-secondary);line-height:1.6;">
                        <li>Ensure cover text is legible and well-lit.</li>
                        <li>Back cover barcode scan will auto-fill ISBN.</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Right Column: Detailed Cataloging Form --}}
        <div class="col-lg-8">
            <div class="glass-form-card">

                @if ($errors->any())
                    <div class="alert alert-danger border-0 mb-4" style="background:rgba(239,68,68,0.15);color:#f87171;border-radius:var(--radius-sm);padding:14px 18px;">
                        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Please check the form errors below:</div>
                        <ul class="mb-0 ps-3" style="font-size:0.86rem;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="bookForm" action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- 1. Core Identifiers --}}
                    <div class="form-section-header">
                        <div class="form-section-icon">
                            <i class="bi bi-qr-code"></i>
                        </div>
                        <h5>1. Unique Identifiers</h5>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="book_code" class="custom-label">Book Code (Unique ID)</label>
                            <input type="text" class="custom-input-field" id="book_code" name="book_code" value="{{ old('book_code', 'BK-' . strtoupper(substr(md5(uniqid()), 0, 6))) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="isbn" class="custom-label">ISBN Code</label>
                            <input type="text" class="custom-input-field" id="isbn" name="isbn" value="{{ old('isbn') }}" placeholder="e.g., 978-0131103627" required>
                        </div>
                    </div>

                    {{-- 2. Title & Metadata --}}
                    <div class="form-section-header">
                        <div class="form-section-icon" style="background:rgba(16,185,129,0.15);color:#34d399;">
                            <i class="bi bi-book"></i>
                        </div>
                        <h5>2. Title & Bibliographic Info</h5>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-12">
                            <label for="title" class="custom-label">Book Title</label>
                            <input type="text" class="custom-input-field" id="title" name="title" value="{{ old('title') }}" placeholder="Enter full book title" required>
                        </div>
                        <div class="col-md-12">
                            <label for="subtitle" class="custom-label">Subtitle (Optional)</label>
                            <input type="text" class="custom-input-field" id="subtitle" name="subtitle" value="{{ old('subtitle') }}" placeholder="Enter subtitle or series title">
                        </div>
                        <div class="col-md-4">
                            <label for="edition" class="custom-label">Edition</label>
                            <input type="text" class="custom-input-field" id="edition" name="edition" value="{{ old('edition') }}" placeholder="e.g. 2nd Edition">
                        </div>
                        <div class="col-md-4">
                            <label for="language" class="custom-label">Language</label>
                            <input type="text" class="custom-input-field" id="language" name="language" value="{{ old('language', 'English') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label for="publication_year" class="custom-label">Publication Year</label>
                            <input type="number" class="custom-input-field" id="publication_year" name="publication_year" value="{{ old('publication_year', date('Y')) }}">
                        </div>
                    </div>

                    {{-- 3. Relations & Placement --}}
                    <div class="form-section-header">
                        <div class="form-section-icon" style="background:rgba(245,158,11,0.15);color:#fbbf24;">
                            <i class="bi bi-diagram-3"></i>
                        </div>
                        <h5>3. Relations & Placement</h5>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="author_id" class="custom-label">Author</label>
                            <select class="custom-input-field" id="author_id" name="author_id" required>
                                <option value="">-- Choose Author --</option>
                                @foreach($authors as $author)
                                    <option value="{{ $author->id }}" {{ old('author_id') == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="publisher_id" class="custom-label">Publisher</label>
                            <select class="custom-input-field" id="publisher_id" name="publisher_id" required>
                                <option value="">-- Choose Publisher --</option>
                                @foreach($publishers as $pub)
                                    <option value="{{ $pub->id }}" {{ old('publisher_id') == $pub->id ? 'selected' : '' }}>{{ $pub->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="subject_id" class="custom-label">Subject Area</label>
                            <select class="custom-input-field" id="subject_id" name="subject_id" required>
                                <option value="">-- Choose Subject --</option>
                                @foreach($subjects as $sub)
                                    <option value="{{ $sub->id }}" {{ old('subject_id') == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="category_id" class="custom-label">Category</label>
                            <select class="custom-input-field" id="category_id" name="category_id" required>
                                <option value="">-- Choose Category --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="location_id" class="custom-label">Shelf Location</label>
                            <select class="custom-input-field" id="location_id" name="location_id" required>
                                <option value="">-- Choose Location --</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ old('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->shelf }} - {{ $loc->rack }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- 4. Description, Keywords & Copies --}}
                    <div class="form-section-header">
                        <div class="form-section-icon" style="background:rgba(168,85,247,0.15);color:#c084fc;">
                            <i class="bi bi-file-text"></i>
                        </div>
                        <h5>4. Description & Inventory</h5>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-12">
                            <label for="keywords" class="custom-label">Keywords (For AI Recommendations)</label>
                            <input type="text" class="custom-input-field" id="keywords" name="keywords" value="{{ old('keywords') }}" placeholder="e.g. algorithms, data structures, computer science">
                        </div>

                        <div class="col-md-12">
                            <label for="description" class="custom-label">Abstract / Overview</label>
                            <textarea class="custom-input-field" id="description" name="description" rows="3" placeholder="Provide a summary of the book content...">{{ old('description') }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label for="total_copies" class="custom-label">Initial Copy Quantity</label>
                            <input type="number" class="custom-input-field" id="total_copies" name="total_copies" value="{{ old('total_copies', 1) }}" min="1" required>
                        </div>

                        <div class="col-md-6">
                            <label for="cover_image" class="custom-label">Book Cover Image</label>
                            <input class="custom-input-field" type="file" id="cover_image" name="cover_image" accept="image/*">
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3 pt-3" style="border-top: 1px solid var(--border-subtle);">
                        <button type="submit" class="btn-submit-glow">
                            <i class="bi bi-check-circle-fill"></i> Register & Add to Catalog
                        </button>
                        <button type="reset" class="btn-reset-ghost">Reset Form</button>
                    </div>
                </form>

            </div>
        </div>

    </div>

</div>
@endsection

@section('scripts')
<script>
    const zone = document.getElementById('ocrUploadZone');
    const input = document.getElementById('ocrInput');
    const status = document.getElementById('ocrStatus');
    const icon = document.getElementById('ocrIcon');
    const text = document.getElementById('ocrText');

    zone.addEventListener('click', () => input.click());

    input.addEventListener('change', function() {
        if (!this.files.length) return;
        const file = this.files[0];
        
        const fd = new FormData();
        fd.append('cover_file', file);
        
        status.style.display = 'block';
        status.style.background = 'rgba(99,102,241,0.15)';
        status.style.color = 'var(--primary-light)';
        status.style.border = '1px solid rgba(99,102,241,0.3)';
        status.innerHTML = '<i class="bi bi-arrow-repeat spin me-2"></i> Parsing cover with EasyOCR AI...';

        fetch('{{ route("books.ocr") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: fd
        })
        .then(r => r.json())
        .then(res => {
            if (res.success && res.data) {
                const data = res.data;
                
                // Auto fill fields
                if (data.title) document.getElementById('title').value = data.title;
                if (data.isbn) document.getElementById('isbn').value = data.isbn;
                if (data.edition) document.getElementById('edition').value = data.edition;
                if (data.publication_year) document.getElementById('publication_year').value = data.publication_year;
                if (data.publisher) document.getElementById('subtitle').value = data.publisher;
                if (data.category_id) document.getElementById('category_id').value = data.category_id;
                if (data.subject_id) document.getElementById('subject_id').value = data.subject_id;
                if (data.location_id) document.getElementById('location_id').value = data.location_id;
                if (data.co_authors) {
                    const subtitle = document.getElementById('subtitle');
                    subtitle.value = subtitle.value ? subtitle.value + ' | Co-authors: ' + data.co_authors : 'Co-authors: ' + data.co_authors;
                }

                if (data.author_id) document.getElementById('author_id').value = data.author_id;
                if (data.publisher_id) document.getElementById('publisher_id').value = data.publisher_id;

                status.style.background = 'rgba(16,185,129,0.15)';
                status.style.color = '#34d399';
                status.style.border = '1px solid rgba(16,185,129,0.3)';
                status.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i> Cover parsed and form auto-filled!';
            } else {
                status.style.background = 'rgba(239,68,68,0.15)';
                status.style.color = '#f87171';
                status.style.border = '1px solid rgba(239,68,68,0.3)';
                status.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-2"></i> Could not extract fields from this cover.';
            }
        })
        .catch(() => {
            status.style.background = 'rgba(239,68,68,0.15)';
            status.style.color = '#f87171';
            status.style.border = '1px solid rgba(239,68,68,0.3)';
            status.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-2"></i> Connection error with OCR microservice.';
        });
    });
</script>
<style>
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .spin {
        animation: spin 1s linear infinite;
        display: inline-block;
    }
</style>
@endsection
