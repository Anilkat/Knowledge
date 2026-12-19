@extends('layouts.app')

@section('page-title', 'Overdue Report')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Section -->
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <div>
            <h2 class="h4 mb-1" style="font-weight: 800; color: #0f172a;">
                <i class="bi bi-clock-history text-danger me-2"></i>Overdue Resources Report
            </h2>
            <!-- <p class="text-secondary mb-0 small">Monitor overdue library items, track unpaid fine balances, and manage borrower notifications.</p> -->
        </div>
    </div>

    <!-- Stats & Export Action (4 Cards in Same Line) -->
    <div class="row g-3 mb-4 align-items-stretch">
        <!-- Total Overdue -->
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card h-100 p-3 d-flex align-items-center justify-content-between" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 4px 14px rgba(0,0,0,0.03); transition: transform 0.2s ease, box-shadow 0.2s ease;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(239, 68, 68, 0.1); color: #ef4444; font-size: 22px; flex-shrink: 0;">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    <div>
                        <div class="text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.05em; color: #64748b;">Total Overdue</div>
                        <div class="fw-extrabold" style="font-size: 1.5rem; color: #0f172a; line-height: 1.2;">{{ $stats['total_overdue'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Unpaid Fines -->
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card h-100 p-3 d-flex align-items-center justify-content-between" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 4px 14px rgba(0,0,0,0.03); transition: transform 0.2s ease, box-shadow 0.2s ease;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(234, 179, 8, 0.12); color: #d97706; font-size: 22px; flex-shrink: 0;">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <div>
                        <div class="text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.05em; color: #64748b;">Unpaid Fines</div>
                        <div class="fw-extrabold" style="font-size: 1.5rem; color: #0f172a; line-height: 1.2;">Rs.{{ number_format(abs($stats['total_fine_amount'] ?? 0), 0) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Members with Overdue -->
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card h-100 p-3 d-flex align-items-center justify-content-between" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 4px 14px rgba(0,0,0,0.03); transition: transform 0.2s ease, box-shadow 0.2s ease;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(37, 99, 235, 0.1); color: #2563eb; font-size: 22px; flex-shrink: 0;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="text-uppercase fw-bold" style="font-size: 0.72rem; letter-spacing: 0.05em; color: #64748b;">Members with Overdue</div>
                        <div class="fw-extrabold" style="font-size: 1.5rem; color: #0f172a; line-height: 1.2;">{{ $stats['members_with_overdue'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Export CSV Action Card -->
        <div class="col-xl-3 col-md-6">
            <div class="dashboard-card h-100 p-3 d-flex align-items-center justify-content-between" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 4px 14px rgba(0,0,0,0.03);">
                <div class="d-flex align-items-center gap-3 w-100">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(16, 185, 129, 0.1); color: #059669; font-size: 22px; flex-shrink: 0;">
                        <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="text-uppercase fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.05em; color: #64748b;">Export Report</div>
                        <a href="{{ route('admin.reports.export', ['type' => 'overdue', 'format' => 'csv']) }}" class="btn btn-sm w-100 fw-bold d-flex align-items-center justify-content-center gap-2" style="background: #0f172a; color: #ffffff; border-radius: 10px; padding: 7px 12px; font-size: 0.82rem; transition: all 0.2s ease;">
                            <i class="bi bi-download"></i> Export CSV
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Overdue Table Card -->
    <div class="card border-0 p-4" style="background: #ffffff; border-radius: 18px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid #e2e8f0;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="border-color: #f1f5f9;">
                <thead>
                    <tr style="border-bottom: 2px solid #e2e8f0;">
                        <th style="color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700; padding-bottom: 12px;">Member</th>
                        <th style="color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700; padding-bottom: 12px;">Book</th>
                        <th style="color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700; padding-bottom: 12px;">Due Date</th>
                        <th style="color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700; padding-bottom: 12px;">Days Overdue</th>
                        <th style="color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700; padding-bottom: 12px;">Notification Status</th>
                        <th style="color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700; padding-bottom: 12px;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($overdueBooks as $ob)
                    @php
                        $daysOverdue = $ob->due_date ? (int) \Carbon\Carbon::parse($ob->due_date)->startOfDay()->diffInDays(\Carbon\Carbon::today()) : 0;
                        $notif = \Illuminate\Support\Facades\DB::table('notifications')
                            ->where('notifiable_type', 'App\Models\User')
                            ->where('notifiable_id', $ob->user_id)
                            ->where('data', 'like', "%\"borrowing_id\":{$ob->id}%")
                            ->latest('created_at')
                            ->first();

                        $notifData = $notif ? json_decode($notif->data, true) : null;
                        $userPhone = $ob->user?->phone ?? $ob->user?->student?->phone ?? $ob->user?->faculty?->phone ?? null;
                        $bookTitle = $ob->book?->title ?? 'Borrowed Book';
                        $waMessage = "URGENT NOTICE: Your borrowed book '{$bookTitle}' was due on " . ($ob->due_date?->format('M d, Y') ?? '') . " and is now OVERDUE by {$daysOverdue} day(s). Please return or renew it immediately.";
                        $waLink = $notifData['whatsapp_link'] ?? \App\Services\WhatsAppService::generateLink($userPhone, $waMessage);
                    @endphp
                    <tr>
                        <td class="py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px; font-size: 0.9rem; flex-shrink: 0; background: rgba(37, 99, 235, 0.1); color: #2563eb;">
                                    {{ strtoupper(substr($ob->user?->name ?? 'M', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold" style="color: #0f172a; font-size: 0.9rem;">{{ $ob->user?->name ?? '—' }}</div>
                                    <div style="font-size:0.75rem;color:#64748b;">{{ $ob->user?->email ?? '' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-book text-secondary" style="font-size: 1.1rem;"></i>
                                <span class="fw-semibold" style="color: #1e293b; font-size: 0.88rem;">{{ $ob->book?->title ?? '—' }}</span>
                            </div>
                        </td>
                        <td class="py-3">
                            <span class="badge" style="background: #f1f5f9; color: #475569; font-weight: 600; padding: 6px 12px; border-radius: 8px; font-size: 0.82rem;">
                                <i class="bi bi-calendar-event me-1"></i>{{ $ob->due_date?->format('M d, Y') }}
                            </span>
                        </td>
                        <td class="py-3">
                            <span class="badge" style="background: rgba(239, 68, 68, 0.12); color: #dc2626; font-weight: 700; border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 20px; padding: 6px 14px; font-size: 0.82rem;">
                                <i class="bi bi-hourglass-split me-1"></i>{{ $daysOverdue }} days
                            </span>
                        </td>
                        <td class="py-3">
                            @if($notif)
                                <span class="badge" style="background: rgba(16, 185, 129, 0.12); color: #059669; font-weight: 700; border: 1px solid rgba(16, 185, 129, 0.2); border-radius: 20px; padding: 6px 14px; font-size: 0.8rem;">
                                    <i class="bi bi-check-circle-fill me-1"></i> Notification Sent ({{ \Carbon\Carbon::parse($notif->created_at)->diffForHumans() }})
                                </span>
                            @else
                                <span class="badge" style="background: rgba(245, 158, 11, 0.12); color: #d97706; font-weight: 700; border: 1px solid rgba(245, 158, 11, 0.2); border-radius: 20px; padding: 6px 14px; font-size: 0.8rem;">
                                    <i class="bi bi-exclamation-circle-fill me-1"></i> Notification Pending
                                </span>
                            @endif
                        </td>
                        <td class="py-3 text-end">
                            <div class="d-flex align-items-center justify-content-end gap-2">
                                <form action="{{ route('admin.reports.overdue.notify', $ob->id) }}" method="POST" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary fw-bold" style="border-radius:8px;font-size:0.78rem;padding:5px 12px;">
                                        <i class="bi bi-send-fill me-1"></i> Send Notice
                                    </button>
                                </form>
                                @if($waLink)
                                    <a href="{{ $waLink }}" target="_blank" class="btn btn-sm text-white fw-bold" style="background:#25D366;border-radius:8px;font-size:0.78rem;padding:5px 12px;" title="Send WhatsApp Reminder">
                                        <i class="bi bi-whatsapp"></i> WhatsApp
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center justify-content-center">
                                <i class="bi bi-check-circle-fill text-success mb-2" style="font-size: 2.5rem;"></i>
                                <h6 class="fw-bold text-dark mb-1">No Overdue Books Found</h6>
                                <p class="text-secondary small mb-0">All borrowed resources are returned or within their due dates!</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="py-3 px-3" style="border-top: 1px solid #e2e8f0; background: #f8fafc;">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                <div class="text-secondary small font-monospace">
                                    Showing <span class="fw-bold text-dark">{{ $overdueBooks->firstItem() ?? 0 }}</span> to <span class="fw-bold text-dark">{{ $overdueBooks->lastItem() ?? 0 }}</span> of <span class="fw-bold text-dark">{{ $overdueBooks->total() }}</span> overdue entries
                                </div>
                                <div>
                                    {{ $overdueBooks->links('pagination::bootstrap-5') }}
                                </div>
                            </div>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
