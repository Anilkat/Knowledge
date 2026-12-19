@extends('layouts.app')
@section('title', 'My Borrowed Books')

@section('content')
<div class="row">
    <div class="col-12 animate-in">
        <div class="glass-card">
            <div class="card-body">
                <h4 style="font-weight: 800; color: var(--text-primary); margin-bottom: 24px;">
                    <i class="bi bi-arrow-left-right text-primary me-2"></i> Borrowed Books History
                </h4>
                
                <div class="table-responsive">
                    <table class="table-modern w-100">
                        <thead>
                            <tr>
                                <th>Book Title</th>
                                <th>Copy Code</th>
                                <th>Issue Date</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($borrowings as $borrow)
                                <tr>
                                    <td>
                                        <div style="font-weight: 600; font-size: 0.9rem; color: var(--text-primary);">
                                            {{ $borrow->bookCopy->book->title ?? 'Deleted Book' }}
                                        </div>
                                        <small class="text-muted" style="font-size: 0.75rem;">by {{ $borrow->bookCopy->book->author->name ?? 'Unknown' }}</small>
                                    </td>
                                    <td>{{ $borrow->bookCopy->copy_code }}</td>
                                    <td>{{ \Carbon\Carbon::parse($borrow->issue_date)->format('M d, Y') }}</td>
                                    <td>
                                        <span class="{{ \Carbon\Carbon::parse($borrow->due_date)->isPast() && $borrow->status == 'issued' ? 'text-danger fw-bold' : '' }}">
                                            {{ \Carbon\Carbon::parse($borrow->due_date)->format('M d, Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge-status badge-{{ $borrow->status }}">{{ $borrow->status }}</span>
                                    </td>
                                    <td>
                                        @if($borrow->status === 'issued')
                                            @if($borrow->renewal_status === 'pending')
                                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1" style="font-size: 0.75rem;" title="Renewal request pending librarian approval">
                                                    <i class="bi bi-hourglass-split me-1"></i>Renewal Pending
                                                </span>
                                            @elseif(($borrow->renewal_count ?? 0) < 1)
                                                <form method="POST" action="{{ route('circulation.renew.request') }}" style="display:inline;">
                                                    @csrf
                                                    <input type="hidden" name="borrowing_id" value="{{ $borrow->id }}">
                                                    <button type="submit" class="btn btn-sm btn-ghost px-2 py-1" style="font-size: 0.75rem;" title="Request renewal from librarian (0/1 used)">
                                                        <i class="bi bi-arrow-repeat"></i> Renew ({{ $borrow->renewal_count ?? 0 }}/1)
                                                    </button>
                                                </form>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary border px-2 py-1" style="font-size: 0.75rem;" title="Maximum renewals reached (1/1 allowed)">
                                                    <i class="bi bi-slash-circle me-1"></i>Max Renewed (1/1)
                                                </span>
                                            @endif
                                        @else
                                            <span class="text-muted" style="font-size: 0.8rem;">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-journal-x mb-2 d-block" style="font-size: 2rem;"></i>
                                        You have no borrowed books.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
