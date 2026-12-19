@extends('layouts.app')
@section('title', 'Librarian Dashboard')

@section('content')
<style>
    /* Modern Dashboard Styling */
    .hero-banner {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.12) 0%, rgba(6, 214, 160, 0.08) 50%, rgba(245, 158, 11, 0.06) 100%);
        border: 1px solid rgba(99, 102, 241, 0.2);
        border-radius: 20px;
        position: relative;
        overflow: hidden;
        backdrop-filter: blur(16px);
        box-shadow: 0 10px 30px -10px rgba(99, 102, 241, 0.1);
    }
    .hero-banner::after {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 180px;
        height: 180px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.2) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .stat-card-modern {
        background: var(--bg-card, #ffffff);
        border: 1px solid var(--border-subtle, #e2e8f0);
        border-radius: 18px;
        padding: 22px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
    }
    .stat-card-modern:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 28px -6px rgba(99, 102, 241, 0.12);
        border-color: rgba(99, 102, 241, 0.3);
    }
    .stat-card-modern::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: transparent;
        transition: all 0.3s;
    }
    .stat-card-modern.blue::before { background: linear-gradient(90deg, #4f46e5, #818cf8); }
    .stat-card-modern.red::before { background: linear-gradient(90deg, #ef4444, #f87171); }
    .stat-card-modern.yellow::before { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
    .stat-card-modern.green::before { background: linear-gradient(90deg, #10b981, #34d399); }

    .stat-icon-box {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        transition: transform 0.2s;
    }
    .stat-card-modern:hover .stat-icon-box {
        transform: scale(1.08);
    }
    .box-blue { background: rgba(99, 102, 241, 0.12); color: #4f46e5; }
    .box-green { background: rgba(16, 185, 129, 0.12); color: #10b981; }
    .box-yellow { background: rgba(245, 158, 11, 0.12); color: #d97706; }
    .box-red { background: rgba(239, 68, 68, 0.12); color: #dc2626; }

    .stat-title {
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        color: var(--text-secondary, #64748b);
        margin-bottom: 4px;
    }
    .stat-number {
        font-size: 1.95rem;
        font-weight: 800;
        color: var(--text-primary, #1e293b);
        line-height: 1.1;
        letter-spacing: -0.5px;
    }

    .quick-action-btn {
        background: var(--bg-card, #ffffff);
        border: 1px solid var(--border-subtle, #e2e8f0);
        border-radius: 14px;
        padding: 12px 18px;
        font-size: 0.86rem;
        font-weight: 600;
        color: var(--text-primary, #1e293b);
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
    }
    .quick-action-btn:hover {
        background: #4f46e5;
        color: #ffffff !important;
        border-color: #4f46e5;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.25);
    }

    .table-modern-clean {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .table-modern-clean th {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--text-muted, #64748b);
        padding: 12px 16px;
        background: rgba(241, 245, 249, 0.5);
        border-bottom: 1px solid var(--border-subtle, #f1f5f9);
    }
    .table-modern-clean td {
        padding: 14px 16px;
        font-size: 0.85rem;
        color: var(--text-primary, #1e293b);
        border-bottom: 1px solid var(--border-subtle, #f1f5f9);
        vertical-align: middle;
    }
    .table-modern-clean tr:hover td {
        background: rgba(99, 102, 241, 0.02);
    }
    .table-modern-clean tr:last-child td {
        border-bottom: none;
    }
</style>


<!-- Primary Stats KPI Row -->
<div class="row g-3 mb-4">
    <!-- Active Borrowings -->
    <div class="col-xl-3 col-md-6 animate-in">
        <div class="stat-card-modern blue">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-title">Active Borrowings</div>
                    <div class="stat-number" id="stat-active-borrowings">{{ number_format($stats['active_borrowings'] ?? 0) }}</div>
                </div>
                <div class="stat-icon-box box-blue">
                    <i class="bi bi-arrow-left-right"></i>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: rgba(226, 232, 240, 0.6) !important;">
                <span class="text-secondary small">Active on Loan</span>
                <a href="{{ route('circulation.index') }}" class="small fw-semibold text-primary text-decoration-none">
                    View Circulation <i class="bi bi-chevron-right" style="font-size: 0.7rem;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Overdue Books -->
    <div class="col-xl-3 col-md-6 animate-in" style="animation-delay: 0.05s;">
        <div class="stat-card-modern red">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-title">Overdue Returns</div>
                    <div class="stat-number text-danger" id="stat-overdue-books">{{ number_format($stats['overdue_books'] ?? 0) }}</div>
                </div>
                <div class="stat-icon-box box-red">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: rgba(226, 232, 240, 0.6) !important;">
                <span class="text-secondary small">Needs Follow-Up</span>
                <a href="{{ route('admin.reports.overdue') }}" class="small fw-semibold text-danger text-decoration-none">
                    Overdue List <i class="bi bi-chevron-right" style="font-size: 0.7rem;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Pending Reservations -->
    <div class="col-xl-3 col-md-6 animate-in" style="animation-delay: 0.1s;">
        <div class="stat-card-modern yellow">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-title">Pending Reservations</div>
                    <div class="stat-number" id="stat-pending-reservations">{{ number_format($stats['pending_reservations'] ?? 0) }}</div>
                </div>
                <div class="stat-icon-box box-yellow">
                    <i class="bi bi-bookmark-check-fill"></i>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: rgba(226, 232, 240, 0.6) !important;">
                <span class="text-secondary small">Book Holds</span>
                <a href="{{ route('circulation.index', ['tab' => 'reservations']) }}" class="small fw-semibold text-warning text-dark text-decoration-none">
                    Review Holds <i class="bi bi-chevron-right" style="font-size: 0.7rem;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Unpaid Fines -->
    <div class="col-xl-3 col-md-6 animate-in" style="animation-delay: 0.15s;">
        <div class="stat-card-modern green">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-title">Unpaid Fines</div>
                    <div class="stat-number" id="stat-unpaid-fines">Rs.{{ number_format(abs($stats['total_fines_unpaid'] ?? 0), 0) }}</div>
                </div>
                <div class="stat-icon-box box-green">
                    <i class="bi bi-cash-coin"></i>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: rgba(226, 232, 240, 0.6) !important;">
                <span class="text-secondary small">Outstanding Dues</span>
                <a href="{{ route('admin.reports.fines') }}" class="small fw-semibold text-success text-decoration-none">
                    Fines Report <i class="bi bi-chevron-right" style="font-size: 0.7rem;"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Row 2: Recent Borrowings & Recent Reservations Tables -->
<div class="row g-4 mb-4">
    <!-- Recent Borrowings -->
    <div class="col-lg-6 animate-in">
        <div class="glass-card h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-dark m-0 d-flex align-items-center gap-2">
                    <i class="bi bi-arrow-left-right text-primary"></i> Active Loans &amp; Circulation
                </h6>
                <a href="{{ route('circulation.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3" style="font-size: 0.78rem;">
                    View All <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table-modern-clean">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Patron</th>
                            <th>Due Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentBorrowings as $borrow)
                        <tr>
                            <td>
                                <div class="fw-semibold text-dark text-truncate" style="max-width: 170px;" title="{{ $borrow->bookCopy->book->title ?? 'Library Book' }}">
                                    {{ $borrow->bookCopy->book->title ?? 'Library Book' }}
                                </div>
                            </td>
                            <td class="text-secondary small">{{ $borrow->user->name ?? 'User' }}</td>
                            <td class="text-muted small">{{ \Carbon\Carbon::parse($borrow->due_date)->format('M d, Y') }}</td>
                            <td>
                                @if($borrow->status === 'issued')
                                    <span class="badge bg-success-subtle text-success border rounded-pill px-2.5 py-1" style="font-size: 0.72rem;">
                                        Issued
                                    </span>
                                @elseif($borrow->status === 'overdue')
                                    <span class="badge bg-danger-subtle text-danger border rounded-pill px-2.5 py-1" style="font-size: 0.72rem;">
                                        Overdue
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border rounded-pill px-2.5 py-1" style="font-size: 0.72rem;">
                                        {{ ucfirst($borrow->status) }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-4 text-muted">No recent borrowings recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Reservations -->
    <div class="col-lg-6 animate-in" style="animation-delay: 0.1s;">
        <div class="glass-card h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-dark m-0 d-flex align-items-center gap-2">
                    <i class="bi bi-bookmark-star-fill text-warning"></i> Book Reservations &amp; Holds
                </h6>
                <a href="{{ route('circulation.index', ['tab' => 'reservations']) }}" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3" style="font-size: 0.78rem;">
                    Manage Holds <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table-modern-clean">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Patron</th>
                            <th>Expiry</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentReservations as $res)
                        <tr>
                            <td>
                                <div class="fw-semibold text-dark text-truncate" style="max-width: 170px;" title="{{ $res->book->title ?? 'Library Book' }}">
                                    {{ $res->book->title ?? 'Library Book' }}
                                </div>
                            </td>
                            <td class="text-secondary small">{{ $res->user->name ?? 'User' }}</td>
                            <td class="text-muted small">{{ $res->expiry_date ? \Carbon\Carbon::parse($res->expiry_date)->format('M d, Y') : 'N/A' }}</td>
                            <td>
                                <span class="badge bg-warning-subtle text-dark border rounded-pill px-2.5 py-1" style="font-size: 0.72rem;">
                                    {{ ucfirst($res->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-4 text-muted">No pending reservations.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: Circulation Intelligence Charts -->
<div class="row g-4 mb-4">
    <!-- Most Borrowed Books -->
    <div class="col-lg-4 animate-in">
        <div class="glass-card h-100 p-4">
            <h6 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-bar-chart-fill text-primary"></i> Most Popular Titles
            </h6>
            <div style="position: relative; height: 230px;">
                <canvas id="mostBorrowedChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Program-Wise Available Books -->
    <div class="col-lg-4 animate-in" style="animation-delay: 0.1s;">
        <div class="glass-card h-100 p-4">
            <h6 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-pie-chart-fill text-success"></i> Program-Wise Available Books
            </h6>
            <div style="position: relative; height: 230px;">
                <canvas id="programDistributionChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Needs Promotion -->
    <div class="col-lg-4 animate-in" style="animation-delay: 0.2s;">
        <div class="glass-card h-100 p-4 d-flex flex-column">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-graph-down text-warning"></i> Needs Promotion
                </h6>
                <div class="d-flex align-items-center gap-1">
                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle py-1 px-2" style="font-size: 0.72rem;">
                        <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>Low Demand
                    </span>
                    <div class="btn-group btn-group-sm ms-1" role="group">
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 active" id="btnPromoteList" onclick="togglePromotionView('list')" title="List View">
                            <i class="bi bi-list-ul"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" id="btnPromoteChart" onclick="togglePromotionView('chart')" title="Chart View">
                            <i class="bi bi-bar-chart"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- <p class="text-muted small mb-2" style="font-size: 0.75rem;">
                Books with lowest student & staff demand having idle copies ready for circulation.
            </p> -->

            <!-- List View (Default) -->
            <div id="promotionListView" style="position: relative; height: 185px; overflow-y: auto; overflow-x: hidden; padding-right: 2px;">
                @if($leastBorrowedBooks->isEmpty())
                    <div class="h-100 d-flex flex-column align-items-center justify-content-center text-muted">
                        <i class="bi bi-check-circle fs-3 text-success mb-1"></i>
                        <span class="small">All books are in active demand!</span>
                    </div>
                @else
                    <div class="d-flex flex-column gap-2">
                        @foreach($leastBorrowedBooks as $b)
                            <div class="p-2 rounded-3 border bg-white shadow-xs d-flex align-items-center justify-content-between gap-2">
                                <div class="overflow-hidden flex-grow-1">
                                    <a href="{{ route('books.show', $b->id) }}" class="text-dark fw-semibold text-decoration-none text-truncate d-block" style="font-size: 0.82rem; max-width: 220px;" title="{{ $b->title }}">
                                        {{ $b->title }}
                                    </a>
                                    <div class="d-flex align-items-center flex-wrap gap-2 mt-1 text-muted" style="font-size: 0.72rem;">
                                        @if($b->program)
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle py-0 px-1 font-monospace" style="font-size: 0.68rem;">
                                                {{ $b->program->code ?? Str::limit($b->program->name, 8) }}
                                            </span>
                                        @elseif($b->category)
                                            <span class="badge bg-secondary-subtle text-secondary py-0 px-1" style="font-size: 0.68rem;">
                                                {{ Str::limit($b->category->name, 10) }}
                                            </span>
                                        @endif
                                        <span class="text-secondary"><i class="bi bi-box-seam me-1"></i>{{ $b->available_copies ?? 0 }} idle</span>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle py-0 px-1">
                                            <i class="bi bi-clock-history me-1"></i>{{ (int)$b->borrow_count }} checkouts
                                        </span>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <a href="{{ route('books.show', $b->id) }}" class="btn btn-xs btn-outline-warning py-0 px-2 rounded-pill d-inline-flex align-items-center gap-1" style="font-size: 0.72rem;" title="View book details to promote or recommend">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Chart View -->
            <div id="promotionChartView" style="position: relative; height: 185px; display: none;">
                <canvas id="leastBorrowedChart"></canvas>
            </div>

            <div class="mt-auto pt-2 border-top d-flex align-items-center justify-content-between" style="font-size: 0.72rem;">
                <span class="text-muted"><i class="bi bi-info-circle me-1"></i>{{ $leastBorrowedBooks->count() }} books identified</span>
                <a href="#lowDemandModal" data-bs-toggle="modal" class="text-decoration-none text-primary fw-medium">
                    View All & Promote <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Low Demand Books Modal -->
<div class="modal fade" id="lowDemandModal" tabindex="-1" aria-labelledby="lowDemandModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning-subtle text-dark border-bottom">
                <h5 class="modal-title d-flex align-items-center gap-2 fw-bold" id="lowDemandModalLabel">
                    <i class="bi bi-megaphone-fill text-warning"></i> Books Needing Promotion
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-light border d-flex align-items-start gap-3 mb-4">
                    <i class="bi bi-lightbulb-fill text-warning fs-4 flex-shrink-0"></i>
                    <div class="small">
                        <strong>Promotion Strategies for Librarians:</strong>
                        <ul class="mb-0 ps-3 mt-1 text-muted">
                            <li>Highlight these titles on the <strong>Physical Featured Bookshelf</strong> near the circulation desk.</li>
                            <li>Inform department faculties and teachers to incorporate them as recommended supplementary references.</li>
                            <li>Broadcast announcements to students of the matching program via GyanKosh communications.</li>
                        </ul>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between mb-3 gap-2">
                    <div class="input-group input-group-sm" style="max-width: 300px;">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="lowDemandSearchInput" class="form-control" placeholder="Search low demand books..." onkeyup="filterLowDemandTable()">
                    </div>
                    <span class="badge bg-secondary-subtle text-dark border">{{ $leastBorrowedBooks->count() }} Books Listed</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="lowDemandTable">
                        <thead class="table-light text-uppercase small text-muted" style="font-size: 0.72rem;">
                            <tr>
                                <th>Book Title & Details</th>
                                <th>Program / Dept</th>
                                <th class="text-center">Idle Copies</th>
                                <th class="text-center">Demand History</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody style="font-size: 0.82rem;">
                            @forelse($leastBorrowedBooks as $b)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $b->title }}</div>
                                        <div class="text-muted small" style="font-size: 0.72rem;">
                                            <code>{{ $b->book_code }}</code> • {{ $b->author->name ?? 'Unknown Author' }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace">
                                            {{ $b->program->name ?? ($b->category->name ?? 'General') }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            {{ $b->available_copies ?? 0 }} copies
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if(($b->borrow_count ?? 0) == 0)
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                                <i class="bi bi-x-circle me-1"></i>0 Checkouts
                                            </span>
                                        @else
                                            <span class="badge bg-warning-subtle text-dark border border-warning-subtle">
                                                {{ $b->borrow_count }} Checkouts
                                                <span class="text-muted small">({{ $b->student_borrows ?? 0 }} stu, {{ $b->staff_borrows ?? 0 }} stf)</span>
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('books.show', $b->id) }}" class="btn btn-sm btn-outline-primary rounded-pill py-0 px-2" style="font-size: 0.75rem;">
                                            <i class="bi bi-eye"></i> View & Feature
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        No low-demand books found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light border-top">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mostBorrowedData = @json($mostBorrowedBooks);
        const leastBorrowedData = @json($leastBorrowedBooks);
        const programData = @json($booksByProgram ?? $booksByCategory ?? []);

        // 1. Most Borrowed Chart
        const ctx1 = document.getElementById('mostBorrowedChart');
        if (ctx1) {
            new Chart(ctx1.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: mostBorrowedData.map(b => b.title),
                    datasets: [{
                        label: 'Times Borrowed',
                        data: mostBorrowedData.map(b => b.borrow_count),
                        backgroundColor: '#4f46e5',
                        borderRadius: 8,
                        hoverBackgroundColor: '#4338ca'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                title: (items) => items[0].label
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(226, 232, 240, 0.6)' },
                            ticks: { stepSize: 1, color: '#64748b' }
                        },
                        x: {
                            grid: { display: false },
                            ticks: {
                                color: '#64748b',
                                callback: function(val) {
                                    let label = this.getLabelForValue(val);
                                    return label.length > 12 ? label.substr(0, 12) + '...' : label;
                                }
                            }
                        }
                    }
                }
            });
        }

        // 2. Program-Wise Available Books Chart
        const ctx2 = document.getElementById('programDistributionChart') || document.getElementById('categoryDistributionChart');
        if (ctx2 && programData.length > 0) {
            new Chart(ctx2.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: programData.map(c => c.name),
                    datasets: [{
                        data: programData.map(c => c.count),
                        backgroundColor: [
                            '#4f46e5', '#10b981', '#f59e0b', '#06b6d4', '#ec4899', '#8b5cf6', '#3b82f6', '#14b8a6', '#f97316'
                        ],
                        borderWidth: 0,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 10, font: { size: 10 }, padding: 8 }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const value = context.parsed || 0;
                                    return ` ${context.label}: ${value} available ${value === 1 ? 'book' : 'books'}`;
                                }
                            }
                        }
                    }
                }
            });
        }

        // 3. Needs Promotion Chart
        const ctx3 = document.getElementById('leastBorrowedChart');
        if (ctx3) {
            window.leastBorrowedChartInstance = new Chart(ctx3.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: leastBorrowedData.map(b => b.title),
                    datasets: [{
                        label: 'Checkouts',
                        data: leastBorrowedData.map(b => b.borrow_count),
                        backgroundColor: '#f59e0b',
                        borderRadius: 6,
                        hoverBackgroundColor: '#d97706'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                title: (items) => items[0].label,
                                label: (item) => {
                                    const b = leastBorrowedData[item.dataIndex];
                                    const copies = b?.available_copies ?? 0;
                                    return ` Checkouts: ${item.raw} (${copies} copies idle in stock)`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            suggestedMax: 3,
                            grid: { color: 'rgba(226, 232, 240, 0.6)' },
                            ticks: { stepSize: 1, color: '#64748b' }
                        },
                        x: {
                            grid: { display: false },
                            ticks: {
                                color: '#64748b',
                                callback: function(val) {
                                    let label = this.getLabelForValue(val);
                                    return label.length > 12 ? label.substr(0, 12) + '...' : label;
                                }
                            }
                        }
                    }
                }
            });
        }

        // Toggle between List and Chart view for Needs Promotion
        window.togglePromotionView = function(view) {
            const listView = document.getElementById('promotionListView');
            const chartView = document.getElementById('promotionChartView');
            const btnList = document.getElementById('btnPromoteList');
            const btnChart = document.getElementById('btnPromoteChart');

            if (view === 'chart') {
                if (listView) listView.style.display = 'none';
                if (chartView) chartView.style.display = 'block';
                if (btnList) btnList.classList.remove('active');
                if (btnChart) btnChart.classList.add('active');
                if (window.leastBorrowedChartInstance) {
                    window.leastBorrowedChartInstance.resize();
                }
            } else {
                if (listView) listView.style.display = 'block';
                if (chartView) chartView.style.display = 'none';
                if (btnList) btnList.classList.add('active');
                if (btnChart) btnChart.classList.remove('active');
            }
        };

        // Live filter for Low Demand Modal
        window.filterLowDemandTable = function() {
            const input = document.getElementById('lowDemandSearchInput');
            const filter = input ? input.value.toLowerCase() : '';
            const rows = document.querySelectorAll('#lowDemandTable tbody tr');
            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        };

        // Real-Time Database Polling (Every 8 Seconds)
        function fetchLibrarianRealtimeData() {
            fetch('{{ route("dashboard.realtime") }}')
                .then(res => res.json())
                .then(data => {
                    if (data && data.stats) {
                        const activeBorr = document.getElementById('stat-active-borrowings');
                        if (activeBorr && data.stats.active_borrowings !== undefined) {
                            activeBorr.innerText = new Intl.NumberFormat().format(data.stats.active_borrowings);
                        }

                        const overdue = document.getElementById('stat-overdue-books');
                        if (overdue && data.stats.overdue_books !== undefined) {
                            overdue.innerText = new Intl.NumberFormat().format(data.stats.overdue_books);
                        }

                        const pendingRes = document.getElementById('stat-pending-reservations');
                        if (pendingRes && data.stats.pending_reservations !== undefined) {
                            pendingRes.innerText = new Intl.NumberFormat().format(data.stats.pending_reservations);
                        }

                        const unpaidFines = document.getElementById('stat-unpaid-fines');
                        if (unpaidFines && data.stats.total_fines_unpaid !== undefined) {
                            unpaidFines.innerText = 'Rs.' + new Intl.NumberFormat().format(Math.abs(data.stats.total_fines_unpaid));
                        }
                    }
                })
                .catch(err => console.debug('Librarian polling error:', err));
        }

        setInterval(fetchLibrarianRealtimeData, 8000);
    });
</script>
@endsection
