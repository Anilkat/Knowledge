@extends('layouts.admin')

@section('page-title', 'Manage Categories')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 style="color: var(--primary); margin: 0;">All Categories</h5>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Category
        </a>
    </div>

    @if ($categories->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-inbox" style="font-size: 48px; opacity: 0.3;"></i>
            <p class="mt-3" style="color: #7a7a7a;">No categories found</p>
        </div>
    @else
        <div class="datatable-wrapper">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Color</th>
                        <th>Name</th>
                        <th>Books</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>
                                <div style="width: 30px; height: 30px; background-color: {{ $category->color }}; border-radius: 4px; border: 1px solid rgba(255,255,255,0.1);"></div>
                            </td>
                            <td>
                                <strong>{{ $category->name }}</strong>
                                @if ($category->description)
                                    <div style="font-size: 0.85rem; color: #a0a0a0;">{{ $category->description }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $category->books_count }}</span>
                            </td>
                            <td>{{ $category->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $category->id }}">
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
                    <h5 class="modal-title">Delete Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong>{{ $category->name }}</strong>?</p>
                    <p style="color: #a0a0a0; font-size: 0.9rem;">This category has <strong>{{ $category->books_count }}</strong> books.</p>
                    <div class="form-group">
                        <label>Reassign books to:</label>
                        <select name="reassign_to" class="form-control">
                            <option value="">Delete books too</option>
                            @foreach ($categories->where('id', '!=', $category->id) as $other)
                                <option value="{{ $other->id }}">{{ $other->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

@endsection
