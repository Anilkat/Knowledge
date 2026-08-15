@extends('layouts.app')
@section('title', 'Book Catalog')

@section('content')
<div class="container-fluid px-0">
    <!-- Header & Action Bar -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="h4 mb-1" style="font-weight: 800; color: #0f172a;">
                <i class="bi bi-journal-album text-primary me-2"></i>Gyankosh Library Catalog
            </h2>
            <p class="text-secondary mb-0 small">Explore physical and digital resources via Keyword Search or AI Semantic Vector Search.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if(Auth::user()->hasRole(['admin', 'librarian']))
                <button class="btn btn-sm btn-outline-secondary fw-semibold d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#bulkImportModal" style="border-radius: 10px; padding: 7px 14px;">
                    <i class="bi bi-file-earmark-spreadsheet-fill text-success"></i> Bulk Import CSV
                </button>
                <a href="{{ route('books.create') }}" class="btn btn-sm btn-primary fw-semibold d-inline-flex align-items-center gap-2" style="border-radius: 10px; padding: 7px 16px;">
                    <i class="bi bi-plus-circle-fill"></i> Add New Book
                </a>
            @endif
        </div>
    </div>

    <!-- Search & Filter Card -->
    <div class="card border-0 p-4 mb-4" style="background: #ffffff; border-radius: 18px; border: 1px solid #e2e8f0; box-shadow: 0 4px 18px rgba(0,0,0,0.03);">
        <form action="{{ route('books.index') }}" method="GET" id="catalogSearchForm" class="row g-3 align-items-center">
            <div class="col-lg-6 col-md-12">
                <div class="position-relative d-flex align-items-center">
                    <i class="bi bi-search position-absolute text-muted" style="left: 16px; font-size: 1.1rem;"></i>
                    <input type="text" name="search" id="catalogSearchInput" value="{{ $query }}" class="form-control" placeholder="Search by barcode, copy code (e.g. BK-001-CP1), ISBN, title, author..." style="padding-left: 46px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 12px; color: #0f172a; height: 46px; font-size: 0.92rem; font-weight: 500;">
                    @if($query)
                        <a href="{{ route('books.index') }}" class="position-absolute text-secondary" style="right: 14px; text-decoration: none;" title="Clear">
                            <i class="bi bi-x-circle-fill"></i>
                        </a>
                    @endif
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6">
                <button type="button" class="btn btn-outline-primary fw-bold w-100 d-flex align-items-center justify-content-center gap-2" style="height: 46px; border-radius: 12px; border-width: 1.5px;" data-bs-toggle="modal" data-bs-target="#barcodeScannerModal" title="Scan Barcode using Camera or USB Scanner">
                    <i class="bi bi-upc-scan" style="font-size: 1.15rem;"></i>
                    <span>Scan Barcode</span>
                </button>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="d-flex align-items-center justify-content-around h-100 p-2" style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 12px; height: 46px;">
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="radio" name="type" id="typeKeyword" value="keyword" {{ $searchType !== 'semantic' ? 'checked' : '' }}>
                        <label class="form-check-label small fw-bold text-dark" style="cursor: pointer;" for="typeKeyword">Keyword</label>
                    </div>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="radio" name="type" id="typeSemantic" value="semantic" {{ $searchType === 'semantic' ? 'checked' : '' }}>
                        <label class="form-check-label small fw-bold text-primary" style="cursor: pointer;" for="typeSemantic">
                            <i class="bi bi-stars text-warning me-1"></i>Semantic
                        </label>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 d-grid">
                <button type="submit" class="btn btn-primary fw-bold" style="height: 46px; border-radius: 12px;">
                    <i class="bi bi-search me-1"></i> Search
                </button>
            </div>
        </form>
    </div>

    <!-- Search Results Feedback -->
    @if($query)
        <div class="alert border-0 p-3 mb-4 d-flex justify-content-between align-items-center" style="background: rgba(37, 99, 235, 0.08); border-left: 4px solid #2563eb !important; border-radius: 12px;">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-info-circle-fill text-primary" style="font-size: 1.1rem;"></i>
                <span class="text-dark small">
                    Found <strong>{{ $books->total() }}</strong> catalog match(es) for "<strong>{{ $query }}</strong>" 
                    using <span class="badge bg-primary text-white ms-1">{{ strtoupper($searchType) }} SEARCH</span>
                </span>
            </div>
            <a href="{{ route('books.index') }}" class="btn btn-sm btn-outline-secondary fw-semibold" style="font-size: 0.8rem; border-radius: 8px;">
                <i class="bi bi-x-circle me-1"></i> Clear Search
            </a>
        </div>
    @endif

    <!-- Catalog Grid -->
    <div class="row g-4 mb-4">
        @forelse($books as $book)
            <div class="col-xl-4 col-md-6 col-sm-12">
                <div class="card border-0 h-100 p-3" style="background: #ffffff; border-radius: 18px; border: 1px solid #e2e8f0; box-shadow: 0 4px 16px rgba(0,0,0,0.03); transition: transform 0.2s ease, box-shadow 0.2s ease; position: relative;">
                    @if(isset($book->search_score))
                        <div style="position: absolute; top: 14px; right: 14px; z-index: 5;">
                            <span class="badge" style="background: rgba(34, 197, 94, 0.12); color: #16a34a; border: 1px solid rgba(34,197,94,0.3); font-size: 0.75rem; padding: 5px 10px; border-radius: 20px; font-weight: 700;">
                                <i class="bi bi-stars me-1"></i>{{ round($book->search_score) }}% Match
                            </span>
                        </div>
                    @endif

                    <div class="card-body p-2 d-flex flex-column h-100">
                        <div class="d-flex gap-3 mb-3 align-items-start">
                            <!-- Book Cover Thumbnail -->
                            <div class="flex-shrink-0 rounded-3 d-flex flex-column align-items-center justify-content-center" style="width: 82px; height: 114px; background: linear-gradient(135deg, #1e40af, #2563eb, #3b82f6); border: 1px solid #60a5fa; border-radius: 10px; overflow: hidden; position: relative; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" style="width: 100%; height: 100%; object-fit: cover;" alt="Cover">
                                @else
                                    <i class="bi bi-journal-text text-white" style="font-size: 2rem;"></i>
                                    <span style="font-size: 0.55rem; color: #ffffff; font-weight: 700; text-transform: uppercase; margin-top: 4px; padding: 0 4px; text-align: center; white-space: nowrap; overflow: hidden; width: 100%; text-shadow: 0 1px 2px rgba(0,0,0,0.3);">{{ $book->category?->name ?? 'Book' }}</span>
                                @endif
                            </div>
                            <!-- Title & Metadata -->
                            <div class="flex-grow-1" style="min-width: 0; overflow: hidden;">
                                <div class="d-flex align-items-center gap-1 flex-wrap mb-1">
                                    <span class="badge" style="background: rgba(37, 99, 235, 0.08); color: #2563eb; font-size: 0.72rem; font-weight: 700; padding: 3px 7px; border-radius: 6px;">
                                        {{ $book->subject?->name ?? 'General' }}
                                    </span>
                                    @if($book->book_code)
                                        <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.68rem;" title="Book Code Identifier">
                                            {{ $book->book_code }}
                                        </span>
                                    @endif
                                </div>
                                <h5 class="mb-1" style="font-size: 0.96rem; font-weight: 800; line-height: 1.35; color: #0f172a; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; word-break: break-word; max-width: 100%;">
                                    <a href="{{ route('books.show', $book->id) }}" class="text-dark text-decoration-none" style="color: #0f172a;" title="{{ $book->title }}">
                                        {{ $book->title }}
                                    </a>
                                </h5>
                                <p class="text-secondary mb-1 small fw-semibold text-truncate" style="max-width: 100%;"><i class="bi bi-person me-1"></i>{{ $book->author?->name ?? 'Unknown Author' }}</p>
                                <small class="text-muted font-monospace d-block text-truncate" style="font-size: 0.75rem;">
                                    <i class="bi bi-upc me-1 text-primary"></i>ISBN: {{ $book->isbn ?? 'N/A' }}
                                </small>
                            </div>
                        </div>

                        <!-- Description Snippet -->
                        <p class="text-secondary flex-grow-1 mb-2" style="font-size: 0.84rem; line-height: 1.45; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            {{ $book->description ?: 'No description available for this book catalog entry.' }}
                        </p>

                        <!-- Copy Barcodes Preview -->
                        @if($book->copies && $book->copies->count() > 0)
                            <div class="mb-3 p-2 rounded-2" style="background: #f8fafc; border: 1px solid #f1f5f9;">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <small class="text-muted fw-bold" style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                        <i class="bi bi-upc-scan me-1 text-primary"></i>Copy Barcode(s):
                                    </small>
                                    <span class="badge bg-secondary-subtle text-secondary" style="font-size: 0.65rem;">{{ $book->copies->count() }} {{ Str::plural('Copy', $book->copies->count()) }}</span>
                                </div>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($book->copies->take(4) as $copy)
                                        @php
                                            $isMatched = $query && (stripos($copy->copy_code, $query) !== false);
                                        @endphp
                                        <span class="badge {{ $isMatched ? 'bg-success text-white shadow-sm' : ($copy->status === 'available' ? 'bg-light text-dark border' : 'bg-secondary-subtle text-muted') }} font-monospace" style="font-size: 0.72rem; padding: 3px 6px;" title="Status: {{ ucfirst($copy->status) }}">
                                            @if($isMatched)<i class="bi bi-check-circle me-1"></i>@endif{{ $copy->copy_code }}
                                        </span>
                                    @endforeach
                                    @if($book->copies->count() > 4)
                                        <span class="badge bg-light text-muted border font-monospace" style="font-size: 0.7rem;">+{{ $book->copies->count() - 4 }} more</span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- Footer Details & Status -->
                        <div class="pt-2 border-top d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                            <div>
                                <small class="text-uppercase text-muted fw-bold d-block" style="font-size: 0.68rem; letter-spacing: 0.04em;">Location</small>
                                <span class="small fw-semibold text-dark"><i class="bi bi-geo-alt me-1 text-secondary"></i>{{ $book->location?->shelf ?? 'Main' }} ({{ $book->location?->rack ?? 'Rack 1' }})</span>
                            </div>
                            <div>
                                @if(($book->available_copies ?? 0) > 0)
                                    <span class="badge" style="background: rgba(34, 197, 94, 0.12); color: #16a34a; font-weight: 700; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem;">
                                        {{ $book->available_copies }} / {{ $book->total_copies }} Available
                                    </span>
                                @else
                                    <span class="badge" style="background: rgba(239, 68, 68, 0.12); color: #dc2626; font-weight: 700; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem;">
                                        0 / {{ $book->total_copies }} Available
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="card border-0 p-5" style="background: #ffffff; border-radius: 18px; border: 1px solid #e2e8f0;">
                    <i class="bi bi-upc-scan text-secondary mb-3" style="font-size: 3rem;"></i>
                    <h5 class="fw-bold text-dark">No Books Found</h5>
                    <p class="text-secondary small mb-0">We couldn't find any books matching barcode or keyword "<strong>{{ $query }}</strong>" in the library catalog.</p>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination Footer -->
    @if(method_exists($books, 'links'))
    <div class="card border-0 p-3 mb-4" style="background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0;">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="text-secondary small font-monospace" style="color: #64748b; font-size: 0.88rem;">
                Showing {{ method_exists($books, 'firstItem') ? ($books->firstItem() ?? 0) : ($books->count() ? 1 : 0) }} to {{ method_exists($books, 'lastItem') ? ($books->lastItem() ?? 0) : $books->count() }} of {{ method_exists($books, 'total') ? $books->total() : $books->count() }} entries
            </div>
            <div>
                {{ $books->appends(request()->query())->links('pagination.custom') }}
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Barcode & QR Scanner Modal -->
<div class="modal fade" id="barcodeScannerModal" tabindex="-1" aria-labelledby="barcodeScannerModalLabel" aria-hidden="true" style="backdrop-filter: blur(8px);">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-bottom p-4" style="background: linear-gradient(135deg, #1e293b, #0f172a); color: #ffffff;">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: rgba(99, 102, 241, 0.2); border: 1px solid rgba(99, 102, 241, 0.4);">
                        <i class="bi bi-upc-scan text-primary" style="font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-0" id="barcodeScannerModalLabel">Book Barcode Scanner</h5>
                        <small class="text-white-50" style="font-size: 0.75rem;">Scan book ISBN, copy barcode (e.g., BK-001-CP1), or QR code</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Nav Tabs for Scanner Type -->
                <ul class="nav nav-pills nav-fill mb-3 gap-2" id="scannerModeTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold py-2" id="camera-scan-tab" data-bs-toggle="pill" data-bs-target="#camera-scan-pane" type="button" role="tab" style="border-radius: 12px; font-size: 0.88rem;">
                            <i class="bi bi-camera-video-fill me-1"></i> Webcam / Camera Scanner
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold py-2" id="usb-scan-tab" data-bs-toggle="pill" data-bs-target="#usb-scan-pane" type="button" role="tab" style="border-radius: 12px; font-size: 0.88rem;">
                            <i class="bi bi-upc me-1"></i> USB Hardware Scanner
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="scannerModeTabContent">
                    <!-- Tab 1: Camera Scanner -->
                    <div class="tab-pane fade show active text-center" id="camera-scan-pane" role="tabpanel">
                        <div id="barcode-scanner-reader" class="rounded-4 overflow-hidden mx-auto position-relative" style="width: 100%; max-width: 480px; min-height: 280px; background: #0f172a; border: 2px dashed #4f46e5; display: flex; align-items: center; justify-content: center;">
                            <div id="camera-placeholder" class="text-white p-4">
                                <i class="bi bi-camera text-primary mb-2" style="font-size: 2.5rem;"></i>
                                <p class="mb-2 fw-semibold">Camera is ready</p>
                                <button type="button" class="btn btn-primary btn-sm fw-bold px-3 rounded-pill" onclick="startBarcodeScanner()">
                                    <i class="bi bi-play-circle-fill me-1"></i> Start Camera Scan
                                </button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center align-items-center gap-2 mt-3 flex-wrap">
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill fw-semibold" id="stopScannerBtn" onclick="stopBarcodeScanner()" style="display: none;">
                                <i class="bi bi-stop-circle me-1"></i> Stop Camera
                            </button>
                            <span class="badge bg-light text-dark border small p-2" style="font-size: 0.78rem;">
                                <i class="bi bi-info-circle text-primary me-1"></i>Point camera at the ISBN barcode or Copy QR sticker
                            </span>
                        </div>
                    </div>

                    <!-- Tab 2: USB Scanner Mode -->
                    <div class="tab-pane fade" id="usb-scan-pane" role="tabpanel">
                        <div class="p-4 rounded-4 text-center" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="mb-3">
                                <i class="bi bi-upc-scan text-indigo mb-2" style="font-size: 3rem; color: #4f46e5;"></i>
                                <h6 class="fw-bold text-dark mb-1">USB Scanner Laser Wedge Active</h6>
                                <p class="text-secondary small mb-3">Plug in your handheld barcode scanner and scan the book barcode sticker.</p>
                            </div>
                            <div class="position-relative mx-auto" style="max-width: 420px;">
                                <input type="text" id="usbScannerInput" class="form-control form-control-lg text-center font-monospace fw-bold" placeholder="Waiting for barcode swipe..." style="height: 52px; border-radius: 12px; border: 2px solid #6366f1; letter-spacing: 1px;" autofocus>
                            </div>
                            <small class="text-muted d-block mt-2" style="font-size: 0.75rem;">The scanner will automatically submit upon detection.</small>
                        </div>
                    </div>
                </div>

                <!-- Scan Feedback Banner -->
                <div id="scanResultFeedback" class="mt-3 p-3 rounded-3" style="display: none; background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 1.2rem;"></i>
                            <div>
                                <span class="fw-bold text-dark d-block" id="scanDetectedText">Barcode Detected:</span>
                                <small class="text-muted font-monospace" id="scanDetectedCode"></small>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-success fw-bold px-3 rounded-pill" id="scanProceedBtn">
                            Search Now <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top p-3 bg-light">
                <button type="button" class="btn btn-sm btn-secondary fw-semibold rounded-pill px-3" data-bs-dismiss="modal" onclick="stopBarcodeScanner()">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Import Modal -->
@if(Auth::user()->hasRole(['admin', 'librarian']))
<div class="modal fade" id="bulkImportModal" tabindex="-1" aria-labelledby="bulkImportModalLabel" aria-hidden="true" style="backdrop-filter: blur(8px);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="background: #ffffff; border-radius: 18px; box-shadow: 0 20px 40px rgba(0,0,0,0.15);">
            <div class="modal-header border-bottom p-4" style="border-color: #f1f5f9 !important;">
                <h5 class="modal-title fw-extrabold text-dark" id="bulkImportModalLabel">
                    <i class="bi bi-file-earmark-spreadsheet-fill text-success me-2"></i>Bulk Import Books
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('books.bulk-import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <p class="text-secondary small mb-3">Upload a CSV file containing catalog entries. The CSV should contain columns: <code>Book Code, ISBN, Title, Subtitle, Author, Publisher, Subject, Category, Edition, Language, Year, Description, Keywords, Total Copies</code>.</p>
                    
                    <div class="mb-3">
                        <label for="csv_file" class="form-label small fw-bold text-dark">Select CSV File</label>
                        <input class="form-control" type="file" id="csv_file" name="csv_file" accept=".csv" required style="border-radius: 10px;">
                    </div>
                </div>
                <div class="modal-footer border-top p-3" style="border-color: #f1f5f9 !important;">
                    <button type="button" class="btn btn-sm btn-light fw-bold" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary fw-bold px-4">Start Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    let html5QrCode = null;
    let isScannerRunning = false;

    // Beep sound generator for barcode scan feedback
    function playScanBeep() {
        try {
            const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(1200, audioCtx.currentTime); // High pleasant pitch
            gain.gain.setValueAtTime(0.2, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.15);
            osc.connect(gain);
            gain.connect(audioCtx.destination);
            osc.start();
            osc.stop(audioCtx.currentTime + 0.15);
        } catch(e) {
            console.debug('Audio beep unavailable:', e);
        }
    }

    function handleDetectedBarcode(decodedText) {
        playScanBeep();
        const cleanCode = decodedText.trim();

        // Display feedback banner
        const feedback = document.getElementById('scanResultFeedback');
        const codeDisplay = document.getElementById('scanDetectedCode');
        const proceedBtn = document.getElementById('scanProceedBtn');

        if (codeDisplay) codeDisplay.innerText = cleanCode;
        if (feedback) feedback.style.display = 'block';

        // Auto populate search input
        const searchInput = document.getElementById('catalogSearchInput');
        if (searchInput) searchInput.value = cleanCode;

        // Stop camera if running
        stopBarcodeScanner();

        // Perform instant API lookup or form submission
        proceedBtn.onclick = function() {
            executeSearchWithBarcode(cleanCode);
        };

        // Quick auto-redirect if single exact match found
        fetch(`{{ route('books.barcode-lookup') }}?code=${encodeURIComponent(cleanCode)}`)
            .then(res => res.json())
            .then(data => {
                if (data && data.success && data.url) {
                    if (codeDisplay) {
                        codeDisplay.innerHTML = `<strong>${cleanCode}</strong> — <em>${data.book.title}</em> (${data.match_type})`;
                    }
                    setTimeout(() => {
                        window.location.href = data.url;
                    }, 600);
                } else {
                    setTimeout(() => {
                        executeSearchWithBarcode(cleanCode);
                    }, 500);
                }
            })
            .catch(() => {
                setTimeout(() => {
                    executeSearchWithBarcode(cleanCode);
                }, 500);
            });
    }

    function executeSearchWithBarcode(barcode) {
        const modalEl = document.getElementById('barcodeScannerModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();

        const form = document.getElementById('catalogSearchForm');
        const input = document.getElementById('catalogSearchInput');
        if (input && form) {
            input.value = barcode;
            form.submit();
        }
    }

    function startBarcodeScanner() {
        const placeholder = document.getElementById('camera-placeholder');
        if (placeholder) placeholder.style.display = 'none';
        const stopBtn = document.getElementById('stopScannerBtn');
        if (stopBtn) stopBtn.style.display = 'inline-block';

        if (!html5QrCode) {
            html5QrCode = new Html5Qrcode("barcode-scanner-reader", {
                experimentalFeatures: { useBarCodeDetectorIfSupported: true },
                verbose: false
            });
        }

        const config = { 
            fps: 30, 
            qrbox: function(viewfinderWidth, viewfinderHeight) {
                return {
                    width: Math.min(Math.floor(viewfinderWidth * 0.92), 340),
                    height: Math.min(Math.floor(viewfinderHeight * 0.65), 180)
                };
            },
            aspectRatio: 1.333,
            formatsToSupport: [
                Html5QrcodeSupportedFormats.CODE_128,
                Html5QrcodeSupportedFormats.CODE_39,
                Html5QrcodeSupportedFormats.CODE_93,
                Html5QrcodeSupportedFormats.EAN_13,
                Html5QrcodeSupportedFormats.EAN_8,
                Html5QrcodeSupportedFormats.UPC_A,
                Html5QrcodeSupportedFormats.UPC_E,
                Html5QrcodeSupportedFormats.UPC_EAN_EXTENSION,
                Html5QrcodeSupportedFormats.ITF,
                Html5QrcodeSupportedFormats.CODABAR,
                Html5QrcodeSupportedFormats.QR_CODE
            ]
        };

        Html5Qrcode.getCameras().then(cameras => {
            if (cameras && cameras.length) {
                // Prefer rear / back camera if on mobile
                let selectedCam = cameras[cameras.length - 1].id;
                for (let c of cameras) {
                    if (c.label.toLowerCase().includes('back') || c.label.toLowerCase().includes('rear')) {
                        selectedCam = c.id;
                        break;
                    }
                }

                html5QrCode.start(
                    selectedCam,
                    config,
                    (decodedText, decodedResult) => {
                        handleDetectedBarcode(decodedText);
                    },
                    (errorMessage) => {
                        // Continuous scanning log, ignore per-frame parse misses
                    }
                ).then(() => {
                    isScannerRunning = true;
                }).catch(err => {
                    console.error("Camera start failed:", err);
                    alert("Could not access camera. Please verify camera permissions or use the USB Hardware Scanner tab.");
                    resetCameraUI();
                });
            } else {
                alert("No cameras detected on this device. Please use the USB Scanner tab.");
                resetCameraUI();
            }
        }).catch(err => {
            console.error("Error getting cameras:", err);
            alert("Camera device access failed. Please use the USB Scanner tab.");
            resetCameraUI();
        });
    }

    function stopBarcodeScanner() {
        if (html5QrCode && isScannerRunning) {
            html5QrCode.stop().then(() => {
                isScannerRunning = false;
                resetCameraUI();
            }).catch(err => {
                console.debug("Error stopping scanner:", err);
                resetCameraUI();
            });
        } else {
            resetCameraUI();
        }
    }

    function resetCameraUI() {
        const placeholder = document.getElementById('camera-placeholder');
        if (placeholder) placeholder.style.display = 'block';
        const stopBtn = document.getElementById('stopScannerBtn');
        if (stopBtn) stopBtn.style.display = 'none';
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Stop scanner when modal closes
        const modalEl = document.getElementById('barcodeScannerModal');
        if (modalEl) {
            modalEl.addEventListener('hidden.bs.modal', function() {
                stopBarcodeScanner();
                const feedback = document.getElementById('scanResultFeedback');
                if (feedback) feedback.style.display = 'none';
            });

            modalEl.addEventListener('shown.bs.modal', function() {
                // Focus USB input when opening modal
                const usbInput = document.getElementById('usbScannerInput');
                if (usbInput) usbInput.focus();
            });
        }

        // USB scanner input handler
        const usbInput = document.getElementById('usbScannerInput');
        if (usbInput) {
            usbInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const code = this.value.trim();
                    if (code) {
                        handleDetectedBarcode(code);
                    }
                }
            });
        }

        // Tab switches inside modal
        const usbTab = document.getElementById('usb-scan-tab');
        if (usbTab) {
            usbTab.addEventListener('shown.bs.tab', function() {
                stopBarcodeScanner();
                const usbInput = document.getElementById('usbScannerInput');
                if (usbInput) {
                    usbInput.focus();
                    usbInput.select();
                }
            });
        }

        const cameraTab = document.getElementById('camera-scan-tab');
        if (cameraTab) {
            cameraTab.addEventListener('shown.bs.tab', function() {
                startBarcodeScanner();
            });
        }
    });
</script>
@endsection

