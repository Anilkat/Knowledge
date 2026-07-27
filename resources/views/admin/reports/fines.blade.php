@extends('layouts.app')

@section('page-title', 'Fines Report')

@section('content')
<div class="content-card">
    <!-- Date Range & Status Filter -->
    <div style="background: var(--glass); padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid rgba(255, 255, 255, 0.1);">
        <form method="GET" action="{{ route('admin.reports.fines') }}" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label" style="color: #a0a0a0;">Start Date</label>
                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate->format('Y-m-d') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label" style="color: #a0a0a0;">End Date</label>
                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate->format('Y-m-d') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label" style="color: #a0a0a0;">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All</option>
                    <option value="unpaid" {{ $status === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                    <option value="paid" {{ $status === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="waived" {{ $status === 'waived' ? 'selected' : '' }}>Waived</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-filter"></i> Filter
                </button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('admin.reports.export', ['type' => 'fines', 'format' => 'csv']) }}" class="btn btn-secondary btn-sm w-100">
                    <i class="bi bi-download"></i> Export
                </a>
            </div>
        </form>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-cash-coin" style="font-size: 24px; color: var(--primary);"></i>
                <div class="stat-value">{{ number_format($stats['total_fines'], 2) }}</div>
                <div class="stat-label">Total Fines</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-check-circle" style="font-size: 24px; color: #22c55e;"></i>
                <div class="stat-value">{{ number_format($stats['paid_fines'], 2) }}</div>
                <div class="stat-label">Paid</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-exclamation-triangle" style="font-size: 24px; color: #ef4444;"></i>
                <div class="stat-value">{{ number_format($stats['unpaid_fines'], 2) }}</div>
                <div class="stat-label">Unpaid</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="bi bi-slash-circle" style="font-size: 24px; color: #a0a0a0;"></i>
                <div class="stat-value">{{ number_format($stats['waived_fines'], 2) }}</div>
                <div class="stat-label">Waived</div>
            </div>
        </div>
    </div>

    <!-- Fines Table -->
    <div class="datatable-wrapper">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($fines as $fine)
                <tr>
                    <td>{{ $fine->user?->name ?? '—' }}</td>
                    <td>${{ number_format($fine->fine_amount, 2) }}</td>
                    <td>
                        @if ($fine->paid_status === 'paid')
                            <span class="badge badge-success">Paid</span>
                        @elseif ($fine->paid_status === 'waived')
                            <span class="badge" style="background:rgba(160,160,192,0.2);color:#a0a0c0;">Waived</span>
                        @else
                            <span class="badge badge-danger">Unpaid</span>
                        @endif
                    </td>
                    <td style="color: #a0a0c0;">{{ $fine->created_at?->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4" style="color: #7a7a7a;">No fines for the selected period</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $fines->links() }}
    </div>
</div>

@endsection
