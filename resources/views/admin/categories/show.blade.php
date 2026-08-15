@extends('layouts.app')
@section('title', $category->name . ' - Category Details')

@section('content')
<style>
    .category-header-card {
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.06), rgba(16, 185, 129, 0.06));
        border-radius: 20px;
        padding: 28px;
        border: 1px solid rgba(79, 70, 229, 0.12);
        margin-bottom: 24px;
        position: relative;
    }
    .color-indicator-bar {
        width: 6px;
        border-radius: 4px;
        height: 100%;
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
    }
    .book-card-item {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
        padding: 20px;
        transition: all 0.25 ease;
        height: 100%;
        display: flex;
        flex-column;
        justify-content: space-between;
    }
    .book-card-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
        border-color: #e2e8f0;
    }
</style>

<!-- Category Header Banner -->
<div class="category-header-card d-flex justify-content-between align-items-center flex-wrap gap-4 overflow-hidden">
    <div class="color-indicator-bar" style="background-color: {{ $category->color ?? '#4f46e5' }};"></div>
    <div class="ps-3">
        <div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge rounded-pill px-3 py-1 fw-bold text-white shadow-sm" style="background-color: {{ $category->color ?? '#4f46e5' }}; font-size: 0.82rem;">
                <i class="bi {{ $category->icon ?? 'bi-tag-fill' }} me-1"></i> Category
            </span>
            <h3 class="fw-bold m-0" style="color: #1e293b;">{{ $category->name }}</h3>
        </div>
        <p class="text-secondary mb-0" style="font-size: 0.95rem; max-width: 650px;">
            {{ $category->description ?? 'Library book collection cataloged under ' . $category->name . '.' }}
        </p>
        <div class="d-flex align-items-center gap-3 mt-3">
            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill fw-semibold" style="font-size: 0.82rem;">
                <i class="bi bi-book-half me-1 text-primary"></i> <strong>{{ number_format($category->books_count) }}</strong> Total Books
            </span>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-semibold" style="font-size: 0.85rem;">
            <i class="bi bi-arrow-left me-1"></i> All Categories
        </a>
        @if(Auth::user() && Auth::user()->hasRole('admin'))
            <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-primary rounded-pill px-3 py-2 fw-bold" style="font-size: 0.85rem;">
                <i class="bi bi-pencil-square me-1"></i> Edit Category
            </a>
        @endif
    </div>
</div>

<!-- Books Grid Section -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-dark m-0">
        <i class="bi bi-journal-bookmark text-primary me-2"></i>Books in {{ $category->name }}
    </h5>
    <div class="text-secondary small">
        Showing {{ $books->firstItem() ?? 0 }} to {{ $books->lastItem() ?? 0 }} of {{ $books->total() }} titles
    </div>
</div>

@if($books->count() > 0)
    <div class="row g-4 mb-4">
        @foreach($books as $book)
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="book-card-item">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-light text-dark border font-monospace" style="font-size: 0.72rem;">
                                {{ $book->book_code ?? 'BK-' . $book->id }}
                            </span>
                            @if($book->available_copies > 0)
                                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1" style="font-size: 0.7rem;">
                                    {{ $book->available_copies }} Available
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1" style="font-size: 0.7rem;">
                                    All Borrowed
                                </span>
                            @endif
                        </div>

                        <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $book->title }}">
                            <a href="{{ route('books.show', $book->id) }}" class="text-dark text-decoration-none hover-primary">
                                {{ $book->title }}
                            </a>
                        </h6>
                        <div class="text-secondary small mb-3 text-truncate">
                            By {{ $book->author->name ?? 'Unknown Author' }}
                        </div>

                        <div class="p-2 rounded-3 bg-light border mb-3" style="font-size: 0.78rem;">
                            <div class="d-flex justify-content-between text-secondary mb-1">
                                <span>ISBN:</span>
                                <strong class="text-dark">{{ $book->isbn ?? 'N/A' }}</strong>
                            </div>
                            <div class="d-flex justify-content-between text-secondary">
                                <span>Location:</span>
                                <strong class="text-dark">{{ $book->location->shelf ?? 'Shelf Main' }} ({{ $book->location->rack ?? 'Rack 1' }})</strong>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 border-top d-flex justify-content-between align-items-center">
                        <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 w-100 fw-bold" style="font-size: 0.8rem;">
                            View Details <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $books->links() }}
    </div>
@else
    <!-- Empty State -->
    <div class="bg-white rounded-4 p-5 text-center border shadow-sm my-4">
        <div class="avatar-circle mx-auto mb-3" style="width: 64px; height: 64px; background: #e0e7ff; color: #4f46e5; font-size: 1.8rem; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
            <i class="bi bi-journal-x"></i>
        </div>
        <h5 class="fw-bold text-dark mb-1">No books in {{ $category->name }}</h5>
        <p class="text-secondary mb-3 small" style="max-width: 400px; margin: 0 auto;">There are currently no books assigned to this category in the library catalog.</p>
        <a href="{{ route('books.create') }}" class="btn btn-primary rounded-pill px-4 fw-bold">
            <i class="bi bi-plus-lg me-1"></i> Add New Book
        </a>
    </div>
@endif

@endsection
