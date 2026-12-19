@extends('layouts.app')

@section('page-title', 'Manage Categories')

@section('extra-css')
<style>
    .page-header-banner {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 24px 28px;
        margin-bottom: 24px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        position: relative;
        overflow: hidden;
    }
    .page-header-banner::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, #4f46e5, #06d6a0, #6366f1);
    }
    .header-icon-box {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(6, 214, 160, 0.12));
        border: 1px solid rgba(99, 102, 241, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #4f46e5;
    }
</style>
@endsection

@section('content')
<div class="page-header-banner">
    <div class="d-flex align-items-center gap-3">
        <div class="header-icon-box">
            <i class="bi bi-tags-fill"></i>
        </div>
        <div>
            <h2 class="mb-1" style="font-size: 1.35rem; font-weight: 800; color: #0f172a;">Manage Categories</h2>
            <!-- <p class="mb-0" style="font-size: 0.86rem; color: #64748b;">Organize library books and catalog resources into structured topics.</p> -->
        </div>
    </div>
    <div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary fw-semibold d-inline-flex align-items-center gap-2" style="border-radius: 12px; padding: 10px 20px;">
            <i class="bi bi-plus-circle-fill"></i> Add Category
        </a>
    </div>
</div>

<div class="card p-0 overflow-hidden mb-4">
    @if ($categories->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-inbox text-muted" style="font-size: 48px; opacity: 0.4;"></i>
            <p class="mt-3 text-secondary">No categories found. Start by creating a new category.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 70px;">Color</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Books Count</th>
                        <th>Created</th>
                        <th style="width: 110px;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>
                                <div style="width: 32px; height: 32px; background-color: {{ $category->color }}; border-radius: 8px; border: 1px solid rgba(0,0,0,0.1); box-shadow: 0 2px 6px rgba(0,0,0,0.06);"></div>
                            </td>
                            <td>
                                <strong style="color: #0f172a;">{{ $category->name }}</strong>
                            </td>
                            <td>
                                <div style="font-size: 0.85rem; color: #64748b; max-width: 380px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $category->description ?: '—' }}
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $category->books_count }} books</span>
                            </td>
                            <td style="color: #64748b; font-size: 0.85rem;">{{ $category->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-outline-primary" title="Edit" style="border-radius: 8px 0 0 8px;">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $category->id }}" title="Delete" style="border-radius: 0 8px 8px 0;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- Delete Modals -->
@foreach ($categories as $category)
    <div class="modal fade" id="deleteModal{{ $category->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" style="color: #0f172a;">Delete Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong>{{ $category->name }}</strong>?</p>
                    <p class="text-secondary small">This category currently has <strong>{{ $category->books_count }}</strong> assigned books.</p>
                    <div class="form-group mb-0">
                        <label class="form-label">Reassign books to:</label>
                        <select name="reassign_to" class="form-select">
                            <option value="">Delete books too</option>
                            @foreach ($categories->where('id', '!=', $category->id) as $other)
                                <option value="{{ $other->id }}">{{ $other->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

@endsection
