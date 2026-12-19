@extends('layouts.app')

@section('page-title', 'Inventory Report')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Section -->
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <div>
            <h2 class="h4 mb-1" style="font-weight: 800; color: #0f172a;">
                <i class="bi bi-box-seam text-primary me-2"></i>Library Inventory Report
            </h2>
            <!-- <p class="text-secondary mb-0 small">Comprehensive overview of catalog titles, available physical copies, category distribution, and stock availability.</p> -->
        </div>
    </div>

    <!-- Inventory Stat Cards Row -->
    <div class="row g-3 mb-4 align-items-stretch">
        <!-- Total Titles -->
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card h-100 p-3 d-flex align-items-center justify-content-between" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 4px 14px rgba(0,0,0,0.03);">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(37, 99, 235, 0.1); color: #2563eb; font-size: 22px; flex-shrink: 0;">
                        <i class="bi bi-book-half"></i>
                    </div>
                    <div>
                        <div class="text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.05em; color: #64748b;">Total Titles</div>
                        <div class="fw-extrabold" style="font-size: 1.5rem; color: #0f172a; line-height: 1.2;">{{ $stats['total_titles'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Copies -->
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card h-100 p-3 d-flex align-items-center justify-content-between" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 4px 14px rgba(0,0,0,0.03);">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(147, 51, 234, 0.1); color: #9333ea; font-size: 22px; flex-shrink: 0;">
                        <i class="bi bi-layers-fill"></i>
                    </div>
                    <div>
                        <div class="text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.05em; color: #64748b;">Total Copies</div>
                        <div class="fw-extrabold" style="font-size: 1.5rem; color: #0f172a; line-height: 1.2;">{{ $stats['total_copies'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Available Copies -->
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card h-100 p-3 d-flex align-items-center justify-content-between" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 4px 14px rgba(0,0,0,0.03);">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(34, 197, 94, 0.1); color: #16a34a; font-size: 22px; flex-shrink: 0;">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <div>
                        <div class="text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.05em; color: #64748b;">Available Copies</div>
                        <div class="fw-extrabold" style="font-size: 1.5rem; color: #0f172a; line-height: 1.2;">{{ $stats['available_copies'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Currently Issued -->
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card h-100 p-3 d-flex align-items-center justify-content-between" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 4px 14px rgba(0,0,0,0.03);">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(234, 179, 8, 0.12); color: #d97706; font-size: 22px; flex-shrink: 0;">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                    <div>
                        <div class="text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.05em; color: #64748b;">Currently Issued</div>
                        <div class="fw-extrabold" style="font-size: 1.5rem; color: #0f172a; line-height: 1.2;">{{ $stats['borrowed_copies'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Action Card -->
    <div class="card border-0 p-3 mb-4" style="background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 4px 14px rgba(0,0,0,0.03);">
        <form method="GET" action="{{ route('admin.reports.inventory') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-dark mb-1">Category</label>
                <select name="category" class="form-select form-select-sm" style="background: #f8fafc; border: 1px solid #cbd5e1; color: #0f172a; font-weight: 500;">
                    <option value="">All Categories</option>
                    @foreach (\App\Models\Category::all() as $cat)
                        <option value="{{ $cat->id }}" {{ (request('category') == $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-dark mb-1">Availability Status</label>
                <select name="status" class="form-select form-select-sm" style="background: #f8fafc; border: 1px solid #cbd5e1; color: #0f172a; font-weight: 500;">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Statuses</option>
                    <option value="available" {{ $status === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="out_of_stock" {{ $status === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-primary w-100 fw-semibold" style="padding: 7px 16px;">
                    <i class="bi bi-filter"></i> Filter
                </button>
            </div>
            <div class="col-md-3">
                <a href="{{ route('admin.reports.export', ['type' => 'inventory', 'format' => 'csv']) }}" class="btn btn-sm w-100 fw-bold d-flex align-items-center justify-content-center gap-2" style="background: #0f172a; color: #ffffff; border-radius: 8px; padding: 7px 16px; transition: all 0.2s ease;">
                    <i class="bi bi-download"></i> Export CSV
                </a>
            </div>
        </form>
    </div>

    <!-- Inventory Table Card -->
    <div class="card border-0 p-4" style="background: #ffffff; border-radius: 18px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid #e2e8f0;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="border-color: #f1f5f9;">
                <thead>
                    <tr style="border-bottom: 2px solid #e2e8f0;">
                        <th style="color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700; padding-bottom: 12px;">Book Code</th>
                        <th style="color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700; padding-bottom: 12px;">Title</th>
                        <th style="color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700; padding-bottom: 12px;">Category</th>
                        <th style="color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700; padding-bottom: 12px;" class="text-center">Total Copies</th>
                        <th style="color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700; padding-bottom: 12px;" class="text-center">Available</th>
                        <th style="color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700; padding-bottom: 12px;" class="text-end">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $book)
                    <tr>
                        <td class="py-3">
                            <span class="badge font-monospace" style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; font-size: 0.8rem; padding: 6px 10px; border-radius: 6px;">
                                {{ $book->book_code }}
                            </span>
                        </td>
                        <td class="py-3">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-journal-bookmark text-primary" style="font-size: 1.1rem;"></i>
                                <span class="fw-bold" style="color: #0f172a; font-size: 0.9rem;">{{ $book->title }}</span>
                            </div>
                        </td>
                        <td class="py-3">
                            <span class="badge" style="background: rgba(37, 99, 235, 0.08); color: #2563eb; font-weight: 600; padding: 6px 12px; border-radius: 8px; font-size: 0.8rem;">
                                {{ $book->category?->name ?? 'Unassigned' }}
                            </span>
                        </td>
                        <td class="py-3 text-center">
                            <span class="fw-bold" style="color: #334155; font-size: 0.9rem;">{{ $book->total_copies }}</span>
                        </td>
                        <td class="py-3 text-center">
                            @if (($book->available_copies ?? 0) > 0)
                                <span class="badge" style="background: rgba(34, 197, 94, 0.12); color: #16a34a; font-weight: 700; padding: 6px 12px; border-radius: 20px; font-size: 0.82rem;">
                                    {{ $book->available_copies }} available
                                </span>
                            @else
                                <span class="badge" style="background: rgba(239, 68, 68, 0.12); color: #dc2626; font-weight: 700; padding: 6px 12px; border-radius: 20px; font-size: 0.82rem;">
                                    0 available
                                </span>
                            @endif
                        </td>
                        <td class="py-3 text-end">
                            @if (($book->available_copies ?? 0) > 0)
                                <span class="badge" style="background: rgba(34, 197, 94, 0.15); color: #15803d; font-weight: 700; border: 1px solid rgba(34, 197, 94, 0.3); border-radius: 20px; padding: 6px 14px; font-size: 0.8rem;">
                                    <i class="bi bi-check-circle-fill me-1"></i>Available
                                </span>
                            @else
                                <span class="badge" style="background: rgba(239, 68, 68, 0.15); color: #b91c1c; font-weight: 700; border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 20px; padding: 6px 14px; font-size: 0.8rem;">
                                    <i class="bi bi-x-circle-fill me-1"></i>Out of Stock
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center justify-content-center">
                                <i class="bi bi-search text-secondary mb-2" style="font-size: 2.5rem;"></i>
                                <h6 class="fw-bold text-dark mb-1">No Inventory Records Found</h6>
                                <p class="text-secondary small mb-0">No books match your selected category or availability status filter.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="py-3 px-3" style="border-top: 1px solid #e2e8f0; background: #f8fafc;">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                <div class="text-secondary small font-monospace">
                                    Showing <span class="fw-bold text-dark">{{ $books->firstItem() ?? 0 }}</span> to <span class="fw-bold text-dark">{{ $books->lastItem() ?? 0 }}</span> of <span class="fw-bold text-dark">{{ $books->total() }}</span> catalog items
                                </div>
                                <div>
                                    {{ $books->appends(request()->query())->links('pagination::bootstrap-5') }}
                                </div>
                            </div>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
