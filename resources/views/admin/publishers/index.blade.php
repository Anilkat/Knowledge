@extends('layouts.app')

@section('page-title', 'Manage Publishers')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 style="color: var(--primary); margin: 0;">All Publishers</h5>
        <a href="{{ route('admin.publisher.create') }}" class="btn-primary-glow" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
            <i class="bi bi-plus-circle"></i> Add Publisher
        </a>
    </div>

    @if ($publishers->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-building-slash" style="font-size: 48px; opacity: 0.3;"></i>
            <p class="mt-3" style="color: var(--text-secondary);">No publishers found</p>
        </div>
    @else
        <div class="datatable-wrapper">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Contact Email</th>
                        <th>Books Count</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($publishers as $publisher)
                        <tr>
                            <td>
                                <strong>{{ $publisher->name }}</strong>
                            </td>
                            <td>{{ $publisher->address ?: '—' }}</td>
                            <td>
                                @if ($publisher->contact_email)
                                    <a href="mailto:{{ $publisher->contact_email }}" style="color: var(--primary-light); text-decoration: none;">
                                        {{ $publisher->contact_email }}
                                    </a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $publisher->books_count }}</span>
                            </td>
                            <td>{{ $publisher->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.publisher.edit', $publisher) }}" class="btn btn-outline-primary" style="border-color: var(--border-subtle); color: var(--text-secondary); padding: 4px 8px;">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $publisher->id }}" style="border-color: var(--border-subtle); color: var(--danger); padding: 4px 8px;">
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
@foreach ($publishers as $publisher)
    <div class="modal fade" id="deleteModal{{ $publisher->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="background: var(--bg-card); backdrop-filter: blur(16px); border: 1px solid var(--border-subtle); color: var(--text-primary);">
                <div class="modal-header" style="border-bottom: 1px solid var(--border-subtle);">
                    <h5 class="modal-title">Delete Publisher</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong>{{ $publisher->name }}</strong>?</p>
                    <p style="color: var(--text-secondary); font-size: 0.9rem;">This publisher has <strong>{{ $publisher->books_count }}</strong> books in the library.</p>
                    @if ($publisher->books_count > 0)
                        <div class="form-group mb-3">
                            <label class="form-label">Reassign books to another publisher:</label>
                            <select name="reassign_to" id="reassign_select_{{ $publisher->id }}" class="form-select">
                                <option value="">Delete books too (Cascade)</option>
                                @foreach ($publishers->where('id', '!=', $publisher->id) as $other)
                                    <option value="{{ $other->id }}">{{ $other->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </div>
                <div class="modal-footer" style="border-top: 1px solid var(--border-subtle);">
                    <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button>
                    <form action="{{ route('admin.publisher.destroy', $publisher) }}" method="POST" style="display: inline;" onsubmit="appendReassignValue(this, {{ $publisher->id }})">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="reassign_to" id="reassign_hidden_{{ $publisher->id }}" value="">
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

<script>
    function appendReassignValue(form, publisherId) {
        const select = document.getElementById('reassign_select_' + publisherId);
        if (select) {
            document.getElementById('reassign_hidden_' + publisherId).value = select.value;
        }
    }
</script>
@endsection
