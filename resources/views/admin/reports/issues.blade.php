@extends('layouts.app')

@section('page-title', 'Issue Reports')

@section('content')
<div class="content-card">
    <!-- Date Range Filter -->
    <div style="background: var(--glass); padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid rgba(255, 255, 255, 0.1);">
        <form method="GET" action="{{ route('admin.reports.issues') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label" style="color: #a0a0a0;">Start Date</label>
                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate->format('Y-m-d') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label" style="color: #a0a0a0;">End Date</label>
                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate->format('Y-m-d') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-filter"></i> Filter
                </button>
            </div>
            <div class="col-md-3">
                <a href="{{ route('admin.reports.export', ['type' => 'issues', 'format' => 'csv']) }}" class="btn btn-secondary btn-sm w-100">
                    <i class="bi bi-download"></i> Export
                </a>
            </div>
        </form>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-book" style="font-size: 24px; color: var(--primary);"></i>
                <div class="stat-value">{{ $stats['total_issues'] }}</div>
                <div class="stat-label">Total Issues</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-hourglass" style="font-size: 24px; color: #eab308;"></i>
                <div class="stat-value">{{ $stats['active_issues'] }}</div>
                <div class="stat-label">Active Issues</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-check-circle" style="font-size: 24px; color: #22c55e;"></i>
                <div class="stat-value">{{ $stats['returned'] }}</div>
                <div class="stat-label">Returned</div>
            </div>
        </div>
    </div>

    <!-- Issues Table -->
    <div class="datatable-wrapper">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Member</th>
                    <th>Book</th>
                    <th>Librarian</th>
                    <th>Due Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($issues as $issue)
                <tr>
                    <td>{{ $issue->issue_date->format('M d, Y') }}</td>
                    <td>{{ $issue->user->name }}</td>
                    <td>{{ $issue->book?->title ?? '—' }}</td>
                    <td>{{ $issue->librarian?->name ?? 'System' }}</td>
                    <td>{{ $issue->due_date->format('M d, Y') }}</td>
                    <td>
                        @if ($issue->status === 'returned')
                            <span class="badge badge-success">Returned</span>
                        @elseif ($issue->due_date < now())
                            <span class="badge badge-danger">Overdue</span>
                        @else
                            <span class="badge badge-warning">Active</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4" style="color: #7a7a7a;">No issues found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $issues->links() }}
    </div>
</div>

@endsection
