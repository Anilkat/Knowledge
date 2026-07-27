@extends('layouts.app')

@section('page-title', 'Inventory Report')

@section('content')
<div class="content-card">
    <!-- Filters -->
    <div style="background: var(--glass); padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid rgba(255, 255, 255, 0.1);">
        <form method="GET" action="{{ route('admin.reports.inventory') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label" style="color: #a0a0a0;">Category</label>
                <select name="category" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach (\App\Models\Category::all() as $cat)
                        <option value="{{ $cat->id }}" {{ (request('category') == $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" style="color: #a0a0a0;">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All</option>
                    <option value="available" {{ $status === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="out_of_stock" {{ $status === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-filter"></i> Filter
                </button>
            </div>
            <div class="col-md-3">
                <a href="{{ route('admin.reports.export', ['type' => 'inventory', 'format' => 'csv']) }}" class="btn btn-secondary btn-sm w-100">
                    <i class="bi bi-download"></i> Export CSV
                </a>
            </div>
        </form>
    </div>

    <!-- Books Table -->
    <div class="datatable-wrapper">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Book Code</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Total Copies</th>
                    <th>Available</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                <tr>
                    <td><code style="color: #a78bfa;">{{ $book->book_code }}</code></td>
                    <td>{{ $book->title }}</td>
                    <td style="color: #a0a0c0;">{{ $book->category?->name ?? '—' }}</td>
                    <td>{{ $book->total_copies }}</td>
                    <td>
                        @if ($book->available_copies > 0)
                            <span style="color: #22c55e;">{{ $book->available_copies }}</span>
                        @else
                            <span style="color: #ef4444;">0</span>
                        @endif
                    </td>
                    <td>
                        @if ($book->status === 'available')
                            <span class="badge badge-success">Available</span>
                        @else
                            <span class="badge badge-danger">Out of Stock</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4" style="color: #7a7a7a;">No books found matching your filters</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $books->links() }}
    </div>
</div>

@endsection
