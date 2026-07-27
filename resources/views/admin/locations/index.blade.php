@extends('layouts.app')

@section('page-title', 'Manage Storage Locations')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 style="color: var(--primary); margin: 0;">All Storage Locations</h5>
        <a href="{{ route('admin.location.create') }}" class="btn-primary-glow" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
            <i class="bi bi-plus-circle"></i> Add Location
        </a>
    </div>

    @if ($locations->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-geo-alt-fill" style="font-size: 48px; opacity: 0.3;"></i>
            <p class="mt-3" style="color: var(--text-secondary);">No storage locations found</p>
        </div>
    @else
        <div class="datatable-wrapper">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Shelf</th>
                        <th>Rack</th>
                        <th>Section</th>
                        <th>Books Count</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($locations as $location)
                        <tr>
                            <td>
                                <strong>{{ $location->shelf }}</strong>
                            </td>
                            <td>{{ $location->rack }}</td>
                            <td>{{ $location->section ?: '—' }}</td>
                            <td>
                                <span class="badge badge-info">{{ $location->books_count }}</span>
                            </td>
                            <td>{{ $location->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.location.edit', $location) }}" class="btn btn-outline-primary" style="border-color: var(--border-subtle); color: var(--text-secondary); padding: 4px 8px;">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $location->id }}" style="border-color: var(--border-subtle); color: var(--danger); padding: 4px 8px;">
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
@foreach ($locations as $location)
    <div class="modal fade" id="deleteModal{{ $location->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="background: var(--bg-card); backdrop-filter: blur(16px); border: 1px solid var(--border-subtle); color: var(--text-primary);">
                <div class="modal-header" style="border-bottom: 1px solid var(--border-subtle);">
                    <h5 class="modal-title">Delete Storage Location</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete location <strong>Shelf: {{ $location->shelf }} / Rack: {{ $location->rack }}</strong>?</p>
                    <p style="color: var(--text-secondary); font-size: 0.9rem;">This storage location has <strong>{{ $location->books_count }}</strong> books in the library.</p>
                    @if ($location->books_count > 0)
                        <div class="form-group mb-3">
                            <label class="form-label">Reassign books to another location:</label>
                            <select name="reassign_to" id="reassign_select_{{ $location->id }}" class="form-select">
                                <option value="">Delete books too (Cascade)</option>
                                @foreach ($locations->where('id', '!=', $location->id) as $other)
                                    <option value="{{ $other->id }}">Shelf: {{ $other->shelf }} / Rack: {{ $other->rack }} {{ $other->section ? "({$other->section})" : "" }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </div>
                <div class="modal-footer" style="border-top: 1px solid var(--border-subtle);">
                    <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button>
                    <form action="{{ route('admin.location.destroy', $location) }}" method="POST" style="display: inline;" onsubmit="appendReassignValue(this, {{ $location->id }})">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="reassign_to" id="reassign_hidden_{{ $location->id }}" value="">
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

<script>
    function appendReassignValue(form, locationId) {
        const select = document.getElementById('reassign_select_' + locationId);
        if (select) {
            document.getElementById('reassign_hidden_' + locationId).value = select.value;
        }
    }
</script>
@endsection
