@extends('layouts.app')

@section('page-title', 'Manage Storage Locations')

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
            <i class="bi bi-geo-alt-fill"></i>
        </div>
        <div>
            <h2 class="mb-1" style="font-size: 1.35rem; font-weight: 800; color: #0f172a;">Manage Storage Locations</h2>
            <p class="mb-0" style="font-size: 0.86rem; color: #64748b;">Physical shelves, racks, and library branch floor organization.</p>
        </div>
    </div>
    <div>
        <a href="{{ route('admin.location.create') }}" class="btn btn-primary fw-semibold d-inline-flex align-items-center gap-2" style="border-radius: 12px; padding: 10px 20px;">
            <i class="bi bi-plus-circle-fill"></i> Add Location
        </a>
    </div>
</div>

<div class="card p-0 overflow-hidden mb-4">
    @if ($locations->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-geo-alt text-muted" style="font-size: 48px; opacity: 0.4;"></i>
            <p class="mt-3 text-secondary">No storage locations found in the system.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Shelf</th>
                        <th>Rack</th>
                        <th>Section</th>
                        <th>Books Count</th>
                        <th>Created</th>
                        <th style="width: 110px;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($locations as $location)
                        <tr>
                            <td>
                                <span class="badge bg-light text-dark border px-3 py-2 fw-bold font-monospace" style="font-size: 0.85rem;">
                                    <i class="bi bi-bookshelf me-1 text-primary"></i>{{ $location->shelf }}
                                </span>
                            </td>
                            <td>
                                <strong style="color: #0f172a;">{{ $location->rack }}</strong>
                            </td>
                            <td style="color: #64748b; font-size: 0.88rem;">{{ $location->section ?: '—' }}</td>
                            <td>
                                <span class="badge badge-info">{{ $location->books_count }} books</span>
                            </td>
                            <td style="color: #64748b; font-size: 0.85rem;">{{ $location->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.location.edit', $location) }}" class="btn btn-outline-primary" title="Edit" style="border-radius: 8px 0 0 8px;">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $location->id }}" title="Delete" style="border-radius: 0 8px 8px 0;">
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
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" style="color: #0f172a;">Delete Storage Location</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete location <strong>Shelf: {{ $location->shelf }} / Rack: {{ $location->rack }}</strong>?</p>
                    <p class="text-secondary small">This storage location has <strong>{{ $location->books_count }}</strong> books stored.</p>
                    @if ($location->books_count > 0)
                        <div class="form-group mb-2">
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
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <form action="{{ route('admin.location.destroy', $location) }}" method="POST" style="display: inline;" onsubmit="appendReassignValue(this, {{ $location->id }})">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="reassign_to" id="reassign_hidden_{{ $location->id }}" value="">
                        <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">Delete</button>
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
