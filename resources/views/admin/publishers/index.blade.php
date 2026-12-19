@extends('layouts.app')

@section('page-title', 'Manage Publishers')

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
            <i class="bi bi-building"></i>
        </div>
        <div>
            <h2 class="mb-1" style="font-size: 1.35rem; font-weight: 800; color: #0f172a;">Manage Publishers</h2>
            <p class="mb-0" style="font-size: 0.86rem; color: #64748b;">Publishing houses, release houses, and distribution entities.</p>
        </div>
    </div>
    <div>
        <a href="{{ route('admin.publisher.create') }}" class="btn btn-primary fw-semibold d-inline-flex align-items-center gap-2" style="border-radius: 12px; padding: 10px 20px;">
            <i class="bi bi-plus-circle-fill"></i> Add Publisher
        </a>
    </div>
</div>

<div class="card p-0 overflow-hidden mb-4">
    @if ($publishers->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-building-slash text-muted" style="font-size: 48px; opacity: 0.4;"></i>
            <p class="mt-3 text-secondary">No publishers found in the system.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Publisher Name</th>
                        <th>Address</th>
                        <th>Contact Email</th>
                        <th>Books Count</th>
                        <th>Created</th>
                        <th style="width: 110px;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($publishers as $publisher)
                        <tr>
                            <td>
                                <strong style="color: #0f172a;">{{ $publisher->name }}</strong>
                            </td>
                            <td style="color: #64748b; font-size: 0.88rem;">{{ $publisher->address ?: '—' }}</td>
                            <td>
                                @if ($publisher->contact_email)
                                    <a href="mailto:{{ $publisher->contact_email }}" class="text-primary fw-medium text-decoration-none">
                                        <i class="bi bi-envelope me-1"></i>{{ $publisher->contact_email }}
                                    </a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $publisher->books_count }} books</span>
                            </td>
                            <td style="color: #64748b; font-size: 0.85rem;">{{ $publisher->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.publisher.edit', $publisher) }}" class="btn btn-outline-primary" title="Edit" style="border-radius: 8px 0 0 8px;">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $publisher->id }}" title="Delete" style="border-radius: 0 8px 8px 0;">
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
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" style="color: #0f172a;">Delete Publisher</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong>{{ $publisher->name }}</strong>?</p>
                    <p class="text-secondary small">This publisher currently has <strong>{{ $publisher->books_count }}</strong> cataloged books.</p>
                    @if ($publisher->books_count > 0)
                        <div class="form-group mb-2">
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
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <form action="{{ route('admin.publisher.destroy', $publisher) }}" method="POST" style="display: inline;" onsubmit="appendReassignValue(this, {{ $publisher->id }})">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="reassign_to" id="reassign_hidden_{{ $publisher->id }}" value="">
                        <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">Delete</button>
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
