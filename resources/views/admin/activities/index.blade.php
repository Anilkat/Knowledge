@extends('layouts.app')
@section('title', 'System Activity Logs')

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h4 class="mb-0" style="font-weight: 800; color: var(--text-primary);">System Activity Logs</h4>
        <form method="GET" action="{{ route('admin.activities.index') }}" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search activities..." value="{{ request('search') }}" style="border-radius: 8px;">
            <button type="submit" class="btn btn-sm btn-primary" style="border-radius: 8px;">Search</button>
        </form>
    </div>
</div>

<div class="glass-card animate-in">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table-modern w-100">
                <thead>
                    <tr>
                        <th style="padding: 16px 24px;">Date / Time</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Details</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $activity)
                        <tr>
                            <td style="padding: 16px 24px; font-weight: 500; font-size: 0.85rem; color: var(--text-secondary);">
                                {{ $activity->created_at->format('M d, Y h:i A') }}
                                <br>
                                <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                            </td>
                            <td style="font-size: 0.9rem; font-weight: 600; color: var(--text-primary);">
                                {{ $activity->user ? $activity->user->name : 'System' }}
                            </td>
                            <td>
                                @php
                                    $type = 'secondary';
                                    if (str_contains($activity->action, 'create') || str_contains($activity->action, 'approve')) {
                                        $type = 'success';
                                    } elseif (str_contains($activity->action, 'update') || str_contains($activity->action, 'edit')) {
                                        $type = 'warning';
                                    } elseif (str_contains($activity->action, 'delete') || str_contains($activity->action, 'reject') || str_contains($activity->action, 'damage')) {
                                        $type = 'danger';
                                    }
                                @endphp
                                <span class="badge" style="background: var(--{{ $type }}-bg, rgba(100,116,139,0.1)); color: var(--{{ $type }}, #64748b); font-size: 0.75rem; padding: 6px 12px; border-radius: 20px;">
                                    {{ ucwords(str_replace('_', ' ', $activity->action)) }}
                                </span>
                            </td>
                            <td style="font-size: 0.85rem; color: var(--text-secondary);">
                                {{ $activity->details }}
                            </td>
                            <td style="font-size: 0.8rem; font-family: monospace; color: var(--text-muted);">
                                {{ $activity->ip_address }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 mb-2 d-block"></i>
                                No system activities found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4">
    {{ $activities->links('pagination.custom') }}
</div>
@endsection
