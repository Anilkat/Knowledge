@extends('layouts.app')
@section('title', $book->title)

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <a href="{{ route('books.index') }}" class="btn-ghost text-decoration-none" style="display:inline-flex; align-items:center; gap:8px;">
            <i class="bi bi-arrow-left"></i> Back to Catalog
        </a>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-outline-primary fw-bold rounded-pill px-3 py-2 d-inline-flex align-items-center gap-2" onclick="openBarcodeModal('{{ $book->isbn ?: $book->book_code }}', '{{ addslashes($book->title) }}', '{{ $book->book_code }}', '{{ $book->isbn }}', '{{ $book->location?->shelf ?? 'Main' }} - {{ $book->location?->rack ?? 'Rack 1' }}')">
                <i class="bi bi-upc-scan fs-6"></i> Large Barcode Sticker
            </button>
            @if(Auth::user()->hasRole(['admin', 'librarian']))
                <a href="{{ route('books.edit', $book->id) }}" class="btn-primary-glow" style="text-decoration:none; display:inline-flex; align-items:center; gap:8px;">
                    <i class="bi bi-pencil-square"></i> Edit Book
                </a>
                <button type="button" class="btn btn-sm btn-outline-danger fw-bold rounded-pill px-3 py-2 d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#deleteBookModal">
                    <i class="bi bi-trash3-fill"></i> Delete Book
                </button>
            @endif
        </div>
    </div>
</div>

<div class="row g-4 animate-in">
    <!-- Left Column: Cover, Barcode & Key Info -->
    <div class="col-lg-4 col-md-5">
        <div class="glass-card mb-4">
            <div class="card-body p-4 text-center">
                <!-- Book Cover -->
                <div class="mx-auto mb-4 d-flex flex-column align-items-center justify-content-center" style="width: 170px; height: 235px; background: linear-gradient(135deg, #1e40af, #2563eb, #3b82f6); border: 2px solid #60a5fa; border-radius: 14px; overflow: hidden; position: relative; box-shadow: 0 8px 24px rgba(37, 99, 235, 0.3);">
                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" style="width: 100%; height: 100%; object-fit: cover;" alt="Cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div style="display: none;" class="flex-column align-items-center justify-content-center w-100 h-100">
                            <i class="bi bi-book text-white mb-2" style="font-size: 3.5rem;"></i>
                            <span class="text-white fw-bold text-uppercase px-2 text-center" style="font-size: 0.68rem; letter-spacing: 0.05em; text-shadow: 0 1px 3px rgba(0,0,0,0.4);">{{ $book->category?->name ?? 'Library Book' }}</span>
                        </div>
                    @else
                        <i class="bi bi-book text-white mb-2" style="font-size: 3.5rem;"></i>
                        <span class="text-white fw-bold text-uppercase px-2 text-center" style="font-size: 0.68rem; letter-spacing: 0.05em; text-shadow: 0 1px 3px rgba(0,0,0,0.4);">{{ $book->category?->name ?? 'Library Book' }}</span>
                    @endif
                </div>

                <h5 style="font-weight: 800; margin-bottom: 2px;">{{ $book->book_code }}</h5>
                <p class="text-secondary mb-3" style="font-size: 0.84rem; font-weight: 600;">ISBN: <span class="font-monospace text-dark">{{ $book->isbn }}</span></p>

                <!-- Prominent Large Scannable Barcode Box -->
                <div class="p-3 mb-3 rounded-3 shadow-sm text-center position-relative" style="background: #ffffff; border: 1.5px solid #e2e8f0;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <small class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem; letter-spacing: 0.5px;">
                            <i class="bi bi-upc-scan text-primary me-1"></i> Scannable Barcode
                        </small>
                        <button type="button" class="btn btn-sm btn-link text-primary p-0 text-decoration-none fw-bold" style="font-size: 0.72rem;" onclick="openBarcodeModal('{{ $book->isbn ?: $book->book_code }}', '{{ addslashes($book->title) }}', '{{ $book->book_code }}', '{{ $book->isbn }}', '{{ $book->location?->shelf ?? 'Main' }} - {{ $book->location?->rack ?? 'Rack 1' }}')">
                            <i class="bi bi-arrows-fullscreen me-1"></i>Enlarge
                        </button>
                    </div>
                    
                    <div class="d-flex justify-content-center align-items-center py-2" style="background: #ffffff; border-radius: 8px; overflow: hidden; min-height: 80px;">
                        <svg id="mainBookBarcodeSvg" style="width: 100%; max-width: 270px; height: 75px; shape-rendering: crispEdges;"></svg>
                    </div>
                    <div class="font-monospace text-dark fw-bold mt-1" style="font-size: 0.85rem; letter-spacing: 2px;">
                        {{ $book->isbn ?: $book->book_code }}
                    </div>
                    <small class="text-muted d-block mt-1" style="font-size: 0.7rem;">Compatible with 1D/2D Hardware & Camera Scanners</small>
                </div>

                <!-- Tags -->
                <div class="d-flex flex-wrap gap-2 justify-content-center mb-3">
                    <span class="badge" style="background: rgba(99, 102, 241, 0.12); color: var(--primary-light); font-size: 0.72rem; padding: 6px 12px;">{{ $book->subject?->name ?? 'General' }}</span>
                    <span class="badge" style="background: rgba(6, 214, 160, 0.12); color: var(--accent); font-size: 0.72rem; padding: 6px 12px;">{{ $book->category?->name ?? 'Book' }}</span>
                    @if($book->department)
                        <span class="badge" style="background: rgba(14, 165, 233, 0.12); color: #0369a1; font-size: 0.72rem; padding: 6px 12px;"><i class="bi bi-building me-1"></i>{{ $book->department->name }}</span>
                    @endif
                </div>

                <!-- Reserve Button & Lifecycle Status -->
                @if(Auth::user()->hasRole('student') || Auth::user()->hasRole('faculty'))
                    @php
                        $userReservation = \App\Models\Reservation::where('book_id', $book->id)
                            ->where('user_id', Auth::id())
                            ->whereIn('status', ['pending', 'reserved', 'hold'])
                            ->first();
                    @endphp

                    @if($userReservation)
                        @if($userReservation->status === 'pending')
                            <div class="p-3 text-center rounded-3 mb-2" style="background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.25);">
                                <span class="badge-status badge-pending d-inline-block mb-1">
                                    <i class="bi bi-hourglass-split me-1"></i> Pending Review
                                </span>
                                <div class="small text-secondary">Your reservation request is in queue for librarian check.</div>
                                <a href="{{ route('student.library.reserved') }}" class="btn btn-sm btn-outline-warning mt-2" style="font-size: 0.75rem;">
                                    Track Reservation
                                </a>
                            </div>
                        @else
                            <div class="p-3 text-center rounded-3 mb-2" style="background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.25);">
                                <span class="badge-status badge-reserved d-inline-block mb-1">
                                    <i class="bi bi-pin-map-fill me-1"></i> Ready for Pickup!
                                </span>
                                <div class="small fw-semibold text-primary">On hold at circulation desk until {{ \Carbon\Carbon::parse($userReservation->expiry_date)->format('M d, Y') }}.</div>
                                <a href="{{ route('student.library.reserved') }}" class="btn btn-sm btn-primary-glow text-white mt-2" style="font-size: 0.75rem;">
                                    View Pickup Details
                                </a>
                            </div>
                        @endif
                    @else
                        <form method="POST" action="{{ route('circulation.reserve') }}">
                            @csrf
                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                            <button type="submit" class="btn-primary-glow w-100 d-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-bookmark-plus"></i> Place Reservation
                            </button>
                        </form>
                        @if($book->available_copies == 0)
                            <small class="text-muted mt-2 d-block text-center">Currently all copies checked out. Reservation queues you for the next return.</small>
                        @endif
                    @endif
                @endif
            </div>
        </div>

        <!-- Location Metadata -->
        <div class="glass-card">
            <div class="card-body p-4">
                <h6 style="font-weight: 800; margin-bottom: 16px; color: var(--text-primary);"><i class="bi bi-geo-alt-fill" style="color: var(--accent);"></i> Physical Location</h6>
                <div class="d-flex flex-column gap-2">
                    <div class="d-flex justify-content-between">
                        <span class="text-secondary" style="font-size: 0.85rem;">Shelf:</span>
                        <span style="font-weight:600; font-size:0.85rem;">{{ $book->location->shelf }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-secondary" style="font-size: 0.85rem;">Rack:</span>
                        <span style="font-weight:600; font-size:0.85rem;">{{ $book->location->rack }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-secondary" style="font-size: 0.85rem;">Section:</span>
                        <span style="font-weight:600; font-size:0.85rem;">{{ $book->location->section ?: 'General' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Details & Copies -->
    <div class="col-lg-8 col-md-7">
        <div class="glass-card mb-4">
            <div class="card-body p-4">
                <h3 style="font-weight: 850; margin-bottom: 4px; color: var(--text-primary);">{{ $book->title }}</h3>
                @if($book->subtitle)
                    <h5 class="text-secondary mb-3" style="font-weight: 500; font-size: 1.05rem;">{{ $book->subtitle }}</h5>
                @endif

                <div class="row g-3 my-3 py-2 border-top border-bottom" style="border-color: var(--border-subtle) !important;">
                    <div class="col-sm-6">
                        <small class="text-muted d-block" style="font-size: 0.72rem; text-transform: uppercase;">Author</small>
                        <span style="font-size: 0.92rem; font-weight: 600; color: var(--primary-light);">{{ $book->author->name }}</span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block" style="font-size: 0.72rem; text-transform: uppercase;">Publisher</small>
                        <span style="font-size: 0.92rem; font-weight: 600; color: var(--text-primary);">{{ $book->publisher->name }}</span>
                    </div>
                    <div class="col-sm-4">
                        <small class="text-muted d-block" style="font-size: 0.72rem; text-transform: uppercase;">Edition</small>
                        <span style="font-size: 0.9rem; font-weight: 600; color: var(--text-secondary);">{{ $book->edition ?: 'Standard' }}</span>
                    </div>
                    <div class="col-sm-4">
                        <small class="text-muted d-block" style="font-size: 0.72rem; text-transform: uppercase;">Publication Year</small>
                        <span style="font-size: 0.9rem; font-weight: 600; color: var(--text-secondary);">{{ $book->publication_year ?: 'N/A' }}</span>
                    </div>
                    <div class="col-sm-4">
                        <small class="text-muted d-block" style="font-size: 0.72rem; text-transform: uppercase;">Language</small>
                        <span style="font-size: 0.9rem; font-weight: 600; color: var(--text-secondary);">{{ $book->language }}</span>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 style="font-weight: 800; margin-bottom: 8px; color: var(--text-primary);">Description</h6>
                    <p class="text-secondary" style="font-size: 0.88rem; line-height: 1.6;">{{ $book->description ?: 'No detailed description exists for this book.' }}</p>
                </div>

                @if($book->keywords)
                    <div>
                        <h6 style="font-weight: 800; margin-bottom: 8px; color: var(--text-primary);">Keywords</h6>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach(explode(',', $book->keywords) as $keyword)
                                <span class="badge" style="background: rgba(255,255,255,0.04); color: var(--text-secondary); border: 1px solid var(--border-subtle); font-size: 0.72rem; font-weight: 500;">
                                    {{ trim($keyword) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Book Copies Management / Status with Prominent Barcodes -->
        <div class="glass-card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                    <h5 style="font-weight: 800; margin-bottom: 0; color: var(--text-primary);"><i class="bi bi-upc-scan me-2 text-primary"></i> Book Copies & Barcodes</h5>
                    <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-2 rounded-pill" style="font-size: 0.78rem;">
                        {{ $book->copies->count() }} Total {{ Str::plural('Copy', $book->copies->count()) }}
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table-modern w-100 align-middle">
                        <thead>
                            <tr>
                                <th style="min-width: 220px;">Copy Barcode Sticker</th>
                                <th>Status</th>
                                <th>Date Tracked</th>
                                @if(Auth::user()->hasRole(['admin', 'librarian']))
                                    <th>Actions</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($book->copies as $copy)
                                <tr>
                                    <td>
                                        <!-- Large Scannable Barcode Badge for Copy -->
                                        <div class="p-2 rounded-3 bg-white border shadow-sm d-inline-block text-center cursor-pointer" 
                                             style="min-width: 200px; max-width: 220px; transition: transform 0.2s;"
                                             onclick="openBarcodeModal('{{ $copy->copy_code }}', '{{ addslashes($book->title) }}', '{{ $book->book_code }}', '{{ $copy->copy_code }}', '{{ $book->location?->shelf ?? 'Main' }} - {{ $book->location?->rack ?? 'Rack 1' }}')"
                                             title="Click to Enlarge & Print Barcode">
                                            <div class="d-flex justify-content-center py-1">
                                                <svg class="copy-barcode-svg" data-code="{{ $copy->copy_code }}" style="width: 100%; height: 50px; shape-rendering: crispEdges;"></svg>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between px-1 mt-1">
                                                <span class="font-monospace fw-bold text-dark" style="font-size: 0.8rem; letter-spacing: 1px;">{{ $copy->copy_code }}</span>
                                                <span class="text-primary small" style="font-size: 0.7rem;"><i class="bi bi-printer"></i> Print</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge-status badge-{{ $copy->status }}">{{ ucfirst($copy->status) }}</span>
                                    </td>
                                    <td style="font-size: 0.83rem; color: var(--text-muted);">{{ $copy->updated_at->toDateString() }}</td>
                                    @if(Auth::user()->hasRole(['admin', 'librarian']))
                                        <td>
                                            <form method="POST" action="{{ route('books.copies.status', $copy->id) }}" class="d-inline-flex align-items-center gap-2">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" class="form-select form-select-sm" style="width: 120px; font-size: 0.8rem; background-color: var(--surface); border-color: var(--border-subtle); color: var(--text-primary);">
                                                    <option value="available" {{ $copy->status == 'available' ? 'selected' : '' }}>Available</option>
                                                    <option value="lost" {{ $copy->status == 'lost' ? 'selected' : '' }}>Lost</option>
                                                    <option value="damaged" {{ $copy->status == 'damaged' ? 'selected' : '' }}>Damaged</option>
                                                    <option value="maintenance" {{ $copy->status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                                </select>
                                                <button type="submit" class="btn btn-sm btn-primary" style="font-size: 0.8rem; padding: 4px 8px;">Update</button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">No individual copies registered.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Large High-Resolution Barcode Label & Print Sticker -->
<div class="modal fade" id="largeBarcodeModal" tabindex="-1" aria-labelledby="largeBarcodeModalLabel" aria-hidden="true" style="backdrop-filter: blur(8px);">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden; background: #ffffff;">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2" id="largeBarcodeModalLabel">
                    <i class="bi bi-upc-scan text-primary"></i> High-Resolution Barcode
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <!-- Printable Sticker Preview Container -->
                <div id="printableBarcodeLabel" class="p-4 rounded-3 border mx-auto shadow-sm" style="background: #ffffff; max-width: 380px;">
                    <div class="text-uppercase fw-bold text-muted small mb-1" style="font-size: 0.7rem; letter-spacing: 1px;">KNOWLEDGE LIBRARY CATALOG</div>
                    <h6 class="fw-bold text-dark mb-1 text-truncate" id="modalBookTitle">{{ $book->title }}</h6>
                    <div class="text-secondary small mb-3" style="font-size: 0.75rem;" id="modalLocationText">Location: {{ $book->location?->shelf ?? 'Main' }} ({{ $book->location?->rack ?? 'Rack 1' }})</div>
                    
                    <!-- Extra-Large Crisp Vector Barcode SVG -->
                    <div class="d-flex justify-content-center align-items-center py-2 px-1" style="background: #ffffff;">
                        <svg id="modalLargeBarcodeSvg" style="width: 100%; max-width: 340px; height: 95px; shape-rendering: crispEdges;"></svg>
                    </div>
                    
                    <div class="font-monospace fw-bold text-dark fs-5 mt-1" id="modalBarcodeCode" style="letter-spacing: 3px;"></div>
                </div>

                <p class="text-muted small mt-3 mb-0">
                    <i class="bi bi-check2-circle text-success me-1"></i>Ready for physical barcode label printing & optical scanner reading.
                </p>
            </div>
            <div class="modal-footer border-0 pt-0 px-4 pb-4 d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary fw-bold rounded-pill px-4 d-flex align-items-center gap-2" onclick="printBarcodeLabel()">
                    <i class="bi bi-printer"></i> Print Barcode Sticker
                </button>
            </div>
        </div>
    </div>
</div>

@if(Auth::user()->hasRole(['admin', 'librarian']))
<!-- Delete Book Confirmation Modal -->
<div class="modal fade" id="deleteBookModal" tabindex="-1" aria-labelledby="deleteBookModalLabel" aria-hidden="true" style="backdrop-filter: blur(8px);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="background: #ffffff; border-radius: 18px; box-shadow: 0 20px 40px rgba(0,0,0,0.15);">
            <div class="modal-header border-bottom p-4" style="border-color: #f1f5f9 !important;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(239, 68, 68, 0.12); color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
                        <i class="bi bi-trash3-fill"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="deleteBookModalLabel">Delete Book</h5>
                        <p class="text-secondary small mb-0">Permanently remove book from library catalog</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="deleteBookForm" method="POST" action="{{ route('books.destroy', $book->id) }}">
                @csrf
                @method('DELETE')
                <div class="modal-body p-4">
                    <p class="text-dark mb-2">Are you sure you want to remove <strong>"{{ $book->title }}"</strong> from the catalog?</p>
                    
                    <div class="mb-3 p-2 px-3 rounded-2 d-flex align-items-center justify-content-between" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <span class="small text-muted font-monospace"><i class="bi bi-tag me-1"></i>Book Code: <strong class="text-dark">{{ $book->book_code ?? 'N/A' }}</strong></span>
                        <span class="badge bg-secondary-subtle text-secondary font-monospace">{{ $book->copies?->count() ?? $book->total_copies ?? 1 }} {{ ($book->copies?->count() ?? $book->total_copies ?? 1) == 1 ? 'Copy' : 'Copies' }}</span>
                    </div>

                    <div class="p-3 mb-2 rounded-3" style="background: #fef2f2; border: 1px solid #fee2e2;">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-exclamation-triangle-fill text-danger mt-1"></i>
                            <div class="small text-danger">
                                <strong>Warning:</strong> This action will delete the book catalog record and all associated copy barcode records. Any past completed borrow records will be purged. This action cannot be undone.
                            </div>
                        </div>
                    </div>
                    <div class="small text-muted mt-2" style="font-size: 0.76rem;">
                        <i class="bi bi-info-circle me-1 text-primary"></i> Books with copies currently checked out to patrons cannot be removed until returned.
                    </div>
                </div>
                <div class="modal-footer border-top p-3" style="border-color: #f1f5f9 !important;">
                    <button type="button" class="btn btn-sm btn-light fw-bold px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-danger fw-bold px-4 d-inline-flex align-items-center gap-2">
                        <i class="bi bi-trash-fill"></i> Permanently Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- Print Styles for Crisp Thermal / Sticker Printing -->
<style>
@media print {
    body * {
        visibility: hidden !important;
    }
    #printableBarcodeLabel, #printableBarcodeLabel * {
        visibility: visible !important;
    }
    #printableBarcodeLabel {
        position: fixed !important;
        left: 50% !important;
        top: 50% !important;
        transform: translate(-50%, -50%) !important;
        width: 100% !important;
        max-width: 400px !important;
        border: 2px solid #000 !important;
        padding: 24px !important;
        box-shadow: none !important;
    }
}
</style>

<!-- JsBarcode CDN for vector barcode rendering -->
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script>
    let currentModalCode = "{{ $book->isbn ?: $book->book_code }}";

    function renderAllBarcodes() {
        if (typeof JsBarcode === 'undefined') return;

        // 1. Render Main Book Barcode (Large, Crisp)
        const mainSvg = document.getElementById('mainBookBarcodeSvg');
        if (mainSvg) {
            try {
                const bookCode = "{{ $book->isbn ?: $book->book_code }}";
                JsBarcode(mainSvg, bookCode, {
                    format: "CODE128",
                    lineColor: "#0f172a",
                    width: 2.2,
                    height: 68,
                    displayValue: false,
                    margin: 0
                });
            } catch (e) {
                console.warn('Main barcode render warning:', e);
            }
        }

        // 2. Render all individual copy barcodes
        document.querySelectorAll('.copy-barcode-svg').forEach(function(svgEl) {
            const code = svgEl.getAttribute('data-code');
            if (code) {
                try {
                    JsBarcode(svgEl, code, {
                        format: "CODE128",
                        lineColor: "#0f172a",
                        width: 1.8,
                        height: 44,
                        displayValue: false,
                        margin: 0
                    });
                } catch (e) {
                    console.warn('Copy barcode render warning for ' + code, e);
                }
            }
        });
    }

    function openBarcodeModal(code, title, bookCode, isbn, location) {
        currentModalCode = code;
        document.getElementById('modalBookTitle').innerText = title;
        document.getElementById('modalLocationText').innerText = 'Location: ' + location;
        document.getElementById('modalBarcodeCode').innerText = code;

        const modalSvg = document.getElementById('modalLargeBarcodeSvg');
        if (modalSvg && typeof JsBarcode !== 'undefined') {
            try {
                JsBarcode(modalSvg, code, {
                    format: "CODE128",
                    lineColor: "#000000",
                    width: 2.5,
                    height: 85,
                    displayValue: false,
                    margin: 0
                });
            } catch (e) {
                console.warn('Modal barcode render warning:', e);
            }
        }

        const modal = new bootstrap.Modal(document.getElementById('largeBarcodeModal'));
        modal.show();
    }

    function printBarcodeLabel() {
        window.print();
    }

    document.addEventListener('DOMContentLoaded', function() {
        renderAllBarcodes();
    });

    // Re-render in case JsBarcode script loads asynchronously
    window.addEventListener('load', function() {
        renderAllBarcodes();
    });
</script>
@endsection

