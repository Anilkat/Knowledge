@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<!-- Page Header -->
<!-- <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 style="font-weight: 700; color: #f1f5f9; margin: 0;">Admin Dashboard</h1>
        <p style="color: #94a3b8; margin: 5px 0 0 0;">Welcome back! Here's your library overview.</p>
    </div>
</div> -->

<!-- Stats Row (9 Cards) -->
<div class="row g-4 mb-4">
    <!-- Total Users -->
    <div class="col-lg-3 col-md-6 animate-in">
        <div class="glass-card stat-card primary">
            <div class="card-body">
                <div class="stat-icon primary"><i class="bi bi-people"></i></div>
                <div class="stat-value">{{ number_format($stats['total_users']) }}</div>
                <div class="stat-label">Total Users</div>
                <div style="font-size: 0.85rem; color: #cbd5e1; margin-top: 5px;">
                    <i class="bi bi-person-badge"></i> Registrations
                </div>
            </div>
        </div>
    </div>
    
    <!-- Total Documents -->
    <div class="col-lg-3 col-md-6 animate-in">
        <div class="glass-card stat-card info">
            <div class="card-body">
                <div class="stat-icon info"><i class="bi bi-journal-richtext"></i></div>
                <div class="stat-value">{{ number_format($stats['total_documents']) }}</div>
                <div class="stat-label">Total Documents</div>
                <div style="font-size: 0.85rem; color: #cbd5e1; margin-top: 5px;">
                    Books + Papers
                </div>
            </div>
        </div>
    </div>

    <!-- Total Research Papers -->
    <div class="col-lg-3 col-md-6 animate-in">
        <div class="glass-card stat-card primary">
            <div class="card-body">
                <div class="stat-icon primary"><i class="bi bi-file-earmark-text"></i></div>
                <div class="stat-value">{{ number_format($stats['total_research_papers']) }}</div>
                <div class="stat-label">Total Research Papers</div>
                <div style="font-size: 0.85rem; color: #cbd5e1; margin-top: 5px;">
                    <i class="bi bi-mortarboard"></i> Academic Repository
                </div>
            </div>
        </div>
    </div>

    <!-- Total Departments -->
    <div class="col-lg-3 col-md-6 animate-in">
        <div class="glass-card stat-card accent">
            <div class="card-body">
                <div class="stat-icon accent"><i class="bi bi-building"></i></div>
                <div class="stat-value">{{ $stats['total_departments'] }}</div>
                <div class="stat-label">Total Departments</div>
                <div style="font-size: 0.85rem; color: #cbd5e1; margin-top: 5px;">
                    <i class="bi bi-tags"></i> Academic Areas
                </div>
            </div>
        </div>
    </div>

    <!-- Total Downloads -->
    <div class="col-lg-3 col-md-6 animate-in">
        <div class="glass-card stat-card info">
            <div class="card-body">
                <div class="stat-icon info"><i class="bi bi-download"></i></div>
                <div class="stat-value">{{ number_format($stats['total_downloads']) }}</div>
                <div class="stat-label">Total Downloads</div>
                <div style="font-size: 0.85rem; color: #cbd5e1; margin-top: 5px;">
                    <i class="bi bi-graph-up-arrow"></i> PDF Downloads
                </div>
            </div>
        </div>
    </div>

    <!-- Active Users Today -->
    <div class="col-lg-3 col-md-6 animate-in">
        <div class="glass-card stat-card accent">
            <div class="card-body">
                <div class="stat-icon accent"><i class="bi bi-person-check"></i></div>
                <div class="stat-value">{{ $stats['active_users_today'] }}</div>
                <div class="stat-label">Active Users Today</div>
                <div style="font-size: 0.85rem; color: #cbd5e1; margin-top: 5px;">
                    <i class="bi bi-activity"></i> Today's Activity
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Approvals -->
    <div class="col-lg-3 col-md-6 animate-in">
        <div class="glass-card stat-card {{ $stats['pending_approvals'] > 0 ? 'warning' : 'accent' }}">
            <div class="card-body">
                <div class="stat-icon {{ $stats['pending_approvals'] > 0 ? 'warning' : 'accent' }}"><i class="bi bi-hourglass-split"></i></div>
                <div class="stat-value">{{ $stats['pending_approvals'] }}</div>
                <div class="stat-label">Pending Approvals</div>
                <div style="font-size: 0.85rem; color: #cbd5e1; margin-top: 5px;">
                    @if($stats['pending_approvals'] > 0)
                        <span style="color: #fbbf24; font-weight: 600;"><i class="bi bi-exclamation-triangle"></i> Review Pending</span>
                    @else
                        <i class="bi bi-check-circle"></i> Clean Slate
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- AI Chatbot Usage -->
    <div class="col-lg-3 col-md-6 animate-in">
        <div class="glass-card stat-card primary">
            <div class="card-body">
                <div class="stat-icon primary"><i class="bi bi-robot"></i></div>
                <div class="stat-value">{{ number_format($stats['ai_chatbot_usage']) }}</div>
                <div class="stat-label">AI Chatbot Usage</div>
                <div style="font-size: 0.85rem; color: #cbd5e1; margin-top: 5px;">
                    Total Queries
                </div>
            </div>
        </div>
    </div>

    <!-- Storage Usage
    <div class="col-lg-12 col-md-12 animate-in">
        <div class="glass-card stat-card info" style="border-left: 4px solid var(--info);">
            <div class="card-body">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div class="stat-icon info" style="margin-bottom: 0;"><i class="bi bi-hdd"></i></div>
                        <div>
                            <div class="stat-label" style="margin-top: 0;">Storage Usage</div>
                            <div class="stat-value" style="font-size: 1.5rem; margin: 5px 0;">{{ $stats['storage_used'] }} GB / {{ $stats['storage_total'] }} GB</div>
                        </div>
                    </div>
                    @php
                        $used = floatval($stats['storage_used']);
                        $total = floatval($stats['storage_total']);
                        $percent = $total > 0 ? ($used / $total) * 100 : 0;
                    @endphp
                    <div style="flex: 1; max-width: 600px; min-width: 250px; margin-left: 20px;">
                        <div class="d-flex justify-content-between" style="font-size: 0.85rem; color: #cbd5e1; margin-bottom: 5px;">
                            <span>Disk Space Utilized</span>
                            <span>{{ number_format($percent, 1) }}%</span>
                        </div>
                        <div style="width: 100%; height: 8px; background-color: rgba(148, 163, 184, 0.2); border-radius: 4px; overflow: hidden;">
                            <div style="width: {{ $percent }}%; height: 100%; background: linear-gradient(90deg, #6366f1, #06d6a0);"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->

<!-- Row 1: Monthly Upload Trends + Quick Actions -->
<div class="row g-4 mb-4">
    <!-- Monthly Upload Trends -->
    <div class="col-lg-8 animate-in">
        <div class="glass-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 style="font-weight: 700; margin: 0;"><i class="bi bi-cloud-arrow-up"></i> Monthly Upload Trends</h5>
                    <span style="font-size: 0.85rem; color: #94a3b8;">Books Uploaded vs Books Returned (Last 12 Months)</span>
                </div>
                <div style="position: relative; height: 300px; width: 100%;">
                    <canvas id="monthlyUploadChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Pending Approvals Alert -->
    <div class="col-lg-4 animate-in">
        <div class="glass-card">
            <div class="card-body">
                <h5 style="font-weight: 700; margin-bottom: 15px;"><i class="bi bi-lightning"></i> Quick Actions</h5>
                <div class="d-grid gap-2">
                    <a href="{{ route('circulation.index') }}" class="btn btn-outline-primary btn-sm" style="padding: 10px;">
                        <i class="bi bi-arrow-left-right"></i> Issue/Return Book
                    </a>
                    <a href="{{ route('books.create') }}" class="btn btn-outline-accent btn-sm" style="padding: 10px;">
                        <i class="bi bi-plus-lg"></i> Add New Book
                    </a>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-outline-warning btn-sm" style="padding: 10px;">
                        <i class="bi bi-person-plus"></i> Add Member
                    </a>
                    <a href="{{ route('admin.reports.issues') }}" class="btn btn-outline-info btn-sm" style="padding: 10px;">
                        <i class="bi bi-file-earmark-pdf"></i> Generate Report
                    </a>
                </div>
            </div>
        </div>

        @if ($stats['pending_approvals'] > 0)
            <div class="glass-card" style="border-left: 4px solid #fbbf24; margin-top: 15px;">
                <div class="card-body">
                    <h5 style="font-weight: 700; margin-bottom: 15px; color: #fbbf24;"><i class="bi bi-hourglass-split"></i> Pending Approvals</h5>
                    <p style="color: #cbd5e1; margin-bottom: 15px; font-size: 0.9rem;">
                        <strong style="font-size: 1.4rem; color: #fbbf24;">{{ $stats['pending_approvals'] }}</strong> user{{ $stats['pending_approvals'] !== 1 ? 's' : '' }} awaiting approval
                    </p>
                    <a href="{{ route('admin.users.pending') }}" class="btn btn-warning btn-sm w-100">
                        <i class="bi bi-person-check"></i> Review Users
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Row 2: Department-wise Resources + User Registrations + Search Analytics -->
<div class="row g-4 mb-4">
    <!-- Department-wise Resources -->
    <div class="col-lg-4 animate-in">
        <div class="glass-card">
            <div class="card-body">
                <h5 style="font-weight: 700; margin-bottom: 3px;"><i class="bi bi-pie-chart"></i> Department Resources</h5>
                <p style="font-size: 0.85rem; color: #94a3b8; margin-bottom: 15px;">Distribution by Department</p>
                <div style="position: relative; height: 260px; width: 100%;">
                    <canvas id="departmentChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- User Registration Trends -->
    <div class="col-lg-4 animate-in">
        <div class="glass-card">
            <div class="card-body">
                <h5 style="font-weight: 700; margin-bottom: 3px;"><i class="bi bi-person-plus"></i> Registration Trends</h5>
                <p style="font-size: 0.85rem; color: #94a3b8; margin-bottom: 15px;">New Signups (Last 12 Months)</p>
                <div style="position: relative; height: 260px; width: 100%;">
                    <canvas id="registrationChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Analytics -->
    <div class="col-lg-4 animate-in">
        <div class="glass-card">
            <div class="card-body">
                <h5 style="font-weight: 700; margin-bottom: 3px;"><i class="bi bi-search"></i> Search Analytics</h5>
                <p style="font-size: 0.85rem; color: #94a3b8; margin-bottom: 15px;">Top 10 Popular Queries</p>
                <div style="position: relative; height: 260px; width: 100%;">
                    <canvas id="searchChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: Most Accessed Documents -->
<div class="row g-4 mb-4">
    <div class="col-lg-12 animate-in">
        <div class="glass-card">
            <div class="card-body">
                <h5 style="font-weight: 700; margin-bottom: 3px;"><i class="bi bi-graph-up-arrow"></i> Most Accessed Documents</h5>
                <p style="font-size: 0.85rem; color: #94a3b8; margin-bottom: 20px;">Top 5 Books (Borrows) vs Top 5 Research Papers (Views + Downloads)</p>
                <div style="position: relative; height: 320px; width: 100%;">
                    <canvas id="accessedDocsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Member Activity Heatmap -->
<div class="row g-4 mb-4">
    <div class="col-lg-12 animate-in">
        <div class="glass-card">
            <div class="card-body">
                <h5 style="font-weight: 700; margin-bottom: 20px;"><i class="bi bi-calendar-week"></i> Member Activity Heatmap</h5>
                <div style="overflow-x: auto;">
                    <div style="min-width: 1000px;">
                        <div style="display: grid; grid-template-columns: 100px repeat(24, 1fr); gap: 4px; margin-bottom: 10px;">
                            <div style="text-align: center; font-weight: 700; color: #94a3b8; font-size: 0.8rem;">Day</div>
                            @for ($h = 0; $h < 24; $h++)
                                <div style="text-align: center; font-weight: 700; color: #94a3b8; font-size: 0.8rem;">
                                    {{ str_pad($h, 2, '0', STR_PAD_LEFT) }}:00
                                </div>
                            @endfor
                        </div>
                        @foreach ($dayNames as $dayIndex => $dayName)
                            <div style="display: grid; grid-template-columns: 100px repeat(24, 1fr); gap: 4px; margin-bottom: 8px; align-items: center;">
                                <div style="text-align: center; font-weight: 600; color: #cbd5e1; font-size: 0.85rem;">
                                    {{ substr($dayName, 0, 3) }}
                                </div>
                                @foreach ($hourRange as $hour)
                                    @php
                                        $activity = $weeklyActivity[$dayIndex + 1][$hour] ?? 0;
                                        $intensity = min($activity / 5, 1);
                                        $bgColor = $intensity > 0 ? 'rgba(99, 102, 241, ' . (0.2 + $intensity * 0.8) . ')' : 'rgba(148, 163, 184, 0.1)';
                                    @endphp
                                    <div style="
                                        background-color: {{ $bgColor }};
                                        border-radius: 4px;
                                        height: 25px;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        font-size: 0.75rem;
                                        color: #cbd5e1;
                                        cursor: pointer;
                                        border: 1px solid rgba(148, 163, 184, 0.2);
                                    " title="{{ $dayName }} - {{ str_pad($hour, 2, '0', STR_PAD_LEFT) }}:00 - {{ $activity }} activities">
                                        {{ $activity > 0 ? $activity : '' }}
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions -->
<div class="row g-4 mb-4">
    <div class="col-lg-12 animate-in">
        <div class="glass-card">
            <div class="card-body">
                <h5 style="font-weight: 700; margin-bottom: 20px;"><i class="bi bi-clock-history"></i> Recent Transactions (Last 10)</h5>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 2px solid rgba(148, 163, 184, 0.2);">
                                <th style="padding: 12px; text-align: left; color: #64748b; font-weight: 600; font-size: 0.85rem;">Issue Code</th>
                                <th style="padding: 12px; text-align: left; color: #64748b; font-weight: 600; font-size: 0.85rem;">Book Title</th>
                                <th style="padding: 12px; text-align: left; color: #64748b; font-weight: 600; font-size: 0.85rem;">Member</th>
                                <th style="padding: 12px; text-align: left; color: #64748b; font-weight: 600; font-size: 0.85rem;">Issue Date</th>
                                <th style="padding: 12px; text-align: left; color: #64748b; font-weight: 600; font-size: 0.85rem;">Due Date</th>
                                <th style="padding: 12px; text-align: center; color: #64748b; font-weight: 600; font-size: 0.85rem;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentTransactions as $transaction)
                                <tr style="border-bottom: 1px solid rgba(148, 163, 184, 0.1); hover: background-color rgba(99, 102, 241, 0.05);">
                                    <td style="padding: 12px; color: #475569; font-size: 0.85rem;">#{{ str_pad($transaction['id'], 6, '0', STR_PAD_LEFT) }}</td>
                                    <td style="padding: 12px; color: #0f172a; font-weight: 500;">{{ Str::limit($transaction['book_title'], 30) }}</td>
                                    <td style="padding: 12px; color: #475569;">{{ $transaction['member_name'] }}</td>
                                    <td style="padding: 12px; color: #475569; font-size: 0.85rem;">{{ $transaction['issue_date']->format('M d, Y') }}</td>
                                    <td style="padding: 12px; color: #475569; font-size: 0.85rem;">{{ $transaction['due_date']->format('M d, Y') }}</td>
                                    <td style="padding: 12px; text-align: center;">
                                        @if ($transaction['status'] === 'issued')
                                            <span style="
                                                display: inline-block;
                                                padding: 4px 8px;
                                                border-radius: 4px;
                                                background-color: rgba(59, 130, 246, 0.2);
                                                color: #60a5fa;
                                                font-size: 0.8rem;
                                                font-weight: 600;
                                            "><i class="bi bi-check-circle"></i> Active</span>
                                        @elseif ($transaction['status'] === 'overdue')
                                            <span style="
                                                display: inline-block;
                                                padding: 4px 8px;
                                                border-radius: 4px;
                                                background-color: rgba(239, 68, 68, 0.2);
                                                color: #f87171;
                                                font-size: 0.8rem;
                                                font-weight: 600;
                                            "><i class="bi bi-exclamation-circle"></i> Overdue</span>
                                        @else
                                            <span style="
                                                display: inline-block;
                                                padding: 4px 8px;
                                                border-radius: 4px;
                                                background-color: rgba(34, 197, 94, 0.2);
                                                color: #86efac;
                                                font-size: 0.8rem;
                                                font-weight: 600;
                                            "><i class="bi bi-check2-all"></i> Returned</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="padding: 20px; text-align: center; color: #94a3b8;">
                                        <i class="bi bi-inbox"></i> No transactions yet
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

<!-- System Health Widget -->
<div class="row g-4 mb-4">
    <div class="col-lg-12 animate-in">
        <div class="glass-card">
            <div class="card-body">
                <h5 style="font-weight: 700; margin-bottom: 20px;"><i class="bi bi-cpu"></i> System Health</h5>
                <div class="row g-4">
                    <div class="col-md-3">
                        <div style="padding: 15px; background-color: rgba(99, 102, 241, 0.1); border-radius: 8px; border-left: 4px solid #6366f1;">
                            <div style="color: #94a3b8; font-size: 0.85rem; margin-bottom: 5px;">Database Status</div>
                            <div style="color: #22c55e; font-weight: 700; font-size: 1rem;"><i class="bi bi-check-circle"></i> {{ $systemHealth['db_status'] }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div style="padding: 15px; background-color: rgba(99, 102, 241, 0.1); border-radius: 8px; border-left: 4px solid #6366f1;">
                            <div style="color: #94a3b8; font-size: 0.85rem; margin-bottom: 5px;">Storage Usage</div>
                            <div style="color: #e2e8f0; font-weight: 700; font-size: 1rem;">
                                {{ $systemHealth['storage_used'] }} GB / {{ $systemHealth['storage_total'] }} GB
                            </div>
                            <div style="width: 100%; height: 6px; background-color: rgba(148, 163, 184, 0.2); border-radius: 3px; margin-top: 8px; overflow: hidden;">
                                @php
                                    $used = floatval($systemHealth['storage_used']);
                                    $total = floatval($systemHealth['storage_total']);
                                    $percent = $total > 0 ? ($used / $total) * 100 : 0;
                                @endphp
                                <div style="width: {{ $percent }}%; height: 100%; background: linear-gradient(90deg, #6366f1, #06d6a0);"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div style="padding: 15px; background-color: rgba(99, 102, 241, 0.1); border-radius: 8px; border-left: 4px solid #6366f1;">
                            <div style="color: #94a3b8; font-size: 0.85rem; margin-bottom: 5px;">DB Backup Status</div>
                            <div style="color: #fbbf24; font-weight: 700; font-size: 0.9rem;"><i class="bi bi-clock-history"></i> {{ $systemHealth['backup_status'] }}</div>
                            <div style="color: #94a3b8; font-size: 0.8rem; margin-top: 5px;">Last: {{ $systemHealth['last_backup'] }}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div style="padding: 15px; background-color: rgba(99, 102, 241, 0.1); border-radius: 8px; border-left: 4px solid #6366f1;">
                            <div style="color: #94a3b8; font-size: 0.85rem; margin-bottom: 5px;">Last Sync</div>
                            <div style="color: #60a5fa; font-weight: 700; font-size: 0.9rem;"><i class="bi bi-arrow-repeat"></i> Just now</div>
                            <div style="color: #94a3b8; font-size: 0.8rem; margin-top: 5px;">{{ $systemHealth['last_sync'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Chart.js global options
    Chart.defaults.color = '#94a3b8';
    Chart.defaults.borderColor = 'rgba(148, 163, 184, 0.1)';
    Chart.defaults.devicePixelRatio = 1;
    
    // Delay chart initialization to ensure DOM is fully ready
    setTimeout(() => {
        // Aligned Monthly Labels helper
        const last12Months = [];
        for (let i = 11; i >= 0; i--) {
            const d = new Date();
            d.setMonth(d.getMonth() - i);
            const year = d.getFullYear();
            const month = String(d.getMonth() + 1).padStart(2, '0');
            last12Months.push(`${year}-${month}`);
        }
        
        const monthLabelsMap = {
            "01": "Jan", "02": "Feb", "03": "Mar", "04": "Apr", "05": "May", "06": "Jun",
            "07": "Jul", "08": "Aug", "09": "Sep", "10": "Oct", "11": "Nov", "12": "Dec"
        };
        const formatMonthLabel = (mStr) => {
            const parts = mStr.split('-');
            return monthLabelsMap[parts[1]] + ' ' + parts[0];
        };

        const displayLabels = last12Months.map(formatMonthLabel);

        const rawBookUploads = {!! json_encode($bookUploads) !!};
        const rawBookReturns = {!! json_encode($bookReturns) !!};
        const rawRegistrations = {!! json_encode($userRegistrationTrends) !!};

        const mapDataToMonths = (rawData) => {
            return last12Months.map(m => {
                const found = rawData.find(item => item.month === m);
                return found ? found.count : 0;
            });
        };

        const bookUploadData = mapDataToMonths(rawBookUploads);
        const bookReturnData = mapDataToMonths(rawBookReturns);
        const registrationData = mapDataToMonths(rawRegistrations);

        // Chart 1: Monthly Upload Trends Line Chart
        const monthlyUploadCtx = document.getElementById('monthlyUploadChart');
        if (monthlyUploadCtx) {
            new Chart(monthlyUploadCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: displayLabels,
                    datasets: [
                        {
                            label: 'Books Uploaded',
                            data: bookUploadData,
                            borderColor: '#6366f1',
                            backgroundColor: 'rgba(99, 102, 241, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#6366f1',
                            pointBorderColor: '#1e293b',
                            pointRadius: 4,
                            pointHoverRadius: 6
                        },
                        {
                            label: 'Books Returned',
                            data: bookReturnData,
                            borderColor: '#06d6a0',
                            backgroundColor: 'rgba(6, 214, 160, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#06d6a0',
                            pointBorderColor: '#1e293b',
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 0 },
                    plugins: {
                        legend: {
                            labels: {
                                color: '#94a3b8',
                                usePointStyle: true,
                                padding: 15,
                                font: { size: 12, weight: 600 }
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: { color: '#64748b', font: { size: 11 } },
                            grid: { color: 'rgba(255, 255, 255, 0.04)' }
                        },
                        y: {
                            ticks: { color: '#64748b', font: { size: 11 } },
                            grid: { color: 'rgba(255, 255, 255, 0.04)' },
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        // Chart 2: Department-wise Resources Doughnut Chart
        const departmentCtx = document.getElementById('departmentChart');
        if (departmentCtx) {
            const deptData = {!! json_encode($departmentResources) !!};
            const labels = deptData.map(d => d.department);
            const counts = deptData.map(d => d.count);
            const colors = ['#6366f1', '#06d6a0', '#f59e0b', '#ef4444', '#3b82f6', '#8b5cf6', '#ec4899', '#14b8a6', '#f97316', '#06b6d4'];
            
            new Chart(departmentCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: labels.length > 0 ? labels : ['No Departments'],
                    datasets: [{
                        data: counts.length > 0 ? counts : [0],
                        backgroundColor: colors.slice(0, Math.max(labels.length, 1)),
                        borderColor: '#1e293b',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 0 },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#94a3b8',
                                padding: 12,
                                font: { size: 11, weight: 600 }
                            }
                        }
                    },
                    cutout: '65%'
                }
            });
        }

        // Chart 3: User Registration Trends Bar Chart
        const registrationCtx = document.getElementById('registrationChart');
        if (registrationCtx) {
            new Chart(registrationCtx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: displayLabels,
                    datasets: [{
                        label: 'New Registrations',
                        data: registrationData,
                        backgroundColor: '#8b5cf6',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 0 },
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            ticks: { color: '#64748b', font: { size: 11 } },
                            grid: { display: false }
                        },
                        y: {
                            ticks: { color: '#64748b', font: { size: 11 } },
                            grid: { color: 'rgba(255, 255, 255, 0.04)' },
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        // Chart 4: Search Analytics Horizontal Bar Chart
        const searchCtx = document.getElementById('searchChart');
        if (searchCtx) {
            const rawSearch = {!! json_encode($searchAnalytics) !!};
            const labels = rawSearch.map(s => s.query);
            const counts = rawSearch.map(s => s.count);

            new Chart(searchCtx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: labels.length > 0 ? labels : ['No queries yet'],
                    datasets: [{
                        label: 'Search Count',
                        data: counts.length > 0 ? counts : [0],
                        backgroundColor: '#f59e0b',
                        borderRadius: 4
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 0 },
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            ticks: { color: '#64748b', font: { size: 11 } },
                            grid: { color: 'rgba(255, 255, 255, 0.04)' },
                            beginAtZero: true
                        },
                        y: {
                            ticks: { color: '#64748b', font: { size: 11 } },
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // Chart 5: Most Accessed Documents Combined Grouped Bar Chart
        const accessCtx = document.getElementById('accessedDocsChart');
        if (accessCtx) {
            const topBooksData = {!! json_encode($topBooks) !!};
            const topPapersData = {!! json_encode($topPapers) !!};

            const bookCounts = [0, 0, 0, 0, 0];
            const bookTitles = ['', '', '', '', ''];
            topBooksData.forEach((b, idx) => {
                if (idx < 5) {
                    bookCounts[idx] = b.borrow_count;
                    bookTitles[idx] = b.title;
                }
            });

            const paperCounts = [0, 0, 0, 0, 0];
            const paperTitles = ['', '', '', '', ''];
            topPapersData.forEach((p, idx) => {
                if (idx < 5) {
                    paperCounts[idx] = p.access_count;
                    paperTitles[idx] = p.title;
                }
            });

            new Chart(accessCtx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: ['Rank 1', 'Rank 2', 'Rank 3', 'Rank 4', 'Rank 5'],
                    datasets: [
                        {
                            label: 'Top Books (Borrows)',
                            data: bookCounts,
                            backgroundColor: '#6366f1',
                            borderRadius: 4,
                            titles: bookTitles
                        },
                        {
                            label: 'Top Research Papers (Accesses)',
                            data: paperCounts,
                            backgroundColor: '#06d6a0',
                            borderRadius: 4,
                            titles: paperTitles
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 0 },
                    plugins: {
                        legend: {
                            labels: {
                                color: '#94a3b8',
                                font: { size: 12, weight: 600 }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const dataset = context.dataset;
                                    const index = context.dataIndex;
                                    const value = context.raw;
                                    const title = dataset.titles[index] || 'N/A';
                                    return `${dataset.label}: ${value} (Title: ${title})`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: { color: '#64748b', font: { size: 11 } },
                            grid: { display: false }
                        },
                        y: {
                            ticks: { color: '#64748b', font: { size: 11 } },
                            grid: { color: 'rgba(255, 255, 255, 0.04)' },
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    }, 100);
</script>
@endsection

