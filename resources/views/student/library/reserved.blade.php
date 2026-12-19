@extends('layouts.app')
@section('title', 'My Reserved Books')

@section('content')
<div class="row">
    <div class="col-12 animate-in">
        <!-- Ready for Pickup Notification Banner -->
        @php
            $heldCount = $reservations->whereIn('status', ['reserved', 'hold'])->count();
        @endphp
        @if($heldCount > 0)
            <div class="alert alert-primary d-flex align-items-center justify-content-between p-3 mb-4 rounded-3 shadow-sm" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.12), rgba(16, 185, 129, 0.12)); border: 1px solid rgba(99, 102, 241, 0.3);">
                <div class="d-flex align-items-center gap-3">
                    <div style="width: 42px; height: 42px; border-radius: 10px; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
                        <i class="bi bi-bell-fill"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 fw-bold text-dark">You have {{ $heldCount }} book(s) ready for collection!</h6>
                        <p class="mb-0 text-secondary small">Your reservation has been approved and placed on hold by the librarian. Please present your student ID at the circulation desk before the hold period expires.</p>
                    </div>
                </div>
                <a href="#active-holds" class="btn btn-sm btn-primary-glow text-white text-nowrap px-3">
                    View Holds
                </a>
            </div>
        @endif

        <div class="glass-card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
                    <div>
                        <h4 style="font-weight: 800; color: var(--text-primary); margin: 0;">
                            <i class="bi bi-bookmark text-primary me-2"></i> My Book Reservations
                        </h4>
                        <p class="text-muted small mb-0 mt-1">Track your reservation queue from initial request to desk hold and book checkout.</p>
                    </div>

                    <!-- Workflow Steps Pill -->
                    <div class="d-none d-md-flex align-items-center gap-2 p-2 rounded-pill" style="background: rgba(0,0,0,0.03); border: 1px solid rgba(0,0,0,0.06); font-size: 0.75rem;">
                        <span class="badge bg-light text-secondary border">1. Reserved</span>
                        <i class="bi bi-chevron-right text-muted" style="font-size: 0.65rem;"></i>
                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle">2. Pending Check</span>
                        <i class="bi bi-chevron-right text-muted" style="font-size: 0.65rem;"></i>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">3. On Hold</span>
                        <i class="bi bi-chevron-right text-muted" style="font-size: 0.65rem;"></i>
                        <span class="badge bg-success-subtle text-success border border-success-subtle">4. Issued</span>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table-modern w-100" id="active-holds">
                        <thead>
                            <tr>
                                <th>Book Title</th>
                                <th>Reserved On</th>
                                <th>Pickup / Expiry</th>
                                <th>Status & Progress</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reservations as $reserve)
                                <tr>
                                    <td>
                                        <div style="font-weight: 600; font-size: 0.9rem; color: var(--text-primary);">
                                            {{ $reserve->book->title ?? 'Deleted Book' }}
                                        </div>
                                        <div class="d-flex align-items-center gap-2 mt-1">
                                            <small class="text-muted" style="font-size: 0.75rem;">by {{ $reserve->book->author->name ?? 'Unknown' }}</small>
                                            @if($reserve->book_copy_id && $reserve->bookCopy)
                                                <span class="badge bg-light text-secondary border" style="font-size: 0.68rem;">
                                                    Copy: {{ $reserve->bookCopy->copy_code }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td style="font-size: 0.85rem; color: var(--text-secondary);">
                                        {{ \Carbon\Carbon::parse($reserve->reservation_date)->format('M d, Y') }}
                                    </td>
                                    <td style="font-size: 0.85rem;">
                                        @if(in_array($reserve->status, ['reserved', 'hold']))
                                            <span class="text-primary fw-bold">
                                                <i class="bi bi-calendar-event me-1"></i>Collect by {{ \Carbon\Carbon::parse($reserve->expiry_date)->format('M d, Y') }}
                                            </span>
                                        @else
                                            <span class="text-muted">{{ \Carbon\Carbon::parse($reserve->expiry_date)->format('M d, Y') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($reserve->status === 'pending')
                                            <div>
                                                <span class="badge-status badge-pending">
                                                    <i class="bi bi-hourglass-split me-1"></i>Pending Review
                                                </span>
                                                <div class="text-muted small mt-1" style="font-size: 0.72rem;">Waiting for librarian approval</div>
                                            </div>
                                        @elseif(in_array($reserve->status, ['reserved', 'hold']))
                                            <div>
                                                <span class="badge-status badge-reserved">
                                                    <i class="bi bi-pin-map-fill me-1"></i>Ready for Pickup!
                                                </span>
                                                <div class="text-primary fw-semibold small mt-1" style="font-size: 0.72rem;">On hold at circulation counter</div>
                                            </div>
                                        @elseif(in_array($reserve->status, ['fulfilled', 'completed']))
                                            <div>
                                                <span class="badge-status badge-fulfilled">
                                                    <i class="bi bi-check2-circle me-1"></i>Issued & Completed
                                                </span>
                                                <div class="text-success small mt-1" style="font-size: 0.72rem;">Enjoy your reading!</div>
                                            </div>
                                        @elseif($reserve->status === 'cancelled')
                                            <span class="badge-status badge-cancelled">Cancelled</span>
                                        @else
                                            <span class="badge-status badge-{{ $reserve->status }}">{{ $reserve->status }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if($reserve->status === 'pending' || in_array($reserve->status, ['reserved', 'hold']))
                                            <form method="POST" action="{{ route('circulation.cancel-reservation') }}" style="display:inline;" onsubmit="return confirm('Are you sure you want to cancel your reservation for {{ addslashes($reserve->book->title ?? '') }}?');">
                                                @csrf
                                                <input type="hidden" name="reservation_id" value="{{ $reserve->id }}">
                                                <button type="submit" class="btn btn-sm btn-ghost px-2 py-1 text-danger" style="font-size: 0.75rem; border-color: rgba(239, 68, 68, 0.2);">
                                                    <i class="bi bi-x-circle me-1"></i> Cancel
                                                </button>
                                            </form>
                                        @elseif(in_array($reserve->status, ['fulfilled', 'completed']))
                                            <a href="{{ route('student.library.borrowed') }}" class="btn btn-sm btn-ghost px-2 py-1 text-primary" style="font-size: 0.75rem;">
                                                <i class="bi bi-journal-check me-1"></i> View in Borrowed
                                            </a>
                                        @else
                                            <span class="text-muted" style="font-size: 0.8rem;">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-bookmark-dash mb-2 d-block" style="font-size: 2.2rem; color: #cbd5e1;"></i>
                                        <div class="fw-semibold">You have no active book reservations.</div>
                                        <small class="text-muted">Browse the book catalog and click "Reserve" to queue up books that are popular or awaiting pickup.</small>
                                        <div class="mt-3">
                                            <a href="{{ route('books.index') }}" class="btn btn-sm btn-primary-glow text-white px-3">
                                                <i class="bi bi-search me-1"></i> Browse Catalog
                                            </a>
                                        </div>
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
