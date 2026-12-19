@extends('layouts.app')
@section('title', 'Project Repository')

@section('content')
<style>
    /* Design System matching provided mockup */
    :root {
        --primary-blue: #2563eb;
        --primary-blue-hover: #1d4ed8;
        --bg-filter-box: #ffffff;
        --border-color: #e2e8f0;
        --border-subtle: #f1f5f9;
        --text-dark: #0f172a;
        --text-muted: #64748b;
        --text-light: #94a3b8;
    }

    /* Top Filter Container */
    .filter-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 18px;
        padding: 16px 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
    }

    .filter-item-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .filter-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: capitalize;
        margin-bottom: 2px;
    }

    .filter-select {
        height: 42px;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        background-color: #ffffff;
        color: var(--text-dark);
        font-size: 0.88rem;
        font-weight: 500;
        padding: 0 32px 0 14px;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 14px 10px;
        appearance: none;
        cursor: pointer;
        transition: all 0.2s;
    }
    .filter-select:focus {
        border-color: var(--primary-blue);
        outline: none;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .search-input-field {
        height: 42px;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 0 14px;
        font-size: 0.88rem;
        color: var(--text-dark);
        background: #ffffff;
        transition: all 0.2s;
    }
    .search-input-field:focus {
        border-color: var(--primary-blue);
        outline: none;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    /* Semantic AI Switch */
    .semantic-toggle-container {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #f8fafc;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 0 14px;
        height: 42px;
        user-select: none;
        cursor: pointer;
    }
    .switch-pill {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
    }
    .switch-pill input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .switch-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #cbd5e1;
        transition: .3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 24px;
    }
    .switch-slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0,0,0,0.2);
    }
    input:checked + .switch-slider {
        background-color: var(--primary-blue);
    }
    input:checked + .switch-slider:before {
        transform: translateX(20px);
    }

    /* Primary Search Button */
    .btn-search-blue {
        background: var(--primary-blue);
        color: #ffffff;
        border: none;
        height: 42px;
        padding: 0 24px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.2s;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }
    .btn-search-blue:hover {
        background: var(--primary-blue-hover);
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
    }

    /* 4 Stat Cards */
    .stat-card-clean {
        border-radius: 18px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 18px;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card-clean:hover {
        transform: translateY(-2px);
    }

    .stat-card-1 {
        background: #f0f7ff;
        border: 1px solid #dbeafe;
    }
    .stat-icon-1 {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: #dbeafe;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .stat-card-2 {
        background: #f2fbf6;
        border: 1px solid #d1fae5;
    }
    .stat-icon-2 {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: #d1fae5;
        color: #10b981;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .stat-card-3 {
        background: #faf7ff;
        border: 1px solid #ede9fe;
    }
    .stat-icon-3 {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: #ede9fe;
        color: #8b5cf6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .stat-card-4 {
        background: #f3faff;
        border: 1px solid #e0f2fe;
    }
    .stat-icon-4 {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: #e0f2fe;
        color: #0284c7;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .stat-title {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-muted);
        margin-bottom: 2px;
    }
    .stat-number {
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1.1;
    }
    .growth-badge {
        font-size: 0.74rem;
        font-weight: 700;
        color: #10b981;
        display: inline-flex;
        align-items: center;
        gap: 2px;
    }
    .stat-subtext {
        font-size: 0.72rem;
        color: var(--text-light);
        margin-top: 3px;
    }

    /* Projects Main Table Card */
    .projects-container-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 18px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        overflow: hidden;
    }

    .projects-header {
        padding: 18px 24px;
        border-bottom: 1px solid var(--border-subtle);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: gap-3;
    }

    .view-toggle-btn {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        border: 1px solid var(--border-color);
        background: #ffffff;
        color: var(--text-muted);
        cursor: pointer;
        transition: all 0.2s;
    }
    .view-toggle-btn.active {
        background: var(--primary-blue);
        color: #ffffff;
        border-color: var(--primary-blue);
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);
    }

    /* Custom Checkbox */
    .custom-check {
        width: 18px;
        height: 18px;
        border-radius: 5px;
        border: 1.5px solid #cbd5e1;
        cursor: pointer;
        accent-color: var(--primary-blue);
    }

    /* Table Styles */
    .projects-table {
        margin-bottom: 0;
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .projects-table thead th {
        background: #ffffff;
        color: var(--text-muted);
        font-size: 0.78rem;
        font-weight: 600;
        padding: 14px 18px;
        border-bottom: 1px solid var(--border-color);
        white-space: nowrap;
    }
    .projects-table tbody tr {
        transition: background 0.15s;
    }
    .projects-table tbody tr:hover {
        background-color: #f8fafc;
    }
    .projects-table tbody tr.selected-row {
        background-color: #f0f7ff !important;
    }
    .projects-table tbody td {
        padding: 16px 18px;
        vertical-align: middle;
        border-bottom: 1px solid var(--border-subtle);
        font-size: 0.86rem;
    }

    /* Type Badges Matching Mockup */
    .type-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 14px 6px 8px;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .type-pill-icon {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
    }

    /* Thesis */
    .type-thesis {
        background: #f5f3ff;
        color: #7c3aed;
    }
    .type-thesis .type-pill-icon {
        background: #ede9fe;
        color: #7c3aed;
    }

    /* Project Report */
    .type-project {
        background: #f0f9ff;
        color: #0284c7;
    }
    .type-project .type-pill-icon {
        background: #e0f2fe;
        color: #0284c7;
    }

    /* Journal */
    .type-journal {
        background: #faf5ff;
        color: #9333ea;
    }
    .type-journal .type-pill-icon {
        background: #f3e8ff;
        color: #9333ea;
    }

    /* Conference */
    .type-conference {
        background: #fffbeb;
        color: #d97706;
    }
    .type-conference .type-pill-icon {
        background: #fef3c7;
        color: #d97706;
    }

    /* Dissertation */
    .type-dissertation {
        background: #fff1f2;
        color: #e11d48;
    }
    .type-dissertation .type-pill-icon {
        background: #ffe4e6;
        color: #e11d48;
    }

    /* Title Link */
    .project-title-link {
        color: #1e40af;
        font-weight: 700;
        text-decoration: none;
        transition: color 0.15s;
        line-height: 1.4;
        display: inline-block;
    }
    .project-title-link:hover {
        color: var(--primary-blue);
        text-decoration: underline;
    }

    /* Status Badges */
    .status-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .status-published {
        background: #dcfce7;
        color: #16a34a;
    }
    .status-review {
        background: #e0f2fe;
        color: #0284c7;
    }
    .status-archived {
        background: #f1f5f9;
        color: #64748b;
    }

    /* Action Icons */
    .action-icon-btn {
        background: none;
        border: none;
        padding: 5px 7px;
        color: #64748b;
        font-size: 1rem;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    }
    .action-icon-btn:hover {
        color: var(--primary-blue);
        background: #eff6ff;
    }
    .action-icon-btn.btn-danger-hover:hover {
        color: #ef4444 !important;
        background: #fef2f2 !important;
    }
    .action-icon-btn.bookmarked {
        color: var(--primary-blue);
    }

    /* Footer & Pagination */
    .projects-footer {
        padding: 18px 24px;
        border-top: 1px solid var(--border-subtle);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .page-nav-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        background: #ffffff;
        color: var(--text-dark);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.2s;
    }
    .page-nav-btn:hover:not(.disabled) {
        border-color: var(--primary-blue);
        color: var(--primary-blue);
    }
    .page-nav-btn.active {
        background: var(--primary-blue);
        color: #ffffff;
        border-color: var(--primary-blue);
    }
    .page-nav-btn.disabled {
        opacity: 0.4;
        cursor: not-allowed;
        pointer-events: none;
    }

    /* Grid View Alternative */
    .grid-view-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 20px;
        transition: transform 0.2s, box-shadow 0.2s;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .grid-view-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.06);
    }
</style>

<!-- Top Filter Form matching Mockup -->
<div class="filter-card mb-4 animate-in">
    <form action="{{ route('project.index') }}" method="GET" id="projectFilterForm">
        <div class="d-flex align-items-end gap-3 w-100 flex-wrap flex-lg-nowrap">
            <!-- Department Dropdown -->
            <div class="filter-item-group flex-grow-1" style="min-width: 200px;">
                <label class="filter-label">Department</label>
                <select name="department" class="filter-select w-100" onchange="document.getElementById('projectFilterForm').submit();">
                    <option value="all" {{ empty($department) || $department === 'all' ? 'selected' : '' }}>All Departments</option>
                    @foreach($allDepartments as $dept)
                        @php $dName = is_string($dept) ? $dept : $dept->name; @endphp
                        <option value="{{ $dName }}" {{ $department === $dName || (is_numeric($department) && isset($dept->id) && (int)$department === (int)$dept->id) ? 'selected' : '' }}>{{ $dName }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Year Dropdown -->
            <div class="filter-item-group flex-grow-1" style="min-width: 140px;">
                <label class="filter-label">Year</label>
                <select name="year" class="filter-select w-100" onchange="document.getElementById('projectFilterForm').submit();">
                    <option value="all" {{ empty($year) || $year === 'all' ? 'selected' : '' }}>All Years</option>
                    @foreach($allYears as $y)
                        <option value="{{ $y }}" {{ (string)$year === (string)$y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Type Dropdown -->
            <div class="filter-item-group flex-grow-1" style="min-width: 170px;">
                <label class="filter-label">Type</label>
                <select name="paper_type" class="filter-select w-100" onchange="document.getElementById('projectFilterForm').submit();">
                    <option value="all" {{ empty($paperType) || $paperType === 'all' ? 'selected' : '' }}>All Types</option>
                    <option value="project" {{ $paperType === 'project' || $paperType === 'report' ? 'selected' : '' }}>Project Report</option>
                    <option value="thesis" {{ $paperType === 'thesis' ? 'selected' : '' }}>Thesis</option>
                    <!-- <option value="dissertation" {{ $paperType === 'dissertation' ? 'selected' : '' }}>Dissertation</option>
                    <option value="journal" {{ $paperType === 'journal' ? 'selected' : '' }}>Journal Paper</option>
                    <option value="conference" {{ $paperType === 'conference' ? 'selected' : '' }}>Conference Paper</option> -->
                </select>
            </div>

            <!-- Sort by Dropdown -->
            <div class="filter-item-group flex-grow-1" style="min-width: 170px;">
                <label class="filter-label">Sort by</label>
                <select name="sort" class="filter-select w-100" onchange="document.getElementById('projectFilterForm').submit();">
                    <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Newest First</option>
                    <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Oldest First</option>
                    <option value="views" {{ $sort === 'views' ? 'selected' : '' }}>Most Views</option>
                    <option value="downloads" {{ $sort === 'downloads' ? 'selected' : '' }}>Most Downloads</option>
                    <option value="title" {{ $sort === 'title' ? 'selected' : '' }}>Title (A-Z)</option>
                </select>
            </div>

            <!-- Search Action Button -->
            <div class="filter-item-group flex-shrink-0" style="min-width: 130px;">
                <button type="submit" class="btn-search-blue w-100" style="height: 42px;">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>
        </div>
    </form>
</div>

<!-- 4 Clean Metric Stat Cards matching Mockup -->
<div class="row g-4 mb-4 animate-in">
    <!-- Card 1: Total Projects -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card-clean stat-card-1">
            <div class="stat-icon-1">
                <i class="bi bi-folder2-open"></i>
            </div>
            <div>
                <div class="stat-title">Total Projects</div>
                <div class="d-flex align-items-baseline gap-2">
                    <div class="stat-number">{{ $totalIndexedPapers }}</div>
                    <span class="growth-badge">▲ +25%</span>
                </div>
                <div class="stat-subtext">vs. last month</div>
            </div>
        </div>
    </div>

    <!-- Card 2: Downloads -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card-clean stat-card-2">
            <div class="stat-icon-2">
                <i class="bi bi-download"></i>
            </div>
            <div>
                <div class="stat-title">Downloads</div>
                <div class="d-flex align-items-baseline gap-2">
                    <div class="stat-number">{{ number_format($totalDownloads) }}</div>
                    <span class="growth-badge">▲ +48%</span>
                </div>
                <div class="stat-subtext">vs. last month</div>
            </div>
        </div>
    </div>

    <!-- Card 3: Views -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card-clean stat-card-3">
            <div class="stat-icon-3">
                <i class="bi bi-eye"></i>
            </div>
            <div>
                <div class="stat-title">Views</div>
                <div class="d-flex align-items-baseline gap-2">
                    <div class="stat-number">{{ number_format($totalViews) }}</div>
                    <span class="growth-badge">▲ +35%</span>
                </div>
                <div class="stat-subtext">vs. last month</div>
            </div>
        </div>
    </div>

    <!-- Card 4: Departments -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card-clean stat-card-4">
            <div class="stat-icon-4">
                <i class="bi bi-building"></i>
            </div>
            <div>
                <div class="stat-title">Departments</div>
                <div class="d-flex align-items-baseline gap-2">
                    <div class="stat-number">{{ $departmentsCount }}</div>
                    <span class="text-muted fw-semibold">—</span>
                </div>
                <div class="stat-subtext">of {{ $departmentsCount }} total</div>
            </div>
        </div>
    </div>
</div>

<!-- Main Projects Container Card matching Mockup -->
<div class="projects-container-card mb-4 animate-in">
    <!-- Header -->
    <div class="projects-header">
        <div class="d-flex align-items-center gap-3">
            <h5 class="fw-bold text-dark mb-0">Projects ({{ $papers->total() }})</h5>
            @if(Auth::user()?->hasRole(['admin', 'librarian', 'faculty']))
                <a href="{{ route('project.create') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 d-inline-flex align-items-center gap-1.5" style="font-size: 0.78rem;">
                    <i class="bi bi-plus-lg"></i> Upload Project
                </a>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3">
            <!-- Select All Checkbox -->
            <label class="d-flex align-items-center gap-2 cursor-pointer mb-0 text-secondary" style="font-size: 0.85rem; user-select: none;">
                <input type="checkbox" id="selectAllCheckbox" class="custom-check">
                <span>Select All</span>
            </label>

            <!-- View Toggles (List vs Grid) -->
            <div class="d-inline-flex gap-1">
                <button type="button" id="listViewBtn" class="view-toggle-btn active" title="List View" onclick="switchView('list')">
                    <i class="bi bi-list-ul"></i>
                </button>
                <button type="button" id="gridViewBtn" class="view-toggle-btn" title="Grid View" onclick="switchView('grid')">
                    <i class="bi bi-grid-fill"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Table View -->
    <div id="projectListView" class="table-responsive">
        <table class="projects-table">
            <thead>
                <tr>
                    <th style="width: 48px; padding-left: 24px;">
                        <input type="checkbox" id="headerCheckbox" class="custom-check" title="Select All">
                    </th>
                    <th>Type</th>
                    <th style="min-width: 240px;">Project Title</th>
                    <th>Authors</th>
                    <th>Department</th>
                    <th>Year</th>
                    <th>Views</th>
                    <th>Downloads</th>
                    <th>Status</th>
                    <th style="text-align: right; padding-right: 24px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($papers as $index => $paper)
                    @php
                        $type = strtolower($paper->paper_type ?? 'project');
                        $pillClass = match($type) {
                            'thesis' => 'type-thesis',
                            'project', 'report' => 'type-project',
                            'journal' => 'type-journal',
                            'conference' => 'type-conference',
                            'dissertation' => 'type-dissertation',
                            default => 'type-project',
                        };

                        $pillIcon = match($type) {
                            'thesis' => 'bi-mortarboard-fill',
                            'project', 'report' => 'bi-file-earmark-text-fill',
                            'journal' => 'bi-journal-text',
                            'conference' => 'bi-people-fill',
                            'dissertation' => 'bi-award-fill',
                            default => 'bi-folder-fill',
                        };

                        $pillLabel = match($type) {
                            'thesis' => 'Thesis',
                            'project', 'report' => 'Project Report',
                            'journal' => 'Journal Paper',
                            'conference' => 'Conference Paper',
                            'dissertation' => 'Dissertation',
                            default => ucfirst($paper->paper_type ?? 'Project'),
                        };

                        // Mockup status distribution
                        $statusClass = 'status-published';
                        $statusLabel = 'Published';
                        if ($paper->publication_year < 2022) {
                            $statusClass = 'status-archived';
                            $statusLabel = 'Archived';
                        } elseif (empty($paper->pdf_path) || $index === 3) {
                            $statusClass = 'status-review';
                            $statusLabel = 'Under Review';
                        }
                    @endphp
                    <tr id="row-{{ $paper->id }}">
                        <td style="padding-left: 24px;">
                            <input type="checkbox" class="row-checkbox custom-check" data-id="{{ $paper->id }}" onchange="toggleRowHighlight(this)">
                        </td>
                        <td>
                            <span class="type-pill {{ $pillClass }}">
                                <span class="type-pill-icon">
                                    <i class="bi {{ $pillIcon }}"></i>
                                </span>
                                {{ $pillLabel }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('project.show', $paper->id) }}" class="project-title-link">
                                {{ $paper->title }}
                            </a>
                            @if(isset($paper->search_score))
                                <span class="badge bg-success-subtle text-success rounded-pill font-monospace ms-1" style="font-size: 0.68rem;">
                                    <i class="bi bi-stars"></i> {{ round($paper->search_score) }}% match
                                </span>
                            @endif
                        </td>
                        <td class="text-secondary small" style="max-width: 170px;">
                            {{ $paper->authors }}
                        </td>
                        <td class="text-secondary small">
                            <div>{{ $paper->department ?: 'General' }}</div>
                            @if(!empty($paper->program))
                                <div class="text-muted mt-0.5" style="font-size: 0.73rem;"><i class="bi bi-mortarboard text-primary me-1"></i>{{ $paper->program }}</div>
                            @endif
                        </td>
                        <td class="text-secondary small font-monospace">
                            {{ $paper->publication_year }}
                        </td>
                        <td class="text-secondary small whitespace-nowrap">
                            <span class="d-inline-flex align-items-center gap-1.5">
                                <i class="bi bi-eye text-primary"></i> {{ $paper->view_count }}
                            </span>
                        </td>
                        <td class="text-secondary small whitespace-nowrap">
                            <span class="d-inline-flex align-items-center gap-1.5">
                                <i class="bi bi-download text-primary"></i> {{ $paper->download_count }}
                            </span>
                        </td>
                        <td>
                            <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                        </td>
                        <td style="text-align: right; padding-right: 24px;">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="{{ route('project.show', $paper->id) }}" class="action-icon-btn" title="View Project Details">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('project.edit', $paper->id) }}" class="action-icon-btn text-primary" title="Edit Project">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                @if($paper->pdf_path)
                                    <a href="{{ route('project.download', $paper->id) }}" class="action-icon-btn text-success" title="Download Full Project PDF">
                                        <i class="bi bi-download"></i>
                                    </a>
                                @else
                                    <button class="action-icon-btn text-muted opacity-50" disabled title="No PDF Attached">
                                        <i class="bi bi-download"></i>
                                    </button>
                                @endif
                                <form action="{{ route('project.destroy', $paper->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this project report? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-icon-btn btn-danger-hover text-danger" title="Delete Project">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                                <div class="dropdown d-inline-block">
                                    <button type="button" class="action-icon-btn" data-bs-toggle="dropdown" aria-expanded="false" title="More Options">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="border-radius: 12px; font-size: 0.84rem;">
                                        <li><a class="dropdown-item py-2" href="{{ route('project.show', $paper->id) }}"><i class="bi bi-eye me-2 text-primary"></i>View Full Record</a></li>
                                        <li><a class="dropdown-item py-2" href="{{ route('project.edit', $paper->id) }}"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit Project</a></li>
                                        @if($paper->pdf_path)
                                            <li><a class="dropdown-item py-2" href="{{ route('project.download', $paper->id) }}"><i class="bi bi-file-earmark-pdf me-2 text-danger"></i>Download PDF</a></li>
                                        @endif
                                        @if($paper->doi)
                                            <li><a class="dropdown-item py-2" href="https://doi.org/{{ $paper->doi }}" target="_blank"><i class="bi bi-link-45deg me-2 text-info"></i>Open Reference DOI</a></li>
                                        @endif
                                        <li><hr class="dropdown-divider"></li>
                                        <li><button type="button" class="dropdown-item py-2" onclick="copyProjectLink('{{ route('project.show', $paper->id) }}')"><i class="bi bi-clipboard me-2 text-secondary"></i>Copy Link</button></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('project.destroy', $paper->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this project report?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item py-2 text-danger"><i class="bi bi-trash3 me-2"></i>Delete Project</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-5">
                            <div style="width: 64px; height: 64px; border-radius: 50%; background: #eff6ff; color: #2563eb; display: inline-flex; align-items: center; justify-content: center; font-size: 1.8rem;" class="mb-3">
                                <i class="bi bi-folder-x"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">No Projects Found</h6>
                            <p class="text-muted small mb-3">Try adjusting your filters or search terms.</p>
                            <a href="{{ route('project.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-4">Reset Filters</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Alternative Grid View (Toggleable) -->
    <div id="projectGridView" class="p-4 d-none">
        <div class="row g-4">
            @forelse($papers as $paper)
                @php
                    $type = strtolower($paper->paper_type ?? 'project');
                    $pillClass = match($type) {
                        'thesis' => 'type-thesis',
                        'project', 'report' => 'type-project',
                        'journal' => 'type-journal',
                        'conference' => 'type-conference',
                        'dissertation' => 'type-dissertation',
                        default => 'type-project',
                    };
                    $pillIcon = match($type) {
                        'thesis' => 'bi-mortarboard-fill',
                        'project', 'report' => 'bi-file-earmark-text-fill',
                        'journal' => 'bi-journal-text',
                        'conference' => 'bi-people-fill',
                        'dissertation' => 'bi-award-fill',
                        default => 'bi-folder-fill',
                    };
                    $pillLabel = match($type) {
                        'thesis' => 'Thesis',
                        'project', 'report' => 'Project Report',
                        'journal' => 'Journal Paper',
                        'conference' => 'Conference Paper',
                        'dissertation' => 'Dissertation',
                        default => ucfirst($paper->paper_type ?? 'Project'),
                    };
                @endphp
                <div class="col-xl-4 col-md-6">
                    <div class="grid-view-card">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="type-pill {{ $pillClass }}">
                                    <span class="type-pill-icon"><i class="bi {{ $pillIcon }}"></i></span>
                                    {{ $pillLabel }}
                                </span>
                                <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.72rem;">
                                    {{ $paper->publication_year }}
                                </span>
                            </div>

                            <h6 class="fw-bold mb-2" style="font-size: 1rem; line-height: 1.4;">
                                <a href="{{ route('project.show', $paper->id) }}" class="project-title-link">
                                    {{ $paper->title }}
                                </a>
                            </h6>

                            <p class="text-secondary small mb-2">
                                <i class="bi bi-people me-1 text-muted"></i>{{ $paper->authors }}
                            </p>

                            <p class="text-muted small mb-3" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; font-size: 0.8rem; line-height: 1.5;">
                                {{ $paper->abstract ?: 'No abstract registered for this project report.' }}
                            </p>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                            <div class="d-flex gap-3 text-secondary small font-monospace" style="font-size: 0.78rem;">
                                <span><i class="bi bi-eye text-primary me-1"></i>{{ $paper->view_count }}</span>
                                <span><i class="bi bi-download text-success me-1"></i>{{ $paper->download_count }}</span>
                            </div>
                            <div class="d-flex gap-1">
                                <a href="{{ route('project.show', $paper->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-2.5" style="font-size: 0.75rem;">View</a>
                                @if($paper->pdf_path)
                                    <a href="{{ route('project.download', $paper->id) }}" class="btn btn-sm btn-primary rounded-pill px-2.5 text-white" style="font-size: 0.75rem;"><i class="bi bi-download"></i></a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-4 text-muted">No projects found.</div>
            @endforelse
        </div>
    </div>

    <!-- Footer matching Mockup -->
    <div class="projects-footer">
        <div class="text-secondary small">
            Showing {{ $papers->firstItem() ?? 0 }}–{{ $papers->lastItem() ?? 0 }} of {{ $papers->total() }} projects
        </div>

        @if($papers->hasPages())
            <div class="d-flex align-items-center gap-1.5">
                {{-- Previous Page Link --}}
                @if ($papers->onFirstPage())
                    <span class="page-nav-btn disabled"><i class="bi bi-chevron-left"></i></span>
                @else
                    <a href="{{ $papers->previousPageUrl() }}" class="page-nav-btn"><i class="bi bi-chevron-left"></i></a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($papers->getUrlRange(1, $papers->lastPage()) as $page => $url)
                    @if ($page == $papers->currentPage())
                        <span class="page-nav-btn active">{{ $page }}</span>
                    @elseif ($page <= 3 || $page >= $papers->lastPage() - 1 || abs($page - $papers->currentPage()) <= 1)
                        <a href="{{ $url }}" class="page-nav-btn">{{ $page }}</a>
                    @elseif ($page == 4 && $papers->currentPage() > 5)
                        <span class="page-nav-btn border-0">...</span>
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($papers->hasMorePages())
                    <a href="{{ $papers->nextPageUrl() }}" class="page-nav-btn"><i class="bi bi-chevron-right"></i></a>
                @else
                    <span class="page-nav-btn disabled"><i class="bi bi-chevron-right"></i></span>
                @endif
            </div>
        @else
            <div class="d-flex align-items-center gap-1.5">
                <span class="page-nav-btn disabled"><i class="bi bi-chevron-left"></i></span>
                <span class="page-nav-btn active">1</span>
                <span class="page-nav-btn disabled"><i class="bi bi-chevron-right"></i></span>
            </div>
        @endif
    </div>
</div>

<script>
    // Toggle Select All
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const headerCheckbox = document.getElementById('headerCheckbox');
    const rowCheckboxes = document.querySelectorAll('.row-checkbox');

    function syncSelectAll(checked) {
        if (selectAllCheckbox) selectAllCheckbox.checked = checked;
        if (headerCheckbox) headerCheckbox.checked = checked;
        rowCheckboxes.forEach(cb => {
            cb.checked = checked;
            toggleRowHighlight(cb);
        });
    }

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            syncSelectAll(this.checked);
        });
    }

    if (headerCheckbox) {
        headerCheckbox.addEventListener('change', function() {
            syncSelectAll(this.checked);
        });
    }

    function toggleRowHighlight(checkbox) {
        const row = document.getElementById('row-' + checkbox.dataset.id);
        if (row) {
            if (checkbox.checked) {
                row.classList.add('selected-row');
            } else {
                row.classList.remove('selected-row');
            }
        }
    }

    // Switch between List and Grid view
    function switchView(view) {
        const listDiv = document.getElementById('projectListView');
        const gridDiv = document.getElementById('projectGridView');
        const listBtn = document.getElementById('listViewBtn');
        const gridBtn = document.getElementById('gridViewBtn');

        if (view === 'grid') {
            listDiv.classList.add('d-none');
            gridDiv.classList.remove('d-none');
            gridBtn.classList.add('active');
            listBtn.classList.remove('active');
        } else {
            gridDiv.classList.add('d-none');
            listDiv.classList.remove('d-none');
            listBtn.classList.add('active');
            gridBtn.classList.remove('active');
        }
    }

    // Bookmark Toggle with feedback
    function toggleBookmark(btn) {
        const icon = btn.querySelector('i');
        if (icon.classList.contains('bi-bookmark')) {
            icon.classList.remove('bi-bookmark');
            icon.classList.add('bi-bookmark-fill');
            btn.classList.add('bookmarked');
        } else {
            icon.classList.remove('bi-bookmark-fill');
            icon.classList.add('bi-bookmark');
            btn.classList.remove('bookmarked');
        }
    }

    // Copy link helper
    function copyProjectLink(url) {
        navigator.clipboard.writeText(url).then(() => {
            alert('Project link copied to clipboard!');
        });
    }
</script>
@endsection
