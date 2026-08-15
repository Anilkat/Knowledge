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
                <a href="{{ route('circulation.index') }}" class="small fw-semibold text-warning text-dark text-decoration-none">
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
                <a href="{{ route('circulation.index') }}" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3" style="font-size: 0.78rem;">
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

    <!-- Category Distribution -->
    <div class="col-lg-4 animate-in" style="animation-delay: 0.1s;">
        <div class="glass-card h-100 p-4">
            <h6 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-pie-chart-fill text-success"></i> Category Breakdown
            </h6>
            <div style="position: relative; height: 230px;">
                <canvas id="categoryDistributionChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Needs Promotion -->
    <div class="col-lg-4 animate-in" style="animation-delay: 0.2s;">
        <div class="glass-card h-100 p-4">
            <h6 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-graph-down text-warning"></i> Needs Promotion
            </h6>
            <div style="position: relative; height: 230px;">
                <canvas id="leastBorrowedChart"></canvas>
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
        const categoryData = @json($booksByCategory);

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

        // 2. Category Distribution Chart
        const ctx2 = document.getElementById('categoryDistributionChart');
        if (ctx2) {
            new Chart(ctx2.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: categoryData.map(c => c.name),
                    datasets: [{
                        data: categoryData.map(c => c.count),
                        backgroundColor: [
                            '#4f46e5', '#10b981', '#f59e0b', '#06b6d4', '#ec4899', '#8b5cf6'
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
                            labels: { boxWidth: 10, font: { size: 10 } }
                        }
                    }
                }
            });
        }

        // 3. Needs Promotion Chart
        const ctx3 = document.getElementById('leastBorrowedChart');
        if (ctx3) {
            new Chart(ctx3.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: leastBorrowedData.map(b => b.title),
                    datasets: [{
                        label: 'Times Borrowed',
                        data: leastBorrowedData.map(b => b.borrow_count),
                        backgroundColor: '#f59e0b',
                        borderRadius: 8,
                        hoverBackgroundColor: '#d97706'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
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
                            unpaidFines.innerText = 'Rs.' + new Intl.NumberFormat().format(data.stats.total_fines_unpaid);
                        }
                    }
                })
                .catch(err => console.debug('Librarian polling error:', err));
        }

        setInterval(fetchLibrarianRealtimeData, 8000);
    });
</script>
@endsection
