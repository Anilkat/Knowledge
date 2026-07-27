@extends('layouts.app')

@section('page-title', 'Overdue Report')

@section('content')
<div class="content-card">
    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-exclamation-triangle" style="font-size: 24px; color: #ef4444;"></i>
                <div class="stat-value">{{ $stats['total_overdue'] }}</div>
                <div class="stat-label">Total Overdue</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-cash-coin" style="font-size: 24px; color: #eab308;"></i>
                <div class="stat-value">{{ number_format($stats['total_fine_amount'], 2) }}</div>
                <div class="stat-label">Unpaid Fines</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-people" style="font-size: 24px; color: var(--primary);"></i>
                <div class="stat-value">{{ $stats['members_with_overdue'] }}</div>
                <div class="stat-label">Members with Overdue</div>
            </div>
        </div>
    </div>

    <!-- Export -->
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.reports.export', ['type' => 'overdue', 'format' => 'csv']) }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-download"></i> Export CSV
        </a>
    </div>

    <!-- Overdue Table -->
    <div class="datatable-wrapper">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Book</th>
                    <th>Due Date</th>
                    <th>Days Overdue</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($overdueBooks as $ob)
                <tr>
                    <td>{{ $ob->user?->name ?? '—' }}</td>
                    <td>{{ $ob->book?->title ?? '—' }}</td>
                    <td>{{ $ob->due_date?->format('M d, Y') }}</td>
                    <td>
                        <span class="badge badge-danger">{{ $ob->due_date ? $ob->due_date->diffInDays(now()) : '—' }} days</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4" style="color: #7a7a7a;">No overdue books — great work!</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $overdueBooks->links() }}
    </div>
</div>

@endsection
