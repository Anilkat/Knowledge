@extends('layouts.app')
@section('title', 'Edit Book: ' . $book->title)

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12">
        <a href="{{ route('books.index') }}" class="btn-ghost text-decoration-none" style="display:inline-flex; align-items:center; gap:8px;">
            <i class="bi bi-arrow-left"></i> Back to Catalog
        </a>
    </div>
</div>

<div class="row g-4 animate-in">
    <!-- Left Column: AI OCR cover Scanner -->
    <div class="col-lg-4">
        <div class="glass-card mb-4" style="border-color: rgba(6, 214, 160, 0.25);">
            <div class="card-body p-4">
                <h5 style="font-weight: 800; margin-bottom: 16px; color: var(--text-primary);">
                    <i class="bi bi-stars" style="color: var(--accent);"></i> AI OCR Cover Scan
                </h5>
                <p class="text-secondary" style="font-size: 0.82rem; line-height: 1.4;">Upload a scan/photo of the book's cover page. Our AI microservice will run EasyOCR to extract titles, authors, and ISBNs to auto-populate the cataloging form.</p>

                <!-- OCR Scanner Form -->
                <div id="ocrUploadZone" class="text-center py-4 px-2 rounded-3 mb-3" style="border: 2px dashed var(--border-subtle); background: var(--bg-glass); cursor: pointer; transition: all 0.2s;">
                    <i class="bi bi-camera-fill text-muted" id="ocrIcon" style="font-size: 2.5rem; display: block; margin-bottom: 10px;"></i>
                    <span class="text-secondary" id="ocrText" style="font-size: 0.85rem; font-weight: 500;">Click to upload cover photo</span>
                    <input type="file" id="ocrInput" accept="image/*" style="display: none;">
                </div>

                <div id="ocrStatus" class="alert-glass success" style="display: none; padding: 8px 12px; font-size: 0.78rem;">
                    <i class="bi bi-arrow-repeat spin"></i> Processing cover image...
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Cataloging Form -->
    <div class="col-lg-8">
        <div class="glass-card">
            <div class="card-body p-4">
                <h5 style="font-weight: 800; margin-bottom: 24px; color: var(--text-primary);"><i class="bi bi-journal-plus"></i> Cataloging Details</h5>

                @if ($errors->any())
                    <div class="alert-glass error mb-4">
                        <ul class="mb-0" style="padding-left: 16px; font-size: 0.85rem;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="bookForm" action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="row g-3">
                    @csrf
                    @method('PUT')

                    <!-- Core identifiers -->
                    <div class="col-md-6">
                        <label for="book_code" class="form-label">Book Code (Unique Code)</label>
                        <input type="text" class="form-control" id="book_code" name="book_code" value="{{ old('book_code', $book->book_code) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="isbn" class="form-label">ISBN</label>
                        <input type="text" class="form-control" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" required>
                    </div>

                    <!-- Book titles -->
                    <div class="col-md-12">
                        <label for="title" class="form-label">Book Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $book->title) }}" required>
                    </div>
                    <div class="col-md-12">
                        <label for="subtitle" class="form-label">Subtitle (Optional)</label>
                        <input type="text" class="form-control" id="subtitle" name="subtitle" value="{{ old('subtitle', $book->subtitle) }}">
                    </div>

                    <!-- Foreign relations mapping -->
                    <div class="col-md-6">
                        <label for="author_id" class="form-label">Author</label>
                        <select class="form-select" id="author_id" name="author_id" required>
                            <option value="">-- Choose Author --</option>
                            @foreach($authors as $author)
                                <option value="{{ $author->id }}" {{ old('author_id', $book->author_id) == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="publisher_id" class="form-label">Publisher</label>
                        <select class="form-select" id="publisher_id" name="publisher_id" required>
                            <option value="">-- Choose Publisher --</option>
                            @foreach($publishers as $pub)
                                <option value="{{ $pub->id }}" {{ old('publisher_id', $book->publisher_id) == $pub->id ? 'selected' : '' }}>{{ $pub->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="subject_id" class="form-label">Subject Area</label>
                        <select class="form-select" id="subject_id" name="subject_id" required>
                            <option value="">-- Choose Subject --</option>
                            @foreach($subjects as $sub)
                                <option value="{{ $sub->id }}" {{ old('subject_id', $book->subject_id) == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="category_id" class="form-label">Category</label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="">-- Choose Category --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="location_id" class="form-label">Storage Location</label>
                        <select class="form-select" id="location_id" name="location_id" required>
                            <option value="">-- Choose Location --</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" {{ old('location_id', $book->location_id) == $loc->id ? 'selected' : '' }}>{{ $loc->shelf }} - {{ $loc->rack }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Meta information -->
                    <div class="col-md-4">
                        <label for="edition" class="form-label">Edition</label>
                        <input type="text" class="form-control" id="edition" name="edition" value="{{ old('edition', $book->edition) }}" placeholder="e.g. 1st Edition">
                    </div>
                    <div class="col-md-4">
                        <label for="language" class="form-label">Language</label>
                        <input type="text" class="form-control" id="language" name="language" value="{{ old('language', $book->language) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="publication_year" class="form-label">Publication Year</label>
                        <input type="number" class="form-control" id="publication_year" name="publication_year" value="{{ old('publication_year', date('Y')) }}">
                    </div>

                    <div class="col-md-12">
                        <label for="keywords" class="form-label">Keywords (Comma separated, for recommendations)</label>
                        <input type="text" class="form-control" id="keywords" name="keywords" value="{{ old('keywords', $book->keywords) }}" placeholder="algorithms, sorting, programming...">
                    </div>

                    <div class="col-md-12">
                        <label for="description" class="form-label">Description / Abstract</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $book->description) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label for="total_copies" class="form-label">Total Copy Quantity</label>
                        <input type="number" class="form-control" id="total_copies" name="total_copies" value="{{ old('total_copies', $book->total_copies) }}" min="1" required>
                    </div>
                    <div class="col-md-6">
                        <label for="cover_image" class="form-label">Standard Cover Image</label>
                        <input class="form-control" type="file" id="cover_image" name="cover_image" accept="image/*">
                    </div>

                    <div class="col-12 mt-4 d-flex gap-2">
                        <button type="reset" class="btn btn-ghost px-4">Reset Form</button>
                        <button type="submit" class="btn-primary-glow px-4">Register Book</button>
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
        status.className = 'alert-glass success';
        status.innerHTML = '<i class="bi bi-arrow-repeat spinner-border spinner-border-sm me-2"></i> Parsing cover with EasyOCR AI...';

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
                
                // Auto fill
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
                if (data.category && !data.category_id) {
                    document.getElementById('keywords').value = 'Category: ' + data.category;
                }
                if (data.location && !data.location_id) {
                    document.getElementById('keywords').value = (document.getElementById('keywords').value || '') + ' Location: ' + data.location;
                }

                // Set selections
                if (data.author_id) {
                    document.getElementById('author_id').value = data.author_id;
                }
                if (data.publisher_id) {
                    document.getElementById('publisher_id').value = data.publisher_id;
                }

                status.className = 'alert-glass success';
                status.innerHTML = '<i class="bi bi-check-circle-fill text-success me-2"></i> Cover parsed successfully!';
            } else {
                status.className = 'alert-glass error';
                status.innerHTML = '<i class="bi bi-exclamation-triangle-fill text-danger me-2"></i> Could not extract fields from this cover.';
            }
        })
        .catch(() => {
            status.className = 'alert-glass error';
            status.innerHTML = '<i class="bi bi-exclamation-triangle-fill text-danger me-2"></i> Connection error with FastAPI OCR.';
        });
    });
</script>
<style>
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .spinner-border-sm {
        animation: spin 1s linear infinite;
    }
</style>
@endsection
