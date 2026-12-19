@extends('layouts.app')

@section('page-title', 'System Activity Logs')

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
            <i class="bi bi-shield-check"></i>
        </div>
        <div>
            <h2 class="mb-1" style="font-size: 1.35rem; font-weight: 800; color: #0f172a;">System Activity Logs</h2>
            <p class="mb-0" style="font-size: 0.86rem; color: #64748b;">Real-time audit log of operations, authentication, issues, and system changes.</p>
        </div>
    </div>
    <div>
        <form method="GET" action="{{ route('admin.activities.index') }}" class="d-flex gap-2">
            <div class="position-relative">
                <i class="bi bi-search position-absolute text-muted" style="left: 14px; top: 50%; transform: translateY(-50%); font-size: 0.85rem;"></i>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search activities..." value="{{ request('search') }}" style="padding-left: 36px; border-radius: 10px; height: 40px; min-width: 220px;">
            </div>
            <button type="submit" class="btn btn-sm btn-primary fw-semibold px-3" style="border-radius: 10px; height: 40px;">Filter</button>
        </form>
    </div>
</div>

<div class="card p-0 overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="padding: 14px 20px;">Date &amp; Time</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Operation Details</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activities as $activity)
                    <tr>
                        <td style="padding: 14px 20px; font-weight: 500; font-size: 0.85rem; color: #475569;">
                            {{ $activity->created_at->format('M d, Y h:i A') }}
                            <br>
                            <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                        </td>
                        <td style="font-size: 0.9rem; font-weight: 700; color: #0f172a;">
                            {{ $activity->user ? $activity->user->name : 'System Core' }}
                        </td>
                        <td>
                            @php
                                $badgeClass = 'badge-info';
                                if (str_contains($activity->action, 'create') || str_contains($activity->action, 'approve')) {
                                    $badgeClass = 'badge-success';
                                } elseif (str_contains($activity->action, 'update') || str_contains($activity->action, 'edit')) {
                                    $badgeClass = 'badge-warning';
                                } elseif (str_contains($activity->action, 'delete') || str_contains($activity->action, 'reject') || str_contains($activity->action, 'damage')) {
                                    $badgeClass = 'badge-danger';
                                }
                            @endphp
                            <span class="badge {{ $badgeClass }}" style="font-size: 0.76rem; padding: 6px 12px; border-radius: 20px;">
                                {{ ucwords(str_replace('_', ' ', $activity->action)) }}
                            </span>
                        </td>
                        <td style="font-size: 0.86rem; color: #475569; max-width: 400px;">
                            {{ $activity->details }}
                        </td>
                        <td style="font-size: 0.8rem; font-family: monospace; color: #94a3b8;">
                            {{ $activity->ip_address }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 mb-2 d-block opacity-50"></i>
                            No activity records found matching query.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $activities->links('pagination.custom') }}
</div>
@endsection
