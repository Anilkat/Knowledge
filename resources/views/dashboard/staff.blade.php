@extends('layouts.app')
@section('title', 'Staff Dashboard')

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

<!-- Hero Header & Welcome Banner -->
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="hero-banner p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <!-- @php
                            $hour = now()->hour;
                            $greeting = $hour < 12 ? 'Good Morning' : ($hour < 18 ? 'Good Afternoon' : 'Good Evening');
                        @endphp -->
                        <!-- <span class="badge bg-primary-subtle text-primary border rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                            <i class="bi bi-briefcase me-1"></i>Faculty &amp; Staff Profile
                        </span> -->
                    </div>
                    <h2 class="h3 fw-bold mb-1" style="color: var(--text-primary);"> {{ Auth::user()->name }} </h2>
                    <p class="text-secondary mb-0 small">
                        {{ Auth::user()->faculty ? Auth::user()->faculty->designation . ' • ' . Auth::user()->faculty->department : (Auth::user()->staff ? Auth::user()->staff->role : 'Faculty Member') }}
                    </p>
                </div>
                <div class="d-flex gap-2 flex-wrap align-items-center">
                    <button class="quick-action-btn" data-bs-toggle="modal" data-bs-target="#libraryCardModal">
                        <i class="bi bi-qr-code text-primary"></i> Digital Library Pass &amp; QR
                    </button>
                    <!-- <a href="{{ route('books.index') }}" class="btn-primary-glow" style="text-decoration:none; display:inline-flex; align-items:center; gap:8px; border-radius:14px; padding: 12px 20px;">
                        <i class="bi bi-search"></i> Search Catalog
                    </a> -->
                    <!-- <a href="{{ route('chatbot.index') }}" class="quick-action-btn">
                        <i class="bi bi-robot text-primary"></i> Ask Library AI
                    </a> -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Counters -->
<div class="row g-3 mb-4">
    <!-- Active Book Loans -->
    <div class="col-lg-4 col-md-6 animate-in">
        <div class="stat-card-modern blue">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-title">Active Book Loans</div>
                    <div class="stat-number" id="stat-staff-active-loans">{{ number_format($activeLoans->count()) }}</div>
                </div>
                <div class="stat-icon-box box-blue">
                    <i class="bi bi-journal-check"></i>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: rgba(226, 232, 240, 0.6) !important;">
                <span class="text-secondary small">Currently in Possession</span>
                <a href="{{ route('books.index') }}" class="small fw-semibold text-primary text-decoration-none">
                    Browse Books <i class="bi bi-chevron-right" style="font-size: 0.7rem;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Overdue Materials -->
    <div class="col-lg-4 col-md-6 animate-in" style="animation-delay: 0.05s;">
        <div class="stat-card-modern red">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-title">Overdue Materials</div>
                    <div class="stat-number text-danger" id="stat-staff-overdue-loans">{{ number_format($overdueLoans->count()) }}</div>
                </div>
                <div class="stat-icon-box box-red">
                    <i class="bi bi-calendar-x-fill"></i>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: rgba(226, 232, 240, 0.6) !important;">
                <span class="text-secondary small">Past Return Date</span>
                @if($overdueLoans->count() > 0)
                    <span class="badge bg-danger-subtle text-danger border" style="font-size: 0.72rem;">Needs Renewal</span>
                @else
                    <span class="text-success small fw-semibold"><i class="bi bi-check-circle me-1"></i>All Clear</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Outstanding Fines -->
    <div class="col-lg-4 col-md-12 animate-in" style="animation-delay: 0.1s;">
        <div class="stat-card-modern green">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-title">Outstanding Fines</div>
                    <div class="stat-number" id="stat-staff-unpaid-fines">Rs.{{ number_format(abs($unpaidFines), 2) }}</div>
                </div>
                <div class="stat-icon-box box-green">
                    <i class="bi bi-cash-coin"></i>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: rgba(226, 232, 240, 0.6) !important;">
                <span class="text-secondary small">Pending Fine Balance</span>
                <span class="small fw-semibold text-success text-decoration-none">
                    Library Accounts
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Main Section: Recommendations & Reading Analytics -->
<div class="row g-4 mb-4">
    <!-- AI Recommended Books -->
    <div class="col-xl-6 col-lg-12 animate-in">
        <div class="glass-card h-100 p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold text-dark m-0 d-flex align-items-center gap-2">
                    <i class="bi bi-stars text-primary"></i> Book Recommendations
                </h6>
                <span class="badge bg-primary-subtle text-primary border rounded-pill" style="font-size: 0.72rem;">
                    <i class="bi bi-mortarboard-fill me-1"></i>{{ \App\Support\AcademicProgramManager::getStudentProgram(Auth::user()) }}
                </span>
            </div>

            <div class="d-flex flex-column gap-2" id="recommended-books-container">
                @if($recommendedBooks && count($recommendedBooks) > 0)
                    @foreach($recommendedBooks as $rec)
                        <div class="p-3 rounded-3" style="background: rgba(241, 245, 249, 0.5); border: 1px solid rgba(226, 232, 240, 0.7); transition: all 0.2s;">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <h6 class="mb-1 fw-bold" style="font-size: 0.9rem;">
                                        <a href="{{ route('books.show', $rec['book_id']) }}" class="text-dark text-decoration-none hover-primary">
                                            {{ $rec['title'] }}
                                        </a>
                                    </h6>
                                    <p class="text-secondary mb-1 small">by {{ $rec['author'] }}</p>
                                    <small class="text-muted d-block" style="font-size: 0.74rem;">
                                        <i class="bi bi-info-circle-fill text-primary me-1"></i>{{ $rec['explanation'] }}
                                    </small>
                                </div>
                                <span class="badge bg-success-subtle text-success border rounded-pill font-monospace" style="font-size: 0.72rem;">
                                    {{ $rec['score'] }}% Match
                                </span>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-book-half mb-2" style="font-size: 1.8rem; color: #94a3b8;"></i>
                        <p class="mb-2 small">Explore the library catalog for {{ \App\Support\AcademicProgramManager::getStudentProgram(Auth::user()) }}.</p>
                        <a href="{{ route('books.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3" style="font-size: 0.78rem;">
                            Browse Catalog
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Reading Analytics -->
    <div class="col-xl-6 col-lg-12 animate-in" style="animation-delay: 0.1s;">
        <div class="glass-card h-100 p-4 d-flex flex-column">
            <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-pie-chart-fill text-success"></i> Subject Reading Breakdown
            </h6>
            @if($readingAnalytics->isNotEmpty())
                <div class="flex-grow-1 d-flex flex-column align-items-center justify-content-center my-auto py-3" style="min-height: 250px; width: 100%;">
                    <div style="position: relative; height: 240px; width: 100%; max-width: 320px;">
                        <canvas id="readingChart"></canvas>
                    </div>
                </div>
            @else
                <div class="flex-grow-1 d-flex flex-column align-items-center justify-content-center text-center py-5 my-auto">
                    <i class="bi bi-journal-text mb-2" style="font-size: 2.2rem; color: #94a3b8;"></i>
                    <p class="text-muted mb-0 small">Subject distribution charts will appear as you borrow catalog materials.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Active & Borrowing History -->
<div class="row g-4 mb-4">
    <div class="col-12 animate-in">
        <div class="glass-card h-100 p-4">
            <h6 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-clock-history text-primary"></i> My Book Circulation History
            </h6>
            
            <div class="table-responsive">
                <table class="table-modern-clean">
                    <thead>
                        <tr>
                            <th>Book Title</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($borrowings as $borrow)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $borrow->bookCopy->book->title ?? 'Library Book' }}</div>
                                    <small class="text-muted font-monospace" style="font-size: 0.72rem;">Barcode: {{ $borrow->bookCopy->copy_code }}</small>
                                </td>
                                <td class="text-secondary small">{{ \Carbon\Carbon::parse($borrow->issue_date)->format('M d, Y') }}</td>
                                <td class="text-secondary small">{{ \Carbon\Carbon::parse($borrow->due_date)->format('M d, Y') }}</td>
                                <td>
                                    @if($borrow->status === 'issued')
                                        <span class="badge bg-success-subtle text-success border rounded-pill px-2.5 py-1" style="font-size: 0.72rem;">Issued</span>
                                    @elseif($borrow->status === 'overdue')
                                        <span class="badge bg-danger-subtle text-danger border rounded-pill px-2.5 py-1" style="font-size: 0.72rem;">Overdue</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary border rounded-pill px-2.5 py-1" style="font-size: 0.72rem;">{{ ucfirst($borrow->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($borrow->status === 'issued')
                                        @if($borrow->renewal_status === 'pending')
                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2.5 py-1 d-inline-flex align-items-center gap-1" style="font-size: 0.72rem;" title="Renewal request has been submitted to the librarian and is pending approval">
                                                <i class="bi bi-hourglass-split"></i> Renewal Pending
                                            </span>
                                        @elseif(($borrow->renewal_count ?? 0) < 1)
                                            <form method="POST" action="{{ route('circulation.renew.request') }}" style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="borrowing_id" value="{{ $borrow->id }}">
                                                <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1" style="font-size: 0.75rem;" title="Request renewal from librarian (0/1 used)">
                                                    <i class="bi bi-arrow-repeat"></i> Renew ({{ $borrow->renewal_count ?? 0 }}/1)
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary border rounded-pill px-2.5 py-1" style="font-size: 0.72rem;" title="Maximum renewals reached (1/1 allowed)">
                                                <i class="bi bi-slash-circle me-1"></i>Max Renewed (1/1)
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-journal-x mb-2 d-block" style="font-size: 1.8rem;"></i>
                                    No library borrowing records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Digital Library ID Card Modal -->
<x-digital-library-card :user="Auth::user()" />

@endsection

@section('scripts')
@if($readingAnalytics->isNotEmpty())
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('readingChart');
        if (ctx) {
            new Chart(ctx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($readingAnalytics->pluck('name')) !!},
                    datasets: [{
                        data: {!! json_encode($readingAnalytics->pluck('count')) !!},
                        backgroundColor: ['#4f46e5', '#10b981', '#f59e0b', '#06b6d4', '#ec4899', '#8b5cf6'],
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
                            labels: { boxWidth: 10, font: { size: 11 } }
                        }
                    }
                }
            });
        }
    });
</script>
@endif
@endsection
