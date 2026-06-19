@extends('layouts.app')
@section('title', $book->title)

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12">
        <a href="{{ route('books.index') }}" class="btn-ghost text-decoration-none" style="display:inline-flex; align-items:center; gap:8px;">
            <i class="bi bi-arrow-left"></i> Back to Catalog
        </a>
    </div>
</div>

<div class="row g-4 animate-in">
    <!-- Left Column: Cover & Key Info -->
    <div class="col-lg-4 col-md-5">
        <div class="glass-card mb-4">
            <div class="card-body p-4 text-center">
                <!-- Book Cover -->
                <div class="mx-auto mb-4 d-flex align-items-center justify-content-center" style="width: 160px; height: 220px; background: linear-gradient(135deg, var(--bg-sidebar), rgba(99, 102, 241, 0.15)); border: 1px solid var(--border-subtle); border-radius: var(--radius); overflow: hidden; position: relative;">
                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" style="width: 100%; height: 100%; object-fit: cover;" alt="Cover">
                    @else
                        <i class="bi bi-book text-muted" style="font-size: 3.5rem;"></i>
                    @endif
                </div>

                <h5 style="font-weight: 800; margin-bottom: 2px;">{{ $book->book_code }}</h5>
                <p class="text-secondary mb-3" style="font-size: 0.82rem; font-weight: 500;">ISBN: {{ $book->isbn }}</p>

                <!-- Tags -->
                <div class="d-flex flex-wrap gap-2 justify-content-center mb-3">
                    <span class="badge" style="background: rgba(99, 102, 241, 0.12); color: var(--primary-light); font-size: 0.72rem; padding: 6px 12px;">{{ $book->subject->name }}</span>
                    <span class="badge" style="background: rgba(6, 214, 160, 0.12); color: var(--accent); font-size: 0.72rem; padding: 6px 12px;">{{ $book->category->name }}</span>
                </div>

                <!-- Reserve Button -->
                @if(Auth::user()->hasRole('student') || Auth::user()->hasRole('faculty'))
                    <form method="POST" action="{{ route('circulation.reserve') }}">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                        <button type="submit" class="btn-primary-glow w-100 d-flex align-items-center justify-content-center gap-2" {{ $book->available_copies == 0 ? 'disabled' : '' }}>
                            <i class="bi bi-bookmark-plus"></i> Place Reservation
                        </button>
                    </form>
                    @if($book->available_copies == 0)
                        <small class="text-muted mt-2 d-block">This book is currently out of stock.</small>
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

        <!-- Book Copies Management / Status -->
        <div class="glass-card">
            <div class="card-body p-4">
                <h5 style="font-weight: 800; margin-bottom: 20px; color: var(--text-primary);"><i class="bi bi-qr-code-scan"></i> Book Copies & Status</h5>

                <div class="table-responsive">
                    <table class="table-modern w-100">
                        <thead>
                            <tr>
                                <th>Copy Barcode/QR</th>
                                <th>Status</th>
                                <th>Date Tracked</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($book->copies as $copy)
                                <tr>
                                    <td style="font-weight: 600; font-size: 0.88rem; color: var(--text-primary);">
                                        <i class="bi bi-upc-scan" style="color: var(--primary-light); margin-right: 6px;"></i> {{ $copy->copy_code }}
                                    </td>
                                    <td>
                                        <span class="badge-status badge-{{ $copy->status }}">{{ $copy->status }}</span>
                                    </td>
                                    <td style="font-size: 0.83rem; color: var(--text-muted);">{{ $copy->updated_at->toDateString() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted">No individual copies registered.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
