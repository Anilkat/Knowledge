@extends('layouts.app')

@section('page-title', 'Manage Authors')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 style="color: var(--primary); margin: 0;">All Authors</h5>
        <a href="{{ route('admin.author.create') }}" class="btn-primary-glow" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
            <i class="bi bi-plus-circle"></i> Add Author
        </a>
    </div>

    @if ($authors->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-person-slash" style="font-size: 48px; opacity: 0.3;"></i>
            <p class="mt-3" style="color: var(--text-secondary);">No authors found</p>
        </div>
    @else
        <div class="datatable-wrapper">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Biography</th>
                        <th>Books Count</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($authors as $author)
                        <tr>
                            <td>
                                <strong>{{ $author->name }}</strong>
                            </td>
                            <td>
                                <div style="font-size: 0.85rem; color: var(--text-secondary); max-width: 400px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $author->biography }}">
                                    {{ $author->biography ?: '—' }}
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $author->books_count }}</span>
                            </td>
                            <td>{{ $author->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.author.edit', $author) }}" class="btn btn-outline-primary" style="border-color: var(--border-subtle); color: var(--text-secondary); padding: 4px 8px;">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $author->id }}" style="border-color: var(--border-subtle); color: var(--danger); padding: 4px 8px;">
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
@foreach ($authors as $author)
    <div class="modal fade" id="deleteModal{{ $author->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="background: var(--bg-card); backdrop-filter: blur(16px); border: 1px solid var(--border-subtle); color: var(--text-primary);">
                <div class="modal-header" style="border-bottom: 1px solid var(--border-subtle);">
                    <h5 class="modal-title">Delete Author</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong>{{ $author->name }}</strong>?</p>
                    <p style="color: var(--text-secondary); font-size: 0.9rem;">This author has <strong>{{ $author->books_count }}</strong> books in the library.</p>
                    @if ($author->books_count > 0)
                        <div class="form-group mb-3">
                            <label class="form-label">Reassign books to another author:</label>
                            <select name="reassign_to" id="reassign_select_{{ $author->id }}" class="form-select">
                                <option value="">Delete books too (Cascade)</option>
                                @foreach ($authors->where('id', '!=', $author->id) as $other)
                                    <option value="{{ $other->id }}">{{ $other->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </div>
                <div class="modal-footer" style="border-top: 1px solid var(--border-subtle);">
                    <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button>
                    <form action="{{ route('admin.author.destroy', $author) }}" method="POST" style="display: inline;" onsubmit="appendReassignValue(this, {{ $author->id }})">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="reassign_to" id="reassign_hidden_{{ $author->id }}" value="">
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

<script>
    function appendReassignValue(form, authorId) {
        const select = document.getElementById('reassign_select_' + authorId);
        if (select) {
            document.getElementById('reassign_hidden_' + authorId).value = select.value;
        }
    }
</script>
@endsection
