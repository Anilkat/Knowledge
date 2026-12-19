@extends('layouts.app')
@section('title', 'Circulation Workspace')

@section('content')
<!-- Issue Book Card -->
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="glass-card" style="border-color: rgba(99,102,241,0.25);">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h5 style="font-weight: 800; margin: 0; color: var(--text-primary);">
                        <i class="bi bi-arrow-left-right" style="color: var(--primary-light);"></i> Book Issuing Console
                    </h5>
                    <span class="badge bg-primary-subtle text-primary border" style="font-size: 0.75rem;">
                        <i class="bi bi-upc-scan me-1"></i>Barcode &amp; Scanner Supported
                    </span>
                </div>
                <form action="{{ route('circulation.issue') }}" method="POST" id="issueBookForm" class="row g-3">
                    @csrf
                    <div class="col-lg-3 col-md-6">
                        <label for="patron_scan_input" class="form-label d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-qr-code me-1 text-primary"></i>Scan Patron QR / Barcode</span>
                            <button type="button" class="btn btn-sm btn-link p-0 text-primary text-decoration-none fw-semibold" data-bs-toggle="modal" data-bs-target="#patronCameraModal" title="Open Camera Scanner" style="font-size: 0.76rem;">
                                <i class="bi bi-camera-fill me-1"></i>Camera Scan
                            </button>
                        </label>
                        <div class="input-group">
                            <input type="text" class="form-control font-monospace" id="patron_scan_input" placeholder="Scan Student Pass / ID..." autocomplete="off">
                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#patronCameraModal" title="Scan with Camera / Webcam">
                                <i class="bi bi-camera"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label for="user_id" class="form-label">Patron (Borrower)</label>
                        <select class="form-select" id="user_id" name="user_id" required>
                            <option value="">-- Select Student or Faculty --</option>
                            @foreach(\App\Models\User::with('roles', 'student')->where('approval_status', 'approved')->get() as $u)
                                @if(!$u->hasRole('admin') && !$u->hasRole('librarian'))
                                    <option value="{{ $u->id }}" data-member="{{ $u->formatted_member_id }}">{{ $u->name }} ({{ $u->formatted_member_id }})</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label for="copy_code_input" class="form-label d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-upc-scan me-1 text-success"></i>Book Barcode</span>
                            <button type="button" class="btn btn-sm btn-link p-0 text-success text-decoration-none fw-semibold" data-bs-toggle="modal" data-bs-target="#bookCameraModal" title="Scan with Camera" style="font-size: 0.76rem;">
                                <i class="bi bi-camera-fill me-1"></i>Camera Scan
                            </button>
                        </label>
                        <div class="input-group">
                            <input type="text" class="form-control font-monospace" id="copy_code_input" name="copy_code" placeholder="e.g. BK-001-CP1" autocomplete="off">
                            <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#bookCameraModal" title="Scan Book with Camera">
                                <i class="bi bi-camera"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label for="book_id" class="form-label">Book to Issue</label>
                        <select class="form-select" id="book_id" name="book_id">
                            <option value="" data-original-title="-- Choose Available Book --">-- Choose Available Book --</option>
                            @foreach(\App\Models\Book::where('available_copies', '>', 0)->get() as $b)
                                <option value="{{ $b->id }}" data-isbn="{{ $b->isbn }}" data-code="{{ $b->book_code }}" data-original-title="{{ $b->title }} ({{ $b->available_copies }} copies left)">{{ $b->title }} ({{ $b->available_copies }} copies left)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-6 d-grid align-self-end">
                        <button type="submit" id="issueBookSubmitBtn" class="btn-primary-glow" style="height: 44px;">Issue Book</button>
                    </div>
                    <!-- Status alerts for patron & book lookup & duplicate prevention -->
                    <div class="col-12" id="patronLookupStatus" style="display: none;">
                        <div class="p-2.5 rounded-3 small d-flex align-items-center justify-content-between flex-wrap gap-2" id="patronLookupStatusContent" style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.25);"></div>
                    </div>
                    <div class="col-12" id="duplicateWarningStatus" style="display: none;">
                        <div class="p-2.5 rounded-3 small d-flex align-items-center gap-2 fw-semibold" id="duplicateWarningContent" style="background: rgba(239, 68, 68, 0.09); border: 1px solid rgba(239, 68, 68, 0.35); color: #dc2626;">
                            <i class="bi bi-shield-x fs-6"></i>
                            <span id="duplicateWarningText"></span>
                        </div>
                    </div>
                    <div class="col-12" id="barcodeLookupStatus" style="display: none;">
                        <div class="p-2 rounded-2 small d-flex align-items-center gap-2" id="barcodeLookupStatusContent" style="background: rgba(99, 102, 241, 0.08); border: 1px solid rgba(99, 102, 241, 0.2);"></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Tabs for Current Borrowings and Reservations -->
<div class="row animate-in">
    <div class="col-12">
        <div class="glass-card">
            <div class="card-body p-4">
                @php
                    $activeTab = request('tab');
                    if (!$activeTab) {
                        if (request()->has('reservations_page')) {
                            $activeTab = 'reservations';
                        } elseif (request()->has('renewals_page')) {
                            $activeTab = 'renewals';
                        } else {
                            $activeTab = 'loans';
                        }
                    }
                @endphp
                <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $activeTab === 'loans' ? 'active' : '' }}" id="pills-loans-tab" data-bs-toggle="pill" data-bs-target="#pills-loans" type="button" role="tab" aria-controls="pills-loans" aria-selected="{{ $activeTab === 'loans' ? 'true' : 'false' }}">
                            <i class="bi bi-journals"></i> Active Loans ({{ $borrowings->total() }})
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $activeTab === 'renewals' ? 'active' : '' }}" id="pills-renewals-tab" data-bs-toggle="pill" data-bs-target="#pills-renewals" type="button" role="tab" aria-controls="pills-renewals" aria-selected="{{ $activeTab === 'renewals' ? 'true' : 'false' }}">
                            <i class="bi bi-arrow-repeat"></i> Renewal Requests
                            @if(($pendingRenewalsCount ?? 0) > 0)
                                <span class="badge bg-warning text-dark ms-1 rounded-pill">{{ $pendingRenewalsCount }}</span>
                            @endif
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $activeTab === 'reservations' ? 'active' : '' }}" id="pills-res-tab" data-bs-toggle="pill" data-bs-target="#pills-res" type="button" role="tab" aria-controls="pills-res" aria-selected="{{ $activeTab === 'reservations' ? 'true' : 'false' }}">
                            <i class="bi bi-bookmark-star"></i> Reservations ({{ $reservations->total() }})
                            @php $pendingResCount = $reservations->where('status', 'pending')->count(); @endphp
                            @if($pendingResCount > 0)
                                <span class="badge bg-warning text-dark ms-1 rounded-pill">{{ $pendingResCount }}</span>
                            @endif
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="pills-tabContent">
                    <!-- Active Loans Tab -->
                    <div class="tab-pane fade {{ $activeTab === 'loans' ? 'show active' : '' }}" id="pills-loans" role="tabpanel" aria-labelledby="pills-loans-tab">
                        <div class="table-responsive">
                            <table class="table-modern w-100">
                                <thead>
                                    <tr>
                                        <th>Book & Copy</th>
                                        <th>Patron</th>
                                        <th>Dates</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($borrowings as $borrow)
                                        <tr>
                                            <td>
                                                <div style="font-weight: 600; font-size: 0.88rem; color: var(--text-primary);">
                                                    {{ $borrow->bookCopy->book->title ?? 'N/A' }}
                                                </div>
                                                <small class="text-muted" style="font-size: 0.72rem;">Code: {{ $borrow->bookCopy->copy_code }}</small>
                                            </td>
                                            <td>
                                                <div style="font-size: 0.85rem; color: var(--text-primary);">{{ $borrow->user->name }}</div>
                                                <small class="text-muted" style="font-size: 0.72rem;">{{ $borrow->user->email }}</small>
                                            </td>
                                            <td style="font-size: 0.83rem; color: var(--text-secondary);">
                                                <div>Issued: {{ \Carbon\Carbon::parse($borrow->issue_date)->format('Y-m-d') }}</div>
                                                <div>Due: {{ \Carbon\Carbon::parse($borrow->due_date)->format('Y-m-d') }}</div>
                                                @if($borrow->renewal_status === 'pending')
                                                    <div class="mt-1">
                                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle" style="font-size: 0.68rem; font-weight: 600;">
                                                            <i class="bi bi-hourglass-split me-0.5"></i>Renewal Requested
                                                        </span>
                                                    </div>
                                                @elseif(($borrow->renewal_count ?? 0) > 0)
                                                    <div class="mt-1">
                                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 0.68rem; font-weight: 600;">
                                                            <i class="bi bi-arrow-repeat me-0.5"></i>Renewed {{ $borrow->renewal_count ?? 0 }}/1
                                                        </span>
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge-status badge-{{ $borrow->status }}">{{ $borrow->status }}</span>
                                                @if($borrow->renewal_status === 'pending')
                                                    <span class="badge bg-warning text-dark ms-1" style="font-size: 0.68rem;">Pending Approval</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="d-inline-flex gap-1 align-items-center">
                                                    @if($borrow->status === 'issued' || $borrow->status === 'overdue')
                                                        <!-- Return form -->
                                                        <form method="POST" action="{{ route('circulation.return') }}">
                                                            @csrf
                                                            <input type="hidden" name="borrowing_id" value="{{ $borrow->id }}">
                                                            <button type="submit" class="btn btn-sm btn-accent-glow px-2" style="font-size: 0.75rem;">
                                                                Return
                                                            </button>
                                                        </form>

                                                        @if($borrow->renewal_status === 'pending')
                                                            <!-- Approve Renewal Form -->
                                                            <form method="POST" action="{{ route('circulation.renew.approve') }}" style="display:inline;">
                                                                @csrf
                                                                <input type="hidden" name="borrowing_id" value="{{ $borrow->id }}">
                                                                <button type="submit" class="btn btn-sm btn-success px-2 py-1" style="font-size: 0.75rem;" title="Approve Renewal Request">
                                                                    <i class="bi bi-check-lg"></i> Approve
                                                                </button>
                                                            </form>
                                                            <!-- Reject Renewal Trigger -->
                                                            <button type="button" class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 0.75rem;" onclick="openRejectRenewalModal({{ $borrow->id }}, '{{ addslashes($borrow->bookCopy->book->title ?? 'Book') }}', '{{ addslashes($borrow->user->name ?? 'Patron') }}')" title="Reject Renewal Request">
                                                                <i class="bi bi-x-lg"></i> Reject
                                                            </button>
                                                        @elseif(($borrow->renewal_count ?? 0) < 1)
                                                            <!-- Renew form (Max 1 renewal allowed) -->
                                                            <form method="POST" action="{{ route('circulation.renew') }}">
                                                                @csrf
                                                                <input type="hidden" name="borrowing_id" value="{{ $borrow->id }}">
                                                                <button type="submit" class="btn btn-sm btn-ghost px-2" style="font-size: 0.75rem;" title="Renew book ({{ $borrow->renewal_count ?? 0 }}/1 used)">
                                                                    Renew ({{ $borrow->renewal_count ?? 0 }}/1)
                                                                </button>
                                                            </form>
                                                        @else
                                                            <button type="button" class="btn btn-sm btn-outline-secondary px-2 disabled" style="font-size: 0.75rem; opacity: 0.55; cursor: not-allowed;" title="Maximum renewals reached (1/1 allowed)">
                                                                Max Renewed (1/1)
                                                            </button>
                                                        @endif
                                                    @else
                                                        <span class="text-muted" style="font-size: 0.8rem;">Returned</span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">No circulation records found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="5" class="py-3 px-3" style="border-top: 1px solid rgba(0, 0, 0, 0.08); background: #ffffff;">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                                <div class="text-secondary small font-monospace" style="color: #64748b; font-size: 0.88rem;">
                                                    Showing {{ $borrowings->firstItem() ?? 0 }} to {{ $borrowings->lastItem() ?? 0 }} of {{ $borrowings->total() }} entries
                                                </div>
                                                <div>
                                                    {{ $borrowings->appends(request()->query())->links('pagination.custom') }}
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Renewal Requests Tab -->
                    <div class="tab-pane fade {{ $activeTab === 'renewals' ? 'show active' : '' }}" id="pills-renewals" role="tabpanel" aria-labelledby="pills-renewals-tab">
                        <div class="table-responsive">
                            <table class="table-modern w-100">
                                <thead>
                                    <tr>
                                        <th>Book & Copy</th>
                                        <th>Patron</th>
                                        <th>Current Loan Dates</th>
                                        <th>Requested On</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($renewalRequests as $req)
                                        <tr>
                                            <td>
                                                <div style="font-weight: 600; font-size: 0.88rem; color: var(--text-primary);">
                                                    {{ $req->bookCopy->book->title ?? 'N/A' }}
                                                </div>
                                                <div class="d-flex align-items-center gap-2 mt-1">
                                                    <small class="text-muted" style="font-size: 0.72rem;">Barcode: {{ $req->bookCopy->copy_code }}</small>
                                                    <small class="text-muted" style="font-size: 0.72rem;">• Author: {{ $req->bookCopy->book->author->name ?? 'Unknown' }}</small>
                                                </div>
                                                @if($req->renewal_note)
                                                    <div class="mt-1 small text-secondary fst-italic" style="font-size: 0.74rem;">
                                                        <i class="bi bi-chat-left-text me-1"></i>"{{ $req->renewal_note }}"
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <div style="font-size: 0.85rem; font-weight: 600; color: var(--text-primary);">{{ $req->user->name ?? 'Unknown' }}</div>
                                                <small class="text-muted" style="font-size: 0.72rem;">{{ $req->user->email ?? '' }}</small>
                                                <div class="mt-0.5">
                                                    <span class="badge bg-secondary-subtle text-secondary border px-1.5 py-0.5" style="font-size: 0.65rem;">
                                                        {{ ucfirst($req->user->roles->first()->name ?? 'Member') }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td style="font-size: 0.83rem; color: var(--text-secondary);">
                                                <div>Issued: {{ \Carbon\Carbon::parse($req->issue_date)->format('M d, Y') }}</div>
                                                <div class="fw-semibold {{ \Carbon\Carbon::parse($req->due_date)->isPast() ? 'text-danger' : 'text-primary' }}">
                                                    Due: {{ \Carbon\Carbon::parse($req->due_date)->format('M d, Y') }}
                                                </div>
                                            </td>
                                            <td style="font-size: 0.82rem; color: var(--text-secondary);">
                                                {{ $req->renewal_requested_at ? $req->renewal_requested_at->format('M d, Y h:i A') : '—' }}
                                            </td>
                                            <td>
                                                @if($req->renewal_status === 'pending')
                                                    <span class="badge bg-warning text-dark border border-warning-subtle px-2 py-1" style="font-size: 0.75rem;">
                                                        <i class="bi bi-hourglass-split me-1"></i>Pending Review
                                                    </span>
                                                @elseif($req->renewal_status === 'approved')
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 0.75rem;">
                                                        <i class="bi bi-check-circle-fill me-1"></i>Approved (1/1)
                                                    </span>
                                                    @if($req->reviewer)
                                                        <div class="text-muted small mt-1" style="font-size: 0.68rem;">By: {{ $req->reviewer->name }}</div>
                                                    @endif
                                                @elseif($req->renewal_status === 'rejected')
                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1" style="font-size: 0.75rem;">
                                                        <i class="bi bi-x-circle-fill me-1"></i>Declined
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary-subtle text-secondary px-2 py-1" style="font-size: 0.75rem;">None</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="d-inline-flex gap-1 align-items-center">
                                                    @if($req->renewal_status === 'pending')
                                                        <!-- Approve button -->
                                                        <form method="POST" action="{{ route('circulation.renew.approve') }}" style="display:inline;">
                                                            @csrf
                                                            <input type="hidden" name="borrowing_id" value="{{ $req->id }}">
                                                            <button type="submit" class="btn btn-sm btn-success px-2.5 py-1 shadow-sm fw-semibold" style="font-size: 0.75rem;">
                                                                <i class="bi bi-check-lg me-1"></i>Approve (+{{ \App\Models\Setting::get('renewal_days', 14) }}d)
                                                            </button>
                                                        </form>
                                                        <!-- Reject button -->
                                                        <button type="button" class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 0.75rem;" onclick="openRejectRenewalModal({{ $req->id }}, '{{ addslashes($req->bookCopy?->book?->title ?? 'Book') }}', '{{ addslashes($req->user->name ?? 'Patron') }}')">
                                                            <i class="bi bi-x-lg me-1"></i>Reject
                                                        </button>
                                                    @elseif($req->renewal_status === 'approved')
                                                        <span class="text-success small fw-semibold"><i class="bi bi-check2-circle me-1"></i>Renewed</span>
                                                    @else
                                                        <span class="text-muted small">—</span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">
                                                <i class="bi bi-check2-circle d-block mb-1 text-success" style="font-size: 1.5rem;"></i>
                                                No renewal requests at this time.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="6" class="py-3 px-3" style="border-top: 1px solid rgba(0, 0, 0, 0.08); background: #ffffff;">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                                <div class="text-secondary small font-monospace" style="color: #64748b; font-size: 0.88rem;">
                                                    Showing {{ $renewalRequests->firstItem() ?? 0 }} to {{ $renewalRequests->lastItem() ?? 0 }} of {{ $renewalRequests->total() }} entries
                                                </div>
                                                <div>
                                                    {{ $renewalRequests->appends(request()->query())->links('pagination.custom') }}
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Reservations Tab -->
                    <div class="tab-pane fade {{ $activeTab === 'reservations' ? 'show active' : '' }}" id="pills-res" role="tabpanel" aria-labelledby="pills-res-tab">
                        <div class="table-responsive">
                            <table class="table-modern w-100">
                                <thead>
                                    <tr>
                                        <th>Book Details</th>
                                        <th>Patron</th>
                                        <th>Placed Date</th>
                                        <th>Hold / Expiry</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reservations as $res)
                                        @php
                                            $availableCopies = $res->book ? $res->book->copies->where('status', 'available') : collect();
                                        @endphp
                                        <tr>
                                            <td>
                                                <div style="font-weight: 600; font-size: 0.88rem; color: var(--text-primary);">
                                                    {{ $res->book?->title ?? 'N/A' }}
                                                </div>
                                                <div class="d-flex align-items-center gap-2 mt-1">
                                                    <small class="text-muted" style="font-size: 0.72rem;">{{ $res->book?->author?->name ?? 'Unknown Author' }}</small>
                                                    @if($res->status === 'pending')
                                                        @if($availableCopies->count() > 0)
                                                            <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.68rem;">
                                                                <i class="bi bi-check2"></i> {{ $availableCopies->count() }} Available
                                                            </span>
                                                        @else
                                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size: 0.68rem;">
                                                                <i class="bi bi-x-circle"></i> 0 Available
                                                            </span>
                                                        @endif
                                                    @elseif(in_array($res->status, ['reserved', 'hold']) && $res->bookCopy)
                                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 0.68rem;">
                                                             <i class="bi bi-upc"></i> Held Copy: {{ $res->bookCopy->copy_code }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <div style="font-size: 0.85rem; font-weight: 600; color: var(--text-primary);">{{ $res->user?->name ?? 'Patron' }}</div>
                                                <small class="text-muted" style="font-size: 0.72rem;">{{ $res->user?->email ?? '' }}</small>
                                            </td>
                                            <td style="font-size: 0.83rem; color: var(--text-secondary);">
                                                {{ \Carbon\Carbon::parse($res->reservation_date)->format('M d, Y') }}
                                            </td>
                                            <td style="font-size: 0.83rem; color: var(--text-secondary);">
                                                @if(in_array($res->status, ['reserved', 'hold']))
                                                    <span class="text-primary fw-semibold">
                                                        <i class="bi bi-clock me-1"></i>Pickup by {{ \Carbon\Carbon::parse($res->expiry_date)->format('M d, Y') }}
                                                    </span>
                                                @else
                                                    {{ \Carbon\Carbon::parse($res->expiry_date)->format('M d, Y') }}
                                                @endif
                                            </td>
                                            <td>
                                                @if($res->status === 'pending')
                                                    <span class="badge-status badge-pending">
                                                        <i class="bi bi-hourglass-split me-1"></i>Pending Review
                                                    </span>
                                                @elseif(in_array($res->status, ['reserved', 'hold']))
                                                    <span class="badge-status badge-reserved">
                                                        <i class="bi bi-bookmark-check me-1"></i>Ready for Pickup
                                                    </span>
                                                @elseif(in_array($res->status, ['fulfilled', 'completed']))
                                                    <span class="badge-status badge-fulfilled">
                                                        <i class="bi bi-check-circle-fill me-1"></i>Completed
                                                    </span>
                                                @elseif($res->status === 'cancelled')
                                                    <span class="badge-status badge-cancelled">Cancelled</span>
                                                @else
                                                    <span class="badge-status badge-{{ $res->status }}">{{ $res->status }}</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="d-inline-flex align-items-center gap-1">
                                                    @if($res->status === 'pending')
                                                        @if($availableCopies->count() > 0)
                                                            <!-- Put on Hold Button (Opens Modal) -->
                                                            <button type="button" class="btn btn-sm btn-primary px-2 py-1 text-white shadow-sm" style="font-size: 0.75rem; border-radius: 6px;"
                                                                onclick="openHoldModal({{ $res->id }}, '{{ addslashes($res->book?->title ?? '') }}', '{{ addslashes($res->user?->name ?? 'Patron') }}', '{{ addslashes($res->user?->email ?? '') }}', '{{ \Carbon\Carbon::parse($res->reservation_date)->format('M d, Y') }}', {{ json_encode($availableCopies->map(fn($c) => ['id' => $c->id, 'code' => $c->copy_code])->values()) }})">
                                                                <i class="bi bi-bookmark-plus me-1"></i> Put on Hold
                                                            </button>
                                                        @else
                                                            <button type="button" class="btn btn-sm btn-secondary px-2 py-1 text-white opacity-50" style="font-size: 0.75rem; border-radius: 6px;" disabled title="No copies available to place on hold">
                                                                <i class="bi bi-dash-circle me-1"></i> No Copies
                                                            </button>
                                                        @endif

                                                        <!-- Cancel Reservation Form -->
                                                        <form method="POST" action="{{ route('circulation.cancel-reservation') }}" onsubmit="return confirm('Cancel this reservation for {{ addslashes($res->user?->name ?? 'this patron') }}?');">
                                                            @csrf
                                                            <input type="hidden" name="reservation_id" value="{{ $res->id }}">
                                                            <button type="submit" class="btn btn-sm btn-ghost text-danger px-2 py-1" style="font-size: 0.75rem; border-color: rgba(239, 68, 68, 0.2);">
                                                                Cancel
                                                            </button>
                                                        </form>

                                                    @elseif(in_array($res->status, ['reserved', 'hold']))
                                                        <!-- Direct Issue Book Form -->
                                                        <form method="POST" action="{{ route('circulation.fulfill-reservation') }}" onsubmit="return confirm('Issue reserved copy to {{ addslashes($res->user?->name ?? 'this patron') }}? This will finalize the loan and complete the reservation.');">
                                                            @csrf
                                                            <input type="hidden" name="reservation_id" value="{{ $res->id }}">
                                                            @if($res->book_copy_id)
                                                                <input type="hidden" name="book_copy_id" value="{{ $res->book_copy_id }}">
                                                            @endif
                                                            <button type="submit" class="btn btn-sm btn-success px-2 py-1 text-white shadow-sm" style="font-size: 0.75rem; font-weight: 600; border-radius: 6px;">
                                                                <i class="bi bi-box-arrow-up-right me-1"></i> Issue Book
                                                            </button>
                                                        </form>

                                                        <!-- Cancel Hold Form -->
                                                        <form method="POST" action="{{ route('circulation.cancel-reservation') }}" onsubmit="return confirm('Cancel this hold? The held copy will be returned to available status.');">
                                                            @csrf
                                                            <input type="hidden" name="reservation_id" value="{{ $res->id }}">
                                                            <button type="submit" class="btn btn-sm btn-ghost text-danger px-2 py-1" style="font-size: 0.75rem; border-color: rgba(239, 68, 68, 0.2);">
                                                                Cancel Hold
                                                            </button>
                                                        </form>

                                                    @elseif(in_array($res->status, ['fulfilled', 'completed']))
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 0.75rem;">
                                                            <i class="bi bi-check2-all me-1"></i> Book Issued
                                                        </span>
                                                    @endif

                                                    <!-- Delete Reservation Form -->
                                                    <form method="POST" action="{{ route('circulation.delete-reservation') }}" onsubmit="return confirm('Permanently delete this reservation for {{ addslashes($res->user?->name ?? 'this patron') }}? This action cannot be undone.');">
                                                        @csrf
                                                        <input type="hidden" name="reservation_id" value="{{ $res->id }}">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 0.75rem; border-radius: 6px;" title="Delete Reservation">
                                                            <i class="bi bi-trash3"></i> Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">No reservations placed.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="6" class="py-3 px-3" style="border-top: 1px solid rgba(0, 0, 0, 0.08); background: #ffffff;">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                                <div class="text-secondary small font-monospace" style="color: #64748b; font-size: 0.88rem;">
                                                    Showing {{ $reservations->firstItem() ?? 0 }} to {{ $reservations->lastItem() ?? 0 }} of {{ $reservations->total() }} entries
                                                </div>
                                                <div>
                                                    {{ $reservations->appends(request()->query())->links('pagination.custom') }}
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Standalone Approve & Hold Reservation Modal -->
<div class="modal fade" id="holdReservationModal" tabindex="-1" aria-labelledby="holdReservationModalLabel" aria-hidden="true" style="z-index: 1065;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 14px; border: 1px solid rgba(0,0,0,0.12); box-shadow: 0 16px 40px rgba(0,0,0,0.2); background: #ffffff; overflow: hidden;">
            <form method="POST" action="{{ route('circulation.hold-reservation') }}" id="holdReservationForm">
                @csrf
                <input type="hidden" name="reservation_id" id="holdModalReservationId" value="">
                
                <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.08), rgba(99, 102, 241, 0.02)); border-bottom: 1px solid rgba(0,0,0,0.08);">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 36px; height: 36px; border-radius: 10px; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">
                            <i class="bi bi-bookmark-check-fill"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-dark mb-0" id="holdReservationModalLabel" style="font-size: 1.05rem;">
                                Approve & Put on Hold
                            </h5>
                            <small class="text-muted" style="font-size: 0.75rem;">Reserve a physical copy and notify the patron</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-4">
                    <div class="p-3 mb-3 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Book Title:</span>
                            <strong class="text-dark small text-end" id="holdModalBookTitle" style="max-width: 65%;"></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Patron:</span>
                            <span class="text-dark small fw-semibold text-end" id="holdModalPatron"></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Request Date:</span>
                            <span class="text-muted small" id="holdModalDate"></span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Select Available Copy to Hold <span class="text-danger">*</span></label>
                        <select name="book_copy_id" id="holdModalCopySelect" class="form-select" required>
                            <!-- Populated dynamically via JS -->
                        </select>
                        <div class="form-text" style="font-size: 0.72rem;">The selected copy will be placed into "Reserved" status and held at the circulation desk.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Hold Duration (Pickup Window)</label>
                        <select name="hold_days" class="form-select">
                            <option value="3" selected>3 Days (Standard Pickup Window)</option>
                            <option value="5">5 Days (Extended)</option>
                            <option value="7">7 Days (Maximum)</option>
                        </select>
                    </div>

                    <div class="alert alert-info py-2 px-3 mb-0 d-flex align-items-start gap-2" style="font-size: 0.78rem; border-radius: 8px; background: rgba(14, 165, 233, 0.08); border-color: rgba(14, 165, 233, 0.25);">
                        <i class="bi bi-bell-fill text-info mt-1"></i>
                        <div>
                            <strong>Instant Notification:</strong> The student will receive an in-app alert informing them to visit the circulation desk before the hold expires.
                        </div>
                    </div>
                </div>

                <div class="modal-footer py-3 px-4 border-top" style="background: #fafafa;">
                    <button type="button" class="btn btn-sm btn-outline-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="holdModalSubmitBtn" class="btn btn-sm btn-primary-glow text-white px-4 fw-bold shadow-sm" style="cursor: pointer; pointer-events: auto !important; position: relative; z-index: 10;">
                        <i class="bi bi-check2-circle me-1"></i> Confirm & Put on Hold
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Renewal Request Modal -->
<div class="modal fade" id="rejectRenewalModal" tabindex="-1" aria-labelledby="rejectRenewalModalLabel" aria-hidden="true" style="z-index: 1065;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 14px; border: 1px solid rgba(0,0,0,0.12); box-shadow: 0 16px 40px rgba(0,0,0,0.2); background: #ffffff; overflow: hidden;">
            <form method="POST" action="{{ route('circulation.renew.reject') }}" id="rejectRenewalForm">
                @csrf
                <input type="hidden" name="borrowing_id" id="rejectRenewalBorrowingId" value="">
                
                <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.08), rgba(239, 68, 68, 0.02)); border-bottom: 1px solid rgba(0,0,0,0.08);">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 36px; height: 36px; border-radius: 10px; background: #ef4444; color: white; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">
                            <i class="bi bi-x-circle-fill"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-dark mb-0" id="rejectRenewalModalLabel" style="font-size: 1.05rem;">
                                Decline Renewal Request
                            </h5>
                            <small class="text-muted" style="font-size: 0.75rem;">Provide a reason for declining the renewal request</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-4">
                    <div class="p-3 mb-3 rounded-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Book Title:</span>
                            <strong class="text-dark small text-end" id="rejectRenewalBookTitle" style="max-width: 65%;"></strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Patron:</span>
                            <span class="text-dark small fw-semibold text-end" id="rejectRenewalPatron"></span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-semibold">Reason for Declining (Optional):</label>
                        <textarea name="reason" class="form-control" rows="3" placeholder="e.g., High demand / reservations pending by other students. Please return by due date." style="border-radius: 8px; font-size: 0.85rem;"></textarea>
                    </div>

                    <div class="alert alert-warning py-2 px-3 mb-0 d-flex align-items-start gap-2" style="font-size: 0.78rem; border-radius: 8px; background: rgba(245, 158, 11, 0.08); border-color: rgba(245, 158, 11, 0.25);">
                        <i class="bi bi-exclamation-triangle-fill text-warning mt-1"></i>
                        <div>
                            The patron will receive an in-app notification indicating that the renewal was declined, along with the due date to return the book.
                        </div>
                    </div>
                </div>

                <div class="modal-footer py-3 px-4 border-top" style="background: #fafafa;">
                    <button type="button" class="btn btn-sm btn-outline-secondary px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-danger px-4 fw-bold shadow-sm">
                        <i class="bi bi-x-lg me-1"></i> Confirm Decline
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Prediction Result Modal -->
<div class="modal fade" id="predictionModal" tabindex="-1" aria-labelledby="predictionModalLabel" aria-hidden="true" style="backdrop-filter: blur(8px);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card" style="background: var(--bg-sidebar); border-color: var(--border-subtle);">
            <div class="modal-header" style="border-bottom: 1px solid var(--border-subtle);">
                <h5 class="modal-title" id="predictionModalLabel" style="font-weight: 800; color: var(--text-primary);"><i class="bi bi-cpu-fill" style="color: var(--accent);"></i> AI Return Risk Predictor</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <h6 id="predictionBookTitle" class="mb-3 text-secondary" style="font-weight: 600;">Evaluating...</h6>
                
                <!-- Prediction Loader -->
                <div id="predictionLoader" class="py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Calculating...</span>
                    </div>
                    <p class="text-muted mt-3" style="font-size: 0.85rem;">Querying Random Forest classifier...</p>
                </div>

                <!-- Prediction Content -->
                <div id="predictionContent" style="display: none;">
                    <div class="p-3 rounded-4 mb-4" id="riskLevelContainer" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.25);">
                        <span class="text-muted d-block uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Late Risk Assessment</span>
                        <h2 class="h1 mb-0 mt-1" id="riskLevel" style="font-weight: 900;">HIGH</h2>
                    </div>

                    <div class="row g-3">
                        <div class="col-6 text-start">
                            <small class="text-muted">Probability</small>
                            <h5 id="lateProbability" style="font-weight: 750;">85%</h5>
                        </div>
                        <div class="col-6 text-end">
                            <small class="text-muted">Expected Fine</small>
                            <h5 id="expectedFine" style="font-weight: 750;">Rs.120.00</h5>
                        </div>
                    </div>

                    <div class="mt-4 p-3 rounded-3 text-start" style="background: var(--bg-glass); border: 1px solid var(--border-subtle);">
                        <small class="text-muted d-block" style="font-size: 0.72rem;"><i class="bi bi-info-circle-fill"></i> Model Logic</small>
                        <p class="mb-0 mt-1 text-secondary" style="font-size: 0.78rem;" id="modelDetails">
                            Evaluated using historical student borrowing intervals and department patterns.
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid var(--border-subtle);">
                <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Dismiss</button>
            </div>
        </div>
    </div>
</div>
<!-- Patron Camera Scanner Modal -->
<div class="modal fade" id="patronCameraModal" tabindex="-1" aria-labelledby="patronCameraModalLabel" aria-hidden="true" style="backdrop-filter: blur(8px);">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden" style="background: #ffffff;">
            <div class="modal-header border-bottom p-4" style="background: linear-gradient(135deg, #1e293b, #0f172a); color: #ffffff;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: rgba(99, 102, 241, 0.25); border: 1.5px solid rgba(99, 102, 241, 0.5);">
                        <i class="bi bi-qr-code-scan text-primary fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-0" id="patronCameraModalLabel">Patron ID &amp; QR Scanner</h5>
                        <small class="text-white-50" style="font-size: 0.75rem;">Scan digital student card QR, physical ID barcode, or enter code</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <!-- Nav Tabs for Scanner Mode -->
                <ul class="nav nav-pills nav-fill mb-3 gap-2" id="patronScannerTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold py-2" id="patron-live-tab" data-bs-toggle="pill" data-bs-target="#patron-live-pane" type="button" role="tab" style="border-radius: 12px; font-size: 0.85rem;">
                            <i class="bi bi-camera-video-fill me-1"></i> Live Camera / Webcam
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold py-2" id="patron-file-tab" data-bs-toggle="pill" data-bs-target="#patron-file-pane" type="button" role="tab" style="border-radius: 12px; font-size: 0.85rem;">
                            <i class="bi bi-image me-1"></i> Upload Image / Photo
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold py-2" id="patron-manual-tab" data-bs-toggle="pill" data-bs-target="#patron-manual-pane" type="button" role="tab" style="border-radius: 12px; font-size: 0.85rem;">
                            <i class="bi bi-keyboard me-1"></i> Manual / USB Wedge
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="patronScannerTabContent">
                    <!-- Tab 1: Live Camera Feed -->
                    <div class="tab-pane fade show active text-center" id="patron-live-pane" role="tabpanel">
                        <div class="scanner-viewport-wrapper position-relative mx-auto rounded-4 overflow-hidden shadow-inner mb-3" style="width: 100%; min-height: 320px; max-height: 420px; background: #0f172a; border: 2px solid #4f46e5; display: flex; align-items: center; justify-content: center;">
                            <div id="patron-camera-reader" style="width: 100%; height: 100%; border: none;"></div>
                            <div class="scanner-laser-line" id="patronLaserLine"></div>
                            
                            <!-- Placeholder / Starting state -->
                            <div id="patronCameraPlaceholder" class="text-white p-4" style="z-index: 5;">
                                <div class="spinner-border text-primary mb-3" role="status" style="width: 2.5rem; height: 2.5rem;"></div>
                                <h6 class="fw-bold mb-1">Starting Camera Feed...</h6>
                                <p class="text-white-50 small mb-0">Please grant camera permissions if prompted by your browser.</p>
                            </div>

                            <!-- Error display -->
                            <div id="patronCameraError" class="text-white p-4 text-center" style="display: none; z-index: 6;">
                                <i class="bi bi-exclamation-triangle-fill text-warning fs-1 mb-2 d-block"></i>
                                <h6 class="fw-bold text-white mb-2" id="patronCameraErrorText">Camera access was denied or is unavailable.</h6>
                                <button type="button" class="btn btn-primary btn-sm rounded-pill fw-bold px-3" onclick="startPatronCamera()">
                                    <i class="bi bi-arrow-clockwise me-1"></i> Retry Camera Access
                                </button>
                            </div>
                        </div>

                        <!-- Camera controls toolbar -->
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 px-1">
                            <div class="d-flex align-items-center gap-2">
                                <select id="patronCameraSelect" class="form-select form-select-sm rounded-pill" style="min-width: 180px; max-width: 260px; font-size: 0.78rem;">
                                    <option value="">Detecting cameras...</option>
                                </select>
                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill" onclick="switchPatronCameraNext()" title="Flip / Switch Camera">
                                    <i class="bi bi-arrow-repeat"></i>
                                </button>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="stopPatronCamera()">
                                    <i class="bi bi-stop-circle me-1"></i> Pause
                                </button>
                                <button type="button" class="btn btn-primary btn-sm rounded-pill px-3" onclick="startPatronCamera()">
                                    <i class="bi bi-play-circle me-1"></i> Resume
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 2: Upload File / Photo Scan -->
                    <div class="tab-pane fade" id="patron-file-pane" role="tabpanel">
                        <div class="p-4 rounded-4 text-center border-2 border-dashed border-primary" style="background: #f8fafc; border-style: dashed !important;">
                            <i class="bi bi-cloud-arrow-up text-primary fs-1 mb-2 d-block"></i>
                            <h6 class="fw-bold text-dark mb-1">Upload Patron ID Card or QR Image</h6>
                            <p class="text-secondary small mb-3">Select a snapshot or screenshot containing the QR code or barcode.</p>
                            <input type="file" id="patronFileInput" class="form-control form-control-sm mx-auto" accept="image/*" style="max-width: 320px;" onchange="scanPatronFile(this)">
                            <div id="patronFileStatus" class="mt-2 small text-muted"></div>
                        </div>
                    </div>

                    <!-- Tab 3: Manual / USB Scanner Input -->
                    <div class="tab-pane fade" id="patron-manual-pane" role="tabpanel">
                        <div class="p-4 rounded-4 text-center" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <i class="bi bi-upc-scan text-primary fs-1 mb-2 d-block"></i>
                            <h6 class="fw-bold text-dark mb-1">Handheld USB Scanner / Manual Input</h6>
                            <p class="text-secondary small mb-3">Scan with a USB barcode gun or type the member ID (e.g. <code>STU-2024-001</code>).</p>
                            <div class="input-group mx-auto" style="max-width: 380px;">
                                <input type="text" id="patronManualModalInput" class="form-control font-monospace fw-bold text-center" placeholder="Waiting for barcode swipe / input..." style="height: 48px; border-radius: 10px 0 0 10px;">
                                <button type="button" class="btn btn-primary fw-bold px-3" onclick="applyPatronManualModalInput()">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-top p-3 bg-light d-flex justify-content-between">
                <span class="text-muted small">
                    <i class="bi bi-shield-check text-success me-1"></i>Hardware-accelerated optical recognition active
                </span>
                <button type="button" class="btn btn-sm btn-secondary fw-semibold rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Book Barcode Camera Scanner Modal -->
<div class="modal fade" id="bookCameraModal" tabindex="-1" aria-labelledby="bookCameraModalLabel" aria-hidden="true" style="backdrop-filter: blur(8px);">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden" style="background: #ffffff;">
            <div class="modal-header border-bottom p-4" style="background: linear-gradient(135deg, #064e3b, #0f172a); color: #ffffff;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: rgba(34, 197, 94, 0.25); border: 1.5px solid rgba(34, 197, 94, 0.5);">
                        <i class="bi bi-upc-scan text-success fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-0" id="bookCameraModalLabel">Book Barcode Scanner</h5>
                        <small class="text-white-50" style="font-size: 0.75rem;">Scan book copy barcode (e.g. BK-001-CP1) or ISBN barcode</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <!-- Nav Tabs for Scanner Mode -->
                <ul class="nav nav-pills nav-fill mb-3 gap-2" id="bookScannerTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold py-2" id="book-live-tab" data-bs-toggle="pill" data-bs-target="#book-live-pane" type="button" role="tab" style="border-radius: 12px; font-size: 0.85rem;">
                            <i class="bi bi-camera-video-fill me-1"></i> Live Camera / Webcam
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold py-2" id="book-file-tab" data-bs-toggle="pill" data-bs-target="#book-file-pane" type="button" role="tab" style="border-radius: 12px; font-size: 0.85rem;">
                            <i class="bi bi-image me-1"></i> Upload Image / Photo
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold py-2" id="book-manual-tab" data-bs-toggle="pill" data-bs-target="#book-manual-pane" type="button" role="tab" style="border-radius: 12px; font-size: 0.85rem;">
                            <i class="bi bi-keyboard me-1"></i> Manual / USB Wedge
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="bookScannerTabContent">
                    <!-- Tab 1: Live Camera Feed -->
                    <div class="tab-pane fade show active text-center" id="book-live-pane" role="tabpanel">
                        <div class="scanner-viewport-wrapper position-relative mx-auto rounded-4 overflow-hidden shadow-inner mb-3" style="width: 100%; min-height: 320px; max-height: 420px; background: #0f172a; border: 2px solid #22c55e; display: flex; align-items: center; justify-content: center;">
                            <div id="book-camera-reader" style="width: 100%; height: 100%; border: none;"></div>
                            <div class="scanner-laser-line" id="bookLaserLine"></div>
                            
                            <!-- Placeholder / Starting state -->
                            <div id="bookCameraPlaceholder" class="text-white p-4" style="z-index: 5;">
                                <div class="spinner-border text-success mb-3" role="status" style="width: 2.5rem; height: 2.5rem;"></div>
                                <h6 class="fw-bold mb-1">Starting Book Camera Feed...</h6>
                                <p class="text-white-50 small mb-0">Align the book barcode sticker inside the scan zone.</p>
                            </div>

                            <!-- Error display -->
                            <div id="bookCameraError" class="text-white p-4 text-center" style="display: none; z-index: 6;">
                                <i class="bi bi-exclamation-triangle-fill text-warning fs-1 mb-2 d-block"></i>
                                <h6 class="fw-bold text-white mb-2" id="bookCameraErrorText">Camera access was denied or is unavailable.</h6>
                                <button type="button" class="btn btn-success btn-sm rounded-pill fw-bold px-3" onclick="startBookCamera()">
                                    <i class="bi bi-arrow-clockwise me-1"></i> Retry Camera Access
                                </button>
                            </div>
                        </div>

                        <!-- Camera controls toolbar -->
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 px-1">
                            <div class="d-flex align-items-center gap-2">
                                <select id="bookCameraSelect" class="form-select form-select-sm rounded-pill" style="min-width: 180px; max-width: 260px; font-size: 0.78rem;">
                                    <option value="">Detecting cameras...</option>
                                </select>
                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill" onclick="switchBookCameraNext()" title="Flip / Switch Camera">
                                    <i class="bi bi-arrow-repeat"></i>
                                </button>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="stopBookCamera()">
                                    <i class="bi bi-stop-circle me-1"></i> Pause
                                </button>
                                <button type="button" class="btn btn-success btn-sm rounded-pill px-3" onclick="startBookCamera()">
                                    <i class="bi bi-play-circle me-1"></i> Resume
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 2: Upload File / Photo Scan -->
                    <div class="tab-pane fade" id="book-file-pane" role="tabpanel">
                        <div class="p-4 rounded-4 text-center border-2 border-dashed border-success" style="background: #f8fafc; border-style: dashed !important;">
                            <i class="bi bi-cloud-arrow-up text-success fs-1 mb-2 d-block"></i>
                            <h6 class="fw-bold text-dark mb-1">Upload Book Barcode Image</h6>
                            <p class="text-secondary small mb-3">Select a photo of the book cover or copy sticker to scan automatically.</p>
                            <input type="file" id="bookFileInput" class="form-control form-control-sm mx-auto" accept="image/*" style="max-width: 320px;" onchange="scanBookFile(this)">
                            <div id="bookFileStatus" class="mt-2 small text-muted"></div>
                        </div>
                    </div>

                    <!-- Tab 3: Manual / USB Scanner Input -->
                    <div class="tab-pane fade" id="book-manual-pane" role="tabpanel">
                        <div class="p-4 rounded-4 text-center" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <i class="bi bi-upc-scan text-success fs-1 mb-2 d-block"></i>
                            <h6 class="fw-bold text-dark mb-1">Handheld USB Scanner / Manual Input</h6>
                            <p class="text-secondary small mb-3">Scan with a USB barcode scanner or type the copy code (e.g. <code>BK-001-CP1</code> or ISBN).</p>
                            <div class="input-group mx-auto" style="max-width: 380px;">
                                <input type="text" id="bookManualModalInput" class="form-control font-monospace fw-bold text-center" placeholder="Waiting for barcode swipe / input..." style="height: 48px; border-radius: 10px 0 0 10px;">
                                <button type="button" class="btn btn-success fw-bold px-3" onclick="applyBookManualModalInput()">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-top p-3 bg-light d-flex justify-content-between">
                <span class="text-muted small">
                    <i class="bi bi-upc-scan text-success me-1"></i>Supports CODE_128, CODE_39, EAN_13, UPC &amp; QR
                </span>
                <button type="button" class="btn btn-sm btn-secondary fw-semibold rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
    .scanner-viewport-wrapper video {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        border-radius: 12px;
    }
    .scanner-laser-line {
        position: absolute;
        left: 6%;
        right: 6%;
        height: 3px;
        background: linear-gradient(90deg, transparent, #22c55e, transparent);
        box-shadow: 0 0 14px 3px #22c55e;
        top: 20%;
        animation: laserScan 2s ease-in-out infinite alternate;
        z-index: 10;
        pointer-events: none;
    }
    #patronLaserLine {
        background: linear-gradient(90deg, transparent, #6366f1, transparent);
        box-shadow: 0 0 14px 3px #6366f1;
    }
    @keyframes laserScan {
        0% { top: 15%; }
        100% { top: 85%; }
    }
</style>

@endsection

@section('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    let predModal = null;
    let patronScanner = null;
    let isPatronScannerActive = false;
    let bookScanner = null;
    let isBookScannerActive = false;
    let availableCameras = [];
    let currentPatronCamIndex = 0;
    let currentBookCamIndex = 0;

    // Barcode & QR Code Clean Helper (strips URLs like /verify/member/STU-2026-0011, JSON payloads, query params)
    function cleanScannedCode(rawCode) {
        if (!rawCode) return '';
        let code = String(rawCode).trim();
        // Check if JSON payload from 2D QR scanner
        if (code.startsWith('{') && code.endsWith('}')) {
            try {
                const parsed = JSON.parse(code);
                if (parsed.member_id) return parsed.member_id;
                if (parsed.user_id) return String(parsed.user_id);
                if (parsed.verify_url) return cleanScannedCode(parsed.verify_url);
                if (parsed.code) return parsed.code;
            } catch (e) {}
        }
        // Match member verify URL: /verify/member/{code}
        const verifyMatch = code.match(/verify\/member\/([^/?#]+)/i);
        if (verifyMatch && verifyMatch[1]) {
            return decodeURIComponent(verifyMatch[1]);
        }
        // Match book URL: /books/{id}
        const bookMatch = code.match(/\/books\/(\d+)/i);
        if (bookMatch && bookMatch[1]) {
            return bookMatch[1];
        }
        // Match general URLs: extract query param ?code= or trailing segment
        if (code.startsWith('http://') || code.startsWith('https://') || (code.includes('/') && !code.startsWith('{'))) {
            try {
                const url = new URL(code, window.location.origin);
                const queryCode = url.searchParams.get('code') || url.searchParams.get('member_id');
                if (queryCode) return queryCode;
                const parts = url.pathname.split('/').filter(Boolean);
                if (parts.length > 0) {
                    return decodeURIComponent(parts[parts.length - 1]);
                }
            } catch (e) {
                const parts = code.split('/').filter(Boolean);
                if (parts.length > 0) {
                    return decodeURIComponent(parts[parts.length - 1].split('?')[0].split('#')[0]);
                }
            }
        }
        return code;
    }

    // Beep sound feedback on barcode recognition
    function playScannerBeep() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = "sine";
            osc.frequency.setValueAtTime(880, ctx.currentTime); // A5 note
            gain.gain.setValueAtTime(0.15, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.15);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 0.15);
        } catch(e) {
            console.debug("Audio feedback:", e);
        }
    }

    document.addEventListener("DOMContentLoaded", () => {
        const predModalEl = document.getElementById('predictionModal');
        if (predModalEl) {
            predModal = new bootstrap.Modal(predModalEl);
        }

        // Initialize Patron Camera Modal Lifecycle
        const patronModalEl = document.getElementById('patronCameraModal');
        if (patronModalEl) {
            patronModalEl.addEventListener('shown.bs.modal', function() {
                setTimeout(() => startPatronCamera(), 100);
            });
            patronModalEl.addEventListener('hidden.bs.modal', function() {
                stopPatronCamera();
            });
        }

        // Initialize Book Camera Modal Lifecycle
        const bookModalEl = document.getElementById('bookCameraModal');
        if (bookModalEl) {
            bookModalEl.addEventListener('shown.bs.modal', function() {
                setTimeout(() => startBookCamera(), 100);
            });
            bookModalEl.addEventListener('hidden.bs.modal', function() {
                stopBookCamera();
            });
        }
    });

    // Populate camera list in dropdowns
    async function getCameraDevices() {
        if (availableCameras.length > 0) return availableCameras;
        try {
            const cameras = await Html5Qrcode.getCameras();
            if (cameras && cameras.length) {
                availableCameras = cameras;
                populateCameraSelect('patronCameraSelect', cameras);
                populateCameraSelect('bookCameraSelect', cameras);
            }
            return availableCameras;
        } catch (e) {
            console.warn("Direct getCameras query warning:", e);
            return [];
        }
    }

    function populateCameraSelect(selectId, cameras) {
        const select = document.getElementById(selectId);
        if (!select) return;
        select.innerHTML = '';
        cameras.forEach((cam, idx) => {
            const opt = document.createElement('option');
            opt.value = cam.id;
            opt.text = cam.label || `Camera ${idx + 1}`;
            select.appendChild(opt);
        });
    }

    // --- PATRON CAMERA SCANNER ---
    async function startPatronCamera(preferredCameraId = null) {
        const placeholder = document.getElementById('patronCameraPlaceholder');
        const errorBox = document.getElementById('patronCameraError');
        const select = document.getElementById('patronCameraSelect');

        if (placeholder) placeholder.style.display = 'block';
        if (errorBox) errorBox.style.display = 'none';

        if (isPatronScannerActive && patronScanner) {
            await stopPatronCamera();
        }

        if (!patronScanner) {
            patronScanner = new Html5Qrcode("patron-camera-reader", {
                experimentalFeatures: { useBarCodeDetectorIfSupported: true },
                verbose: false
            });
        }

        const cameras = await getCameraDevices();
        let cameraConfig = { facingMode: "environment" };

        if (preferredCameraId) {
            cameraConfig = { deviceId: preferredCameraId };
        } else if (cameras && cameras.length > 0) {
            let backCam = cameras.find(c => c.label.toLowerCase().includes('back') || c.label.toLowerCase().includes('rear'));
            let selectedId = backCam ? backCam.id : cameras[0].id;
            cameraConfig = { deviceId: selectedId };
            if (select) select.value = selectedId;
        }

        if (select) {
            select.onchange = function() {
                startPatronCamera(this.value);
            };
        }

        const scanConfig = {
            fps: 30,
            qrbox: function(w, h) {
                return {
                    width: Math.min(Math.floor(w * 0.85), 320),
                    height: Math.min(Math.floor(h * 0.85), 320)
                };
            },
            aspectRatio: 1.333,
            formatsToSupport: [
                Html5QrcodeSupportedFormats.QR_CODE,
                Html5QrcodeSupportedFormats.CODE_128,
                Html5QrcodeSupportedFormats.CODE_39,
                Html5QrcodeSupportedFormats.CODE_93,
                Html5QrcodeSupportedFormats.EAN_13,
                Html5QrcodeSupportedFormats.EAN_8,
                Html5QrcodeSupportedFormats.UPC_A,
                Html5QrcodeSupportedFormats.UPC_E
            ]
        };

        const onScanSuccess = (decodedText) => {
            playScannerBeep();
            const clean = cleanScannedCode(decodedText);
            const input = document.getElementById('patron_scan_input');
            if (input) {
                input.value = clean;
                executePatronLookup(clean);
            }
            const modalInstance = bootstrap.Modal.getInstance(document.getElementById('patronCameraModal'));
            if (modalInstance) modalInstance.hide();
        };

        try {
            await patronScanner.start(cameraConfig, scanConfig, onScanSuccess, () => {});
            isPatronScannerActive = true;
            if (placeholder) placeholder.style.display = 'none';
        } catch (err) {
            console.warn("Primary patron camera start failed, trying fallback mode:", err);
            try {
                // Fallback: try default camera facing
                await patronScanner.start({ facingMode: "user" }, scanConfig, onScanSuccess, () => {});
                isPatronScannerActive = true;
                if (placeholder) placeholder.style.display = 'none';
            } catch (fallbackErr) {
                console.error("All camera start attempts failed:", fallbackErr);
                if (placeholder) placeholder.style.display = 'none';
                if (errorBox) {
                    errorBox.style.display = 'block';
                    document.getElementById('patronCameraErrorText').innerText = 
                        "Camera permission denied or camera is in use by another app. You can also use the Image Upload or Manual tabs.";
                }
            }
        }
    }

    async function stopPatronCamera() {
        if (patronScanner && isPatronScannerActive) {
            try {
                await patronScanner.stop();
            } catch(e) {
                console.debug("Patron scanner stop info:", e);
            }
            isPatronScannerActive = false;
        }
    }

    function switchPatronCameraNext() {
        if (!availableCameras || availableCameras.length === 0) return;
        currentPatronCamIndex = (currentPatronCamIndex + 1) % availableCameras.length;
        const nextId = availableCameras[currentPatronCamIndex].id;
        const select = document.getElementById('patronCameraSelect');
        if (select) select.value = nextId;
        startPatronCamera(nextId);
    }

    function scanPatronFile(inputEl) {
        if (!inputEl.files || !inputEl.files[0]) return;
        const file = inputEl.files[0];
        const statusEl = document.getElementById('patronFileStatus');
        if (statusEl) statusEl.innerHTML = '<span class="text-primary"><span class="spinner-border spinner-border-sm me-1"></span>Scanning image...</span>';

        const fileScanner = new Html5Qrcode("patron-camera-reader", { verbose: false });
        fileScanner.scanFile(file, true)
            .then(decodedText => {
                playScannerBeep();
                const clean = cleanScannedCode(decodedText);
                const mainInput = document.getElementById('patron_scan_input');
                if (mainInput) {
                    mainInput.value = clean;
                    executePatronLookup(clean);
                }
                if (statusEl) statusEl.innerHTML = `<span class="text-success fw-bold"><i class="bi bi-check-circle me-1"></i>Found: ${clean}</span>`;
                setTimeout(() => {
                    const modalInstance = bootstrap.Modal.getInstance(document.getElementById('patronCameraModal'));
                    if (modalInstance) modalInstance.hide();
                }, 600);
            })
            .catch(err => {
                if (statusEl) statusEl.innerHTML = '<span class="text-danger"><i class="bi bi-x-circle me-1"></i>No QR/barcode found in this image. Please try a clearer photo.</span>';
            });
    }

    function applyPatronManualModalInput() {
        const val = document.getElementById('patronManualModalInput').value.trim();
        if (val) {
            const input = document.getElementById('patron_scan_input');
            if (input) {
                input.value = val;
                executePatronLookup(val);
            }
            const modalInstance = bootstrap.Modal.getInstance(document.getElementById('patronCameraModal'));
            if (modalInstance) modalInstance.hide();
        }
    }

    // --- BOOK CAMERA SCANNER ---
    async function startBookCamera(preferredCameraId = null) {
        const placeholder = document.getElementById('bookCameraPlaceholder');
        const errorBox = document.getElementById('bookCameraError');
        const select = document.getElementById('bookCameraSelect');

        if (placeholder) placeholder.style.display = 'block';
        if (errorBox) errorBox.style.display = 'none';

        if (isBookScannerActive && bookScanner) {
            await stopBookCamera();
        }

        if (!bookScanner) {
            bookScanner = new Html5Qrcode("book-camera-reader", {
                experimentalFeatures: { useBarCodeDetectorIfSupported: true },
                verbose: false
            });
        }

        const cameras = await getCameraDevices();
        let cameraConfig = { facingMode: "environment" };

        if (preferredCameraId) {
            cameraConfig = { deviceId: preferredCameraId };
        } else if (cameras && cameras.length > 0) {
            let backCam = cameras.find(c => c.label.toLowerCase().includes('back') || c.label.toLowerCase().includes('rear'));
            let selectedId = backCam ? backCam.id : cameras[0].id;
            cameraConfig = { deviceId: selectedId };
            if (select) select.value = selectedId;
        }

        if (select) {
            select.onchange = function() {
                startBookCamera(this.value);
            };
        }

        const scanConfig = {
            fps: 30,
            qrbox: function(w, h) {
                return {
                    width: Math.min(Math.floor(w * 0.94), 380),
                    height: Math.min(Math.floor(h * 0.65), 200)
                };
            },
            aspectRatio: 1.333,
            formatsToSupport: [
                Html5QrcodeSupportedFormats.CODE_128,
                Html5QrcodeSupportedFormats.CODE_39,
                Html5QrcodeSupportedFormats.CODE_93,
                Html5QrcodeSupportedFormats.EAN_13,
                Html5QrcodeSupportedFormats.EAN_8,
                Html5QrcodeSupportedFormats.UPC_A,
                Html5QrcodeSupportedFormats.UPC_E,
                Html5QrcodeSupportedFormats.UPC_EAN_EXTENSION,
                Html5QrcodeSupportedFormats.ITF,
                Html5QrcodeSupportedFormats.CODABAR,
                Html5QrcodeSupportedFormats.QR_CODE
            ]
        };

        const onScanSuccess = (decodedText) => {
            playScannerBeep();
            const clean = cleanScannedCode(decodedText);
            const input = document.getElementById('copy_code_input');
            if (input) {
                input.value = clean;
                executeBookBarcodeLookup(clean);
            }
            const modalInstance = bootstrap.Modal.getInstance(document.getElementById('bookCameraModal'));
            if (modalInstance) modalInstance.hide();
        };

        try {
            await bookScanner.start(cameraConfig, scanConfig, onScanSuccess, () => {});
            isBookScannerActive = true;
            if (placeholder) placeholder.style.display = 'none';
        } catch (err) {
            console.warn("Primary book camera start failed, trying fallback mode:", err);
            try {
                // Fallback: try default webcam facing
                await bookScanner.start({ facingMode: "user" }, scanConfig, onScanSuccess, () => {});
                isBookScannerActive = true;
                if (placeholder) placeholder.style.display = 'none';
            } catch (fallbackErr) {
                console.error("All book camera start attempts failed:", fallbackErr);
                if (placeholder) placeholder.style.display = 'none';
                if (errorBox) {
                    errorBox.style.display = 'block';
                    document.getElementById('bookCameraErrorText').innerText = 
                        "Camera permission denied or camera is in use by another app. You can also use the Image Upload or Manual tabs.";
                }
            }
        }
    }

    async function stopBookCamera() {
        if (bookScanner && isBookScannerActive) {
            try {
                await bookScanner.stop();
            } catch(e) {
                console.debug("Book scanner stop info:", e);
            }
            isBookScannerActive = false;
        }
    }

    function switchBookCameraNext() {
        if (!availableCameras || availableCameras.length === 0) return;
        currentBookCamIndex = (currentBookCamIndex + 1) % availableCameras.length;
        const nextId = availableCameras[currentBookCamIndex].id;
        const select = document.getElementById('bookCameraSelect');
        if (select) select.value = nextId;
        startBookCamera(nextId);
    }

    function scanBookFile(inputEl) {
        if (!inputEl.files || !inputEl.files[0]) return;
        const file = inputEl.files[0];
        const statusEl = document.getElementById('bookFileStatus');
        if (statusEl) statusEl.innerHTML = '<span class="text-success"><span class="spinner-border spinner-border-sm me-1"></span>Scanning book image...</span>';

        const fileScanner = new Html5Qrcode("book-camera-reader", { verbose: false });
        fileScanner.scanFile(file, true)
            .then(decodedText => {
                playScannerBeep();
                const clean = cleanScannedCode(decodedText);
                const mainInput = document.getElementById('copy_code_input');
                if (mainInput) {
                    mainInput.value = clean;
                    executeBookBarcodeLookup(clean);
                }
                if (statusEl) statusEl.innerHTML = `<span class="text-success fw-bold"><i class="bi bi-check-circle me-1"></i>Found: ${clean}</span>`;
                setTimeout(() => {
                    const modalInstance = bootstrap.Modal.getInstance(document.getElementById('bookCameraModal'));
                    if (modalInstance) modalInstance.hide();
                }, 600);
            })
            .catch(err => {
                if (statusEl) statusEl.innerHTML = '<span class="text-danger"><i class="bi bi-x-circle me-1"></i>No barcode found in this image. Please ensure good lighting and sharp focus.</span>';
            });
    }

    function applyBookManualModalInput() {
        const val = document.getElementById('bookManualModalInput').value.trim();
        if (val) {
            const input = document.getElementById('copy_code_input');
            if (input) {
                input.value = val;
                executeBookBarcodeLookup(val);
            }
            const modalInstance = bootstrap.Modal.getInstance(document.getElementById('bookCameraModal'));
            if (modalInstance) modalInstance.hide();
        }
    }

    function predictLateReturn(borrowingId, bookTitle) {
        document.getElementById('predictionBookTitle').innerText = bookTitle;
        document.getElementById('predictionLoader').style.display = 'block';
        document.getElementById('predictionContent').style.display = 'none';
        
        if (predModal) predModal.show();

        fetch('{{ route("circulation.predict") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ borrowing_id: borrowingId })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success && data.prediction) {
                const pred = data.prediction;
                
                document.getElementById('predictionLoader').style.display = 'none';
                document.getElementById('predictionContent').style.display = 'block';

                const risk = pred.risk_level || 'Low';
                const prob = pred.probability || 0;
                const fine = pred.expected_fine || 0;
                const model = pred.model_used || 'Random Forest Classifier';

                // Set content
                const riskEl = document.getElementById('riskLevel');
                riskEl.innerText = risk.toUpperCase();
                
                const container = document.getElementById('riskLevelContainer');
                if (risk.toLowerCase() === 'high') {
                    container.style.background = 'rgba(239, 68, 68, 0.12)';
                    container.style.borderColor = 'rgba(239, 68, 68, 0.3)';
                    riskEl.style.color = 'var(--danger)';
                } else if (risk.toLowerCase() === 'medium') {
                    container.style.background = 'rgba(245, 158, 11, 0.12)';
                    container.style.borderColor = 'rgba(245, 158, 11, 0.3)';
                    riskEl.style.color = 'var(--warning)';
                } else {
                    container.style.background = 'rgba(16, 185, 129, 0.12)';
                    container.style.borderColor = 'rgba(16, 185, 129, 0.3)';
                    riskEl.style.color = 'var(--success)';
                }

                document.getElementById('lateProbability').innerText = prob.toFixed(1) + '%';
                document.getElementById('expectedFine').innerText = 'Rs.' + fine.toFixed(2);
                document.getElementById('modelDetails').innerHTML = `Classifier: <strong>${model}</strong>.<br>Prediction parameters computed based on user active overdue states and borrowing statistics.`;
            } else {
                alert('Prediction evaluation failed.');
                if (predModal) predModal.hide();
            }
        })
        .catch(() => {
            alert('Prediction service unreachable.');
            if (predModal) predModal.hide();
        });
    }

    // Patron QR / Barcode Lookup & Duplicate Prevention for Book Issuing Console
    const patronScanInput = document.getElementById('patron_scan_input');
    const userSelect = document.getElementById('user_id');
    const patronStatusContainer = document.getElementById('patronLookupStatus');
    const patronStatusContent = document.getElementById('patronLookupStatusContent');

    const barcodeInput = document.getElementById('copy_code_input');
    const bookSelect = document.getElementById('book_id');
    const statusContainer = document.getElementById('barcodeLookupStatus');
    const statusContent = document.getElementById('barcodeLookupStatusContent');

    let currentPatronBorrowedBookIds = new Set();
    let currentPatronName = '';

    function checkDuplicateIssue() {
        const dupWarning = document.getElementById('duplicateWarningStatus');
        const dupText = document.getElementById('duplicateWarningText');
        const submitBtn = document.getElementById('issueBookSubmitBtn');

        const selectedBookId = bookSelect && bookSelect.value ? parseInt(bookSelect.value, 10) : null;

        if (selectedBookId && currentPatronBorrowedBookIds.has(selectedBookId)) {
            const selectedOpt = bookSelect.options[bookSelect.selectedIndex];
            const bookTitle = selectedOpt ? (selectedOpt.dataset.originalTitle || selectedOpt.textContent.replace('🚫 [Already Issued] ', '')) : 'this book';
            if (dupWarning && dupText) {
                dupText.innerHTML = `<span><strong>Duplicate Issue Blocked:</strong> <em>${currentPatronName || 'This patron'}</em> already has an active copy of <strong>${bookTitle}</strong> checked out. You cannot assign duplicate books to the same user.</span>`;
                dupWarning.style.display = 'block';
            }
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50');
                submitBtn.title = "Cannot issue duplicate book to this user";
            }
            return true;
        } else {
            if (dupWarning) dupWarning.style.display = 'none';
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50');
                submitBtn.title = "";
            }
            return false;
        }
    }

    function updateBookOptionsForPatron() {
        if (!bookSelect) return;
        const options = bookSelect.querySelectorAll('option');
        options.forEach(opt => {
            if (!opt.value) return;
            const bId = parseInt(opt.value, 10);
            const baseTitle = opt.dataset.originalTitle || opt.textContent.replace('🚫 [Already Issued] ', '');
            opt.dataset.originalTitle = baseTitle;

            if (currentPatronBorrowedBookIds.has(bId)) {
                opt.disabled = true;
                opt.textContent = `🚫 [Already Issued] ${baseTitle}`;
                opt.style.color = '#ef4444';
            } else {
                opt.disabled = false;
                opt.textContent = baseTitle;
                opt.style.color = '';
            }
        });
        checkDuplicateIssue();
    }

    function executePatronLookup(rawCode) {
        const code = cleanScannedCode(rawCode);
        if (!code) {
            if (patronStatusContainer) patronStatusContainer.style.display = 'none';
            currentPatronBorrowedBookIds.clear();
            currentPatronName = '';
            updateBookOptionsForPatron();
            return;
        }

        // Clean input value if it contains a URL
        if (patronScanInput && patronScanInput.value !== code && (patronScanInput.value.includes('/') || patronScanInput.value.includes('http'))) {
            patronScanInput.value = code;
        }

        fetch(`{{ route('members.barcode-lookup') }}?code=${encodeURIComponent(code)}`)
            .then(r => r.json())
            .then(data => {
                if (data && data.success && data.user) {
                    const u = data.user;
                    currentPatronName = u.name;
                    currentPatronBorrowedBookIds = new Set((u.borrowed_book_ids || []).map(id => parseInt(id, 10)));

                    if (userSelect) {
                        // Ensure option exists in dropdown
                        let existingOpt = userSelect.querySelector(`option[value="${u.id}"]`);
                        if (!existingOpt) {
                            existingOpt = document.createElement('option');
                            existingOpt.value = u.id;
                            existingOpt.textContent = `${u.name} (${u.member_id})`;
                            userSelect.appendChild(existingOpt);
                        }
                        userSelect.value = u.id;
                    }

                    updateBookOptionsForPatron();

                    if (patronStatusContainer && patronStatusContent) {
                        let statusBadge = u.is_eligible 
                            ? `<span class="badge bg-success text-white rounded-pill px-2.5 py-1"><i class="bi bi-check-circle me-1"></i>Eligible</span>`
                            : `<span class="badge bg-danger text-white rounded-pill px-2.5 py-1"><i class="bi bi-exclamation-triangle me-1"></i>Hold (${u.overdue_count} Overdue)</span>`;
                        
                        let duplicateNotice = currentPatronBorrowedBookIds.size > 0 
                            ? `<span class="badge bg-warning text-dark rounded-pill px-2.5 py-1"><i class="bi bi-book-half me-1"></i>${currentPatronBorrowedBookIds.size} Active Book(s) Held</span>` 
                            : '';

                        patronStatusContent.innerHTML = `
                            <div class="d-flex align-items-center gap-2">
                                <div style="width: 32px; height: 32px; border-radius: 50%; background: #4f46e5; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem;">
                                    ${u.name.substring(0, 1).toUpperCase()}
                                </div>
                                <div>
                                    <strong class="text-dark">${u.name}</strong> 
                                    <span class="text-muted font-monospace small">(${u.member_id})</span> • 
                                    <span class="text-secondary small">${u.department}</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="text-muted small">Active Loans: <strong>${u.active_loans}</strong></span>
                                ${duplicateNotice}
                                ${statusBadge}
                            </div>
                        `;
                        patronStatusContainer.style.display = 'block';
                    }
                } else {
                    currentPatronBorrowedBookIds.clear();
                    currentPatronName = '';
                    updateBookOptionsForPatron();

                    if (patronStatusContainer && patronStatusContent) {
                        patronStatusContent.innerHTML = `
                            <div class="text-warning">
                                <i class="bi bi-exclamation-circle me-1"></i>
                                <span>No member found matching code: <code>${code}</code></span>
                            </div>
                        `;
                        patronStatusContainer.style.display = 'block';
                    }
                }
            })
            .catch(() => {
                if (patronStatusContainer) patronStatusContainer.style.display = 'none';
            });
    }

    if (patronScanInput) {
        let patronTimer = null;
        patronScanInput.addEventListener('input', function() {
            clearTimeout(patronTimer);
            const code = this.value.trim();
            patronTimer = setTimeout(() => executePatronLookup(code), 250);
        });

        // Check if preloaded from query parameter ?patron_code=...
        const urlParams = new URLSearchParams(window.location.search);
        const patronCodeParam = urlParams.get('patron_code');
        if (patronCodeParam) {
            patronScanInput.value = patronCodeParam;
            executePatronLookup(patronCodeParam);
        }
    }

    if (userSelect) {
        userSelect.addEventListener('change', function() {
            if (this.value) {
                executePatronLookup(this.value);
            } else {
                currentPatronBorrowedBookIds.clear();
                currentPatronName = '';
                updateBookOptionsForPatron();
            }
        });
    }

    if (bookSelect) {
        bookSelect.addEventListener('change', function() {
            checkDuplicateIssue();
        });
    }

    function executeBookBarcodeLookup(rawCode) {
        const code = cleanScannedCode(rawCode);
        if (!code) {
            if (statusContainer) statusContainer.style.display = 'none';
            return;
        }

        if (barcodeInput && barcodeInput.value !== code && (barcodeInput.value.includes('/') || barcodeInput.value.includes('http'))) {
            barcodeInput.value = code;
        }

        fetch(`{{ route('books.barcode-lookup') }}?code=${encodeURIComponent(code)}`)
            .then(r => r.json())
            .then(data => {
                if (data && data.success && data.book) {
                    if (bookSelect) {
                        let existingBookOpt = bookSelect.querySelector(`option[value="${data.book.id}"]`);
                        if (!existingBookOpt) {
                            existingBookOpt = document.createElement('option');
                            existingBookOpt.value = data.book.id;
                            existingBookOpt.dataset.originalTitle = `${data.book.title} (${data.book.available_copies ?? 1} copies left)`;
                            existingBookOpt.textContent = existingBookOpt.dataset.originalTitle;
                            bookSelect.appendChild(existingBookOpt);
                        }
                        bookSelect.value = data.book.id;
                    }

                    checkDuplicateIssue();

                    if (statusContainer && statusContent) {
                        const isDup = currentPatronBorrowedBookIds.has(parseInt(data.book.id, 10));
                        const dupBadge = isDup 
                            ? `<span class="badge bg-danger text-white ms-2"><i class="bi bi-x-circle me-1"></i>Already Borrowed by ${currentPatronName || 'Patron'}</span>` 
                            : '';

                        statusContent.innerHTML = `
                            <i class="bi ${isDup ? 'bi-exclamation-triangle-fill text-danger' : 'bi-check-circle-fill text-success'}"></i>
                            <span>Matched: <strong>${data.book.title}</strong> (${data.match_type}: <code class="text-primary">${data.matched_code}</code>) • Copies Available: <strong>${data.book.available_copies}</strong></span>
                            ${dupBadge}
                        `;
                        statusContainer.style.display = 'block';
                    }
                } else {
                    if (statusContainer && statusContent) {
                        statusContent.innerHTML = `
                            <i class="bi bi-exclamation-circle text-warning"></i>
                            <span>No available book matching barcode: <code>${code}</code></span>
                        `;
                        statusContainer.style.display = 'block';
                    }
                }
            })
            .catch(() => {
                if (statusContainer) statusContainer.style.display = 'none';
            });
    }

    if (barcodeInput) {
        let lookupTimer = null;
        barcodeInput.addEventListener('input', function() {
            clearTimeout(lookupTimer);
            const code = this.value.trim();
            lookupTimer = setTimeout(() => executeBookBarcodeLookup(code), 250);
        });

        // Instant submit on Enter from barcode wedge scanner
        barcodeInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && this.value.trim().length > 0) {
                executeBookBarcodeLookup(this.value.trim());
            }
        });
    }

    // Intercept form submit to strictly enforce duplicate prevention
    const issueConsoleForm = document.querySelector('form[action*="circulation/issue"]') || document.getElementById('issueBookForm');
    if (issueConsoleForm) {
        issueConsoleForm.addEventListener('submit', function(e) {
            if (checkDuplicateIssue()) {
                e.preventDefault();
                alert(`Cannot issue book: ${currentPatronName || 'This patron'} already has an active copy of this book checked out. Duplicate book assignment is not allowed.`);
                return false;
            }
        });
    }

    // Hold Reservation Modal Trigger
    window.openHoldModal = function(reservationId, bookTitle, patronName, patronEmail, reservedDate, copies) {
        document.getElementById('holdModalReservationId').value = reservationId;
        document.getElementById('holdModalBookTitle').textContent = bookTitle;
        document.getElementById('holdModalPatron').textContent = patronName + (patronEmail ? ' (' + patronEmail + ')' : '');
        document.getElementById('holdModalDate').textContent = reservedDate;

        const copySelect = document.getElementById('holdModalCopySelect');
        copySelect.innerHTML = '';
        if (copies && copies.length > 0) {
            copies.forEach(function(copy) {
                const opt = document.createElement('option');
                opt.value = copy.id;
                opt.textContent = copy.code + ' (Available)';
                copySelect.appendChild(opt);
            });
            document.getElementById('holdModalSubmitBtn').disabled = false;
        } else {
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = 'No available copies for this book';
            copySelect.appendChild(opt);
            document.getElementById('holdModalSubmitBtn').disabled = true;
        }

        const modalEl = document.getElementById('holdReservationModal');
        const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        modalInstance.show();
    };

    // Reject Renewal Modal Trigger
    window.openRejectRenewalModal = function(borrowingId, bookTitle, patronName) {
        document.getElementById('rejectRenewalBorrowingId').value = borrowingId;
        document.getElementById('rejectRenewalBookTitle').textContent = bookTitle;
        document.getElementById('rejectRenewalPatron').textContent = patronName;
        
        const modalEl = document.getElementById('rejectRenewalModal');
        const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        modalInstance.show();
    };

    // Tab switching and URL synchronization
    document.addEventListener('DOMContentLoaded', function() {
        const tabElList = document.querySelectorAll('#pills-tab button[data-bs-toggle="pill"]');
        tabElList.forEach(function(tabTriggerEl) {
            tabTriggerEl.addEventListener('shown.bs.tab', function(event) {
                const targetId = event.target.getAttribute('data-bs-target');
                let tabName = 'loans';
                if (targetId === '#pills-renewals') tabName = 'renewals';
                if (targetId === '#pills-res') tabName = 'reservations';
                
                const url = new URL(window.location);
                url.searchParams.set('tab', tabName);
                window.history.replaceState({}, '', url);
            });
        });

        // Check hash or query param on load
        const urlParams = new URLSearchParams(window.location.search);
        const tabParam = urlParams.get('tab');
        const hash = window.location.hash;

        if (tabParam === 'reservations' || hash === '#pills-res' || hash === '#reservations') {
            const resTabBtn = document.getElementById('pills-res-tab');
            if (resTabBtn) {
                bootstrap.Tab.getOrCreateInstance(resTabBtn).show();
            }
        } else if (tabParam === 'renewals' || hash === '#pills-renewals' || hash === '#renewals') {
            const renTabBtn = document.getElementById('pills-renewals-tab');
            if (renTabBtn) {
                bootstrap.Tab.getOrCreateInstance(renTabBtn).show();
            }
        }
    });
</script>
@endsection
