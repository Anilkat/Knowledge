@extends('layouts.app')

@section('page-title', 'Popular Books Report')

@section('content')
<div class="content-card">
    <!-- Period Filter -->
    <div style="background: var(--glass); padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid rgba(255, 255, 255, 0.1);">
        <form method="GET" action="{{ route('admin.reports.popular') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label" style="color: #a0a0a0;">Period</label>
                <select name="period" class="form-select form-select-sm">
                    <option value="month" {{ $period === 'month' ? 'selected' : '' }}>Last Month</option>
                    <option value="quarter" {{ $period === 'quarter' ? 'selected' : '' }}>Last Quarter</option>
                    <option value="year" {{ $period === 'year' ? 'selected' : '' }}>Last Year</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-filter"></i> Filter
                </button>
            </div>
            <div class="col-md-4">
                <a href="{{ route('admin.reports.export', ['type' => 'popular', 'format' => 'csv', 'period' => $period]) }}" class="btn btn-secondary btn-sm w-100">
                    <i class="bi bi-download"></i> Export CSV
                </a>
            </div>
        </form>
    </div>

    <!-- Popular Books Table -->
    <div class="datatable-wrapper">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Borrow Count</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($popularBooks as $index => $book)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $book->title }}</td>
                    <td style="color: #a0a0c0;">{{ $book->author ?? '—' }}</td>
                    <td>
                        <span class="badge badge-info">{{ $book->borrow_count }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4" style="color: #7a7a7a;">No data for the selected period</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
