@extends('layouts.app')
@section('title', 'Book Catalog')

@section('content')
<style>
    .page-header-banner {
        background: var(--bg-card, #ffffff);
        border: 1px solid var(--border-subtle, #e2e8f0);
        border-radius: var(--radius, 16px);
        padding: 24px 28px;
        margin-bottom: 24px;
        backdrop-filter: blur(16px);
        box-shadow: var(--shadow-card, 0 4px 16px rgba(0, 0, 0, 0.03));
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        position: relative;
        overflow: hidden;
    }
    .page-header-banner::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary, #4f46e5), var(--accent, #06d6a0), var(--primary-light, #6366f1));
    }
    .header-title-group {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .header-icon-box {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(6, 214, 160, 0.12));
        border: 1px solid rgba(99, 102, 241, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: var(--primary, #4f46e5);
    }
    .header-title-group h2 {
        font-size: 1.4rem;
        font-weight: 800;
        margin: 0 0 2px 0;
        letter-spacing: -0.4px;
        color: var(--text-primary, #1e293b);
    }
    .header-title-group p {
        font-size: 0.85rem;
        color: var(--text-muted, #64748b);
        margin: 0;
    }

    /* Modern Full-Width Academic Filter Bar */
    .filter-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 22px 24px;
        margin-bottom: 24px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03);
    }
    .filter-label {
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #475569;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .filter-select {
        height: 44px;
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        background-color: #f8fafc;
        font-size: 0.88rem;
        font-weight: 600;
        color: #1e293b;
        padding: 0 12px;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .filter-select:focus {
        background-color: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        outline: none;
    }
    .search-input-field {
        height: 44px;
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 0.92rem;
        font-weight: 500;
        color: #0f172a;
        padding-left: 44px;
        padding-right: 36px;
        transition: all 0.2s ease;
    }
    .search-input-field:focus {
        background: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        outline: none;
    }
    .btn-search-blue {
        background: #2563eb;
        color: #ffffff;
        border: none;
        height: 44px;
        padding: 0 20px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.2s;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }
    .btn-search-blue:hover {
        background: #1d4ed8;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
    }
    .btn-clear-filters {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        height: 44px;
        padding: 0 16px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.88rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none;
        transition: all 0.2s;
    }
    .btn-clear-filters:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .filter-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
        background: rgba(37, 99, 235, 0.08);
        color: #1d4ed8;
        border: 1px solid rgba(37, 99, 235, 0.2);
    }
    .filter-badge-pill a {
        color: inherit;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }
    .filter-badge-pill a:hover {
        color: #dc2626;
    }
</style>

<div class="container-fluid px-0">
    <!-- Header & Action Bar -->
    <div class="page-header-banner">
        <div class="header-title-group">
            <div class="header-icon-box">
                <i class="bi bi-journal-album"></i>
            </div>
            <div>
                <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                    <h2 class="mb-0">Gyankosh Library Catalog</h2>
                    @if((!empty($isStudent) || !empty($isFaculty)) && !empty($studentProgramName))
                        <span class="badge bg-primary text-white rounded-pill px-3 py-1 font-monospace" style="font-size: 0.74rem;">
                            <i class="bi bi-mortarboard-fill me-1"></i>{{ $studentProgramName }}
                        </span>
                    @endif
                </div>
                @if((!empty($isStudent) || !empty($isFaculty)) && !empty($studentProgramName))
                    <p class="text-secondary small mb-0">
                        <i class="bi bi-shield-check text-success me-1"></i>Showing catalog textbooks and resources for <strong>{{ $studentProgramName }}</strong>
                    </p>
                @endif
            </div>
        </div>
        <!-- <div class="d-flex align-items-center gap-2">
            @if(Auth::user()->hasRole(['admin', 'librarian']))
                <button class="btn btn-sm btn-outline-secondary fw-semibold d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#bulkImportModal" style="border-radius: 10px; padding: 7px 14px;">
                    <i class="bi bi-file-earmark-spreadsheet-fill text-success"></i> Bulk Import CSV
                </button>
                <a href="{{ route('books.create') }}" class="btn btn-sm btn-primary fw-semibold d-inline-flex align-items-center gap-2" style="border-radius: 10px; padding: 7px 16px;">
                    <i class="bi bi-plus-circle-fill"></i> Add New Book
                </a>
            @endif
        </div> -->
    </div>

    <!-- Full-Width Academic Search & Filter Card -->
    <div class="filter-card">
        <form action="{{ route('books.index') }}" method="GET" id="catalogSearchForm">
            <!-- Row 1: Search Input, Barcode Scanner, Search Mode Engine -->
            <div class="row g-3 align-items-end mb-3">
                <!-- <div class="col-lg-6 col-md-12">
                    <label class="filter-label"><i class="bi bi-search text-primary"></i>Search Catalog Books</label>
                    <div class="position-relative d-flex align-items-center">
                        <i class="bi bi-search position-absolute text-muted" style="left: 14px; font-size: 1rem;"></i>
                        <input type="text" name="search" id="catalogSearchInput" value="{{ $query }}" class="form-control search-input-field w-100" placeholder="Search by title, author, ISBN, copy code (e.g. BK-CE-101-CP1), keywords...">
                        @if($query)
                            <a href="{{ route('books.index', array_filter(request()->except('search'))) }}" class="position-absolute text-secondary" style="right: 12px; text-decoration: none;" title="Clear keyword search">
                                <i class="bi bi-x-circle-fill"></i>
                            </a>
                        @endif
                    </div>
                </div> -->

                <!-- <div class="col-lg-3 col-md-6 col-sm-6">
                    <label class="filter-label"><i class="bi bi-upc-scan text-primary"></i>Barcode Scanner</label>
                    <button type="button" class="btn btn-outline-primary fw-bold w-100 d-flex align-items-center justify-content-center gap-2" style="height: 44px; border-radius: 12px;" data-bs-toggle="modal" data-bs-target="#barcodeScannerModal" title="Scan Barcode using Camera or USB Scanner">
                        <i class="bi bi-upc-scan"></i>
                        <span>Scan Barcode</span>
                    </button>
                </div> -->
<!-- 
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <label class="filter-label"><i class="bi bi-stars text-warning"></i>Search Engine</label>
                    <div class="d-flex align-items-center justify-content-around h-100 px-2" style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 12px; height: 44px;">
                        <div class="form-check form-check-inline mb-0">
                            <input class="form-check-input" type="radio" name="type" id="typeKeyword" value="keyword" {{ $searchType !== 'semantic' ? 'checked' : '' }} onchange="document.getElementById('catalogSearchForm').submit();">
                            <label class="form-check-label small fw-bold text-dark" style="cursor: pointer;" for="typeKeyword">Keyword</label>
                        </div>
                        <div class="form-check form-check-inline mb-0">
                            <input class="form-check-input" type="radio" name="type" id="typeSemantic" value="semantic" {{ $searchType === 'semantic' ? 'checked' : '' }} onchange="document.getElementById('catalogSearchForm').submit();">
                            <label class="form-check-label small fw-bold text-primary" style="cursor: pointer;" for="typeSemantic">
                                <i class="bi bi-stars text-warning me-1"></i>Semantic AI
                            </label>
                        </div> -->
                    <!-- </div> -->
                <!-- </div> -->
            </div>

            <!-- Academic Filter Controls -->
            @if((!empty($isStudent) || !empty($isFaculty)) && !empty($studentProgram))
                <!-- Student / Faculty View: Strictly Locked to Assigned/Enrolled Department and Academic Program -->
                <input type="hidden" name="department" value="{{ $studentProgram->department_id }}">
                <input type="hidden" name="program" value="{{ $studentProgram->id }}">

                <div class="row g-3 align-items-end">
                    <!-- Department Card -->
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                        <label class="filter-label"><i class="bi bi-building text-primary"></i>Department</label>
                        <div class="form-control d-flex align-items-center justify-content-between px-3" style="height: 44px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 12px; font-weight: 600; color: #1e293b;">
                            <span class="text-truncate"><i class="bi bi-building me-1.5 text-primary"></i>{{ $studentDepartment?->name ?? 'Engineering' }}</span>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill font-monospace" style="font-size: 0.7rem;">
                                <i class="bi bi-lock-fill me-1"></i>{{ !empty($isFaculty) ? 'Assigned' : 'Enrolled' }}
                            </span>
                        </div>
                    </div>

                    <!-- Program Card -->
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                        <label class="filter-label"><i class="bi bi-journal-bookmark text-primary"></i>Program</label>
                        <div class="form-control d-flex align-items-center justify-content-between px-3" style="height: 44px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 12px; font-weight: 600; color: #1e293b;">
                            <span class="text-truncate"><i class="bi bi-mortarboard-fill me-1.5 text-success"></i>{{ $studentProgram->name }}</span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill font-monospace" style="font-size: 0.7rem;">
                                <i class="bi bi-check-circle-fill me-1"></i>{{ !empty($isFaculty) ? 'Assigned' : 'Enrolled' }}
                            </span>
                        </div>
                    </div>

                    <!-- Semester Dropdown (Scoped to Enrolled Program) -->
                    <div class="col-xl-2 col-lg-2 col-md-6 col-sm-6">
                        <label class="filter-label" id="filterSemesterLabel"><i class="bi bi-calendar3 text-primary me-1"></i>Semester</label>
                        <select name="semester" id="filterSemester" class="filter-select w-100">
                            <option value="all" {{ empty($selectedSemester) || $selectedSemester === 'all' ? 'selected' : '' }}>All Semesters</option>
                            @php
                                $isHealthActive = str_contains(strtolower($studentProgram->name), 'pharm') || str_contains(strtolower($studentProgram->name), 'radio');
                                $maxSem = $isHealthActive ? 3 : 6;
                                $romanLabels = [1 => 'Year I', 2 => 'Year II', 3 => 'Year III'];
                            @endphp
                            @foreach($semesters->filter(fn($s) => $s->order_index <= $maxSem)->sortBy('order_index') as $sem)
                                <option value="{{ $sem->id }}" {{ (string)$selectedSemester === (string)$sem->id ? 'selected' : '' }}>
                                    {{ $isHealthActive ? ($romanLabels[$sem->order_index] ?? "Year {$sem->order_index}") : $sem->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Search & Reset Buttons -->
                    <div class="col-xl-2 col-lg-2 col-md-6 col-sm-6 d-flex gap-2">
                        <button type="submit" class="btn-search-blue flex-grow-1">
                            <i class="bi bi-search"></i> Search
                        </button>
                        @if(!empty($hasActiveFilters))
                            <a href="{{ route('books.index') }}" class="btn-clear-filters flex-shrink-0" title="Reset semester and search">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset
                            </a>
                        @endif
                    </div>
                </div>
            @else
                <!-- Admin / Librarian / Staff Full Academic Dropdowns -->
                <div class="row g-3 align-items-end">
                    <!-- Department Dropdown -->
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                        <label class="filter-label"><i class="bi bi-building text-primary"></i>Department</label>
                        <select name="department" id="filterDepartment" class="filter-select w-100">
                            <option value="all" {{ empty($selectedDepartment) || $selectedDepartment === 'all' ? 'selected' : '' }}>All Departments</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ (string)$selectedDepartment === (string)$dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Program Dropdown (All Programs from Database) -->
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                        <label class="filter-label"><i class="bi bi-journal-bookmark text-primary"></i>Program</label>
                        <select name="program" id="filterProgram" class="filter-select w-100">
                            <option value="all" {{ empty($selectedProgram) || $selectedProgram === 'all' ? 'selected' : '' }}>All Programs</option>
                            @foreach($programs as $prog)
                                <option value="{{ $prog->id }}" data-department="{{ $prog->department_id }}" {{ (string)$selectedProgram === (string)$prog->id ? 'selected' : '' }}>{{ $prog->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Semester Dropdown -->
                    <div class="col-xl-2 col-lg-2 col-md-6 col-sm-6">
                        <label class="filter-label" id="filterSemesterLabel"><i class="bi bi-calendar3 text-primary me-1"></i>Semester</label>
                        <select name="semester" id="filterSemester" class="filter-select w-100">
                            <option value="all" {{ empty($selectedSemester) || $selectedSemester === 'all' ? 'selected' : '' }}>All Semesters</option>
                            @foreach($semesters->filter(fn($s) => $s->order_index <= 6)->unique('order_index') as $sem)
                                <option value="{{ $sem->id }}" {{ (string)$selectedSemester === (string)$sem->id ? 'selected' : '' }}>{{ $sem->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Search & Reset Buttons -->
                    <div class="col-xl-2 col-lg-2 col-md-6 col-sm-6 d-flex gap-2">
                        <button type="submit" class="btn-search-blue flex-grow-1">
                            <i class="bi bi-search"></i> Search
                        </button>
                        @if(!empty($hasActiveFilters))
                            <a href="{{ route('books.index') }}" class="btn-clear-filters flex-shrink-0" title="Reset all filters">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </form>
    </div>

    <!-- Active Filters Feedback Bar -->
    @if(!empty($hasActiveFilters))
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 p-3 mb-4 rounded-3" style="background: rgba(37, 99, 235, 0.05); border: 1px solid rgba(37, 99, 235, 0.15);">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="small fw-bold text-dark me-1"><i class="bi bi-funnel-fill text-primary me-1"></i>Active Filters:</span>
                @if($query)
                    <span class="filter-badge-pill">
                        <i class="bi bi-search me-1"></i>"{{ $query }}"
                        <a href="{{ route('books.index', array_filter(request()->except('search'))) }}" title="Remove keyword filter">✕</a>
                    </span>
                @endif
                @if(empty($isStudent) && empty($isFaculty) && !empty($selectedFaculty) && $selectedFaculty !== 'all')
                    @php $activeFac = $faculties->firstWhere('id', $selectedFaculty); @endphp
                    <span class="filter-badge-pill">
                        <i class="bi bi-mortarboard me-1"></i>Faculty: {{ $activeFac?->name ?? $selectedFaculty }}
                        <a href="{{ route('books.index', array_filter(request()->except('faculty'))) }}" title="Remove faculty filter">✕</a>
                    </span>
                @endif
                @if(empty($isStudent) && empty($isFaculty) && !empty($selectedDepartment) && $selectedDepartment !== 'all')
                    @php $activeDept = $departments->firstWhere('id', $selectedDepartment); @endphp
                    <span class="filter-badge-pill">
                        <i class="bi bi-building me-1"></i>Dept: {{ $activeDept?->name ?? $selectedDepartment }}
                        <a href="{{ route('books.index', array_filter(request()->except('department'))) }}" title="Remove department filter">✕</a>
                    </span>
                @endif
                @if(empty($isStudent) && empty($isFaculty) && !empty($selectedProgram) && $selectedProgram !== 'all')
                    @php $activeProg = $programs->firstWhere('id', $selectedProgram); @endphp
                    <span class="filter-badge-pill">
                        <i class="bi bi-journal-bookmark me-1"></i>Program: {{ $activeProg?->name ?? $selectedProgram }}
                        <a href="{{ route('books.index', array_filter(request()->except('program'))) }}" title="Remove program filter">✕</a>
                    </span>
                @endif
                @if(!empty($selectedSemester) && $selectedSemester !== 'all')
                    @php 
                        $activeSem = $semesters->firstWhere('id', $selectedSemester);
                        $isHealthActive = (!empty($activeDept) && str_contains(strtolower($activeDept->name), 'health'))
                            || ((!empty($isStudent) || !empty($isFaculty)) && (str_contains(strtolower($studentProgramName ?? ''), 'pharm') || str_contains(strtolower($studentProgramName ?? ''), 'radio')));
                        $romanLabels = [1 => 'I', 2 => 'II', 3 => 'III'];
                        $displaySemName = ($isHealthActive && $activeSem && isset($romanLabels[$activeSem->order_index]))
                            ? $romanLabels[$activeSem->order_index]
                            : ($activeSem?->name ?? $selectedSemester);
                    @endphp
                    <span class="filter-badge-pill">
                        <i class="bi bi-calendar3 me-1"></i>{{ $isHealthActive ? 'Year' : 'Semester' }}: {{ $displaySemName }}
                        <a href="{{ route('books.index', array_filter(request()->except('semester'))) }}" title="Remove semester filter">✕</a>
                    </span>
                @endif
                <span class="badge bg-secondary-subtle text-secondary ms-2" style="font-size: 0.78rem;">
                    {{ $books->total() }} matching {{ Str::plural('book', $books->total()) }}
                </span>
            </div>
            <a href="{{ route('books.index') }}" class="btn btn-sm btn-outline-secondary fw-semibold" style="font-size: 0.8rem; border-radius: 8px;">
                <i class="bi bi-x-circle me-1"></i> Clear All
            </a>
        </div>
    @endif

    <!-- Catalog Grid -->
    <div class="row g-4 mb-4">
        @forelse($books as $book)
            <div class="col-xl-4 col-md-6 col-sm-12">
                <div class="card border-0 h-100 p-3" style="background: #ffffff; border-radius: 18px; border: 1px solid #e2e8f0; box-shadow: 0 4px 16px rgba(0,0,0,0.03); transition: transform 0.2s ease, box-shadow 0.2s ease; position: relative;">
                    @if(isset($book->search_score))
                        <div style="position: absolute; top: 14px; right: 14px; z-index: 5;">
                            <span class="badge" style="background: rgba(34, 197, 94, 0.12); color: #16a34a; border: 1px solid rgba(34,197,94,0.3); font-size: 0.75rem; padding: 5px 10px; border-radius: 20px; font-weight: 700;">
                                <i class="bi bi-stars me-1"></i>{{ round($book->search_score) }}% Match
                            </span>
                        </div>
                    @endif

                    <div class="card-body p-2 d-flex flex-column h-100">
                        <div class="d-flex gap-3 mb-3 align-items-start">
                            <!-- Book Cover Thumbnail -->
                            <div class="flex-shrink-0 rounded-3 d-flex flex-column align-items-center justify-content-center" style="width: 123px; height: 171px; background: linear-gradient(135deg, #1e40af, #2563eb, #3b82f6); border: 1px solid #60a5fa; border-radius: 12px; overflow: hidden; position: relative; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" style="width: 100%; height: 100%; object-fit: cover;" alt="Cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div style="display: none;" class="flex-column align-items-center justify-content-center w-100 h-100">
                                        <i class="bi bi-journal-text text-white" style="font-size: 2.8rem;"></i>
                                        <span style="font-size: 0.7rem; color: #ffffff; font-weight: 700; text-transform: uppercase; margin-top: 6px; padding: 0 6px; text-align: center; white-space: nowrap; overflow: hidden; width: 100%; text-shadow: 0 1px 2px rgba(0,0,0,0.3);">{{ $book->category?->name ?? 'Book' }}</span>
                                    </div>
                                @else
                                    <i class="bi bi-journal-text text-white" style="font-size: 2.8rem;"></i>
                                    <span style="font-size: 0.7rem; color: #ffffff; font-weight: 700; text-transform: uppercase; margin-top: 6px; padding: 0 6px; text-align: center; white-space: nowrap; overflow: hidden; width: 100%; text-shadow: 0 1px 2px rgba(0,0,0,0.3);">{{ $book->category?->name ?? 'Book' }}</span>
                                @endif
                            </div>
                            <!-- Title & Metadata -->
                            <div class="flex-grow-1" style="min-width: 0; overflow: hidden;">
                                <div class="d-flex align-items-center gap-1 flex-wrap mb-1">
                                    @if($book->book_code)
                                        <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.68rem;" title="Book Code Identifier">
                                            {{ $book->book_code }}
                                        </span>
                                    @endif
                                </div>
                                <h5 class="mb-1" style="font-size: 0.96rem; font-weight: 800; line-height: 1.35; color: #0f172a; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; word-break: break-word; max-width: 100%;">
                                    <a href="{{ route('books.show', $book->id) }}" class="text-dark text-decoration-none" style="color: #0f172a;" title="{{ $book->title }}">
                                        {{ $book->title }}
                                    </a>
                                </h5>
                                <p class="text-secondary mb-1 small fw-semibold text-truncate" style="max-width: 100%;"><i class="bi bi-person me-1"></i>{{ $book->author?->name ?? 'Unknown Author' }}</p>
                                <small class="text-muted font-monospace d-block text-truncate" style="font-size: 0.75rem;">
                                    <i class="bi bi-upc me-1 text-primary"></i>ISBN: {{ $book->isbn ?? 'N/A' }}
                                </small>
                            </div>
                        </div>

                        <!-- Description Snippet -->
                        <p class="text-secondary flex-grow-1 mb-2" style="font-size: 0.84rem; line-height: 1.45; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            {{ $book->description ?: 'No description available for this book catalog entry.' }}
                        </p>

                        <!-- Copy Barcodes Preview -->
                        @if($book->copies && $book->copies->count() > 0)
                            <div class="mb-3 p-2 rounded-2" style="background: #f8fafc; border: 1px solid #f1f5f9;">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <small class="text-muted fw-bold" style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                        <i class="bi bi-upc-scan me-1 text-primary"></i>Copy Barcode(s):
                                    </small>
                                    <span class="badge bg-secondary-subtle text-secondary" style="font-size: 0.65rem;">{{ $book->copies->count() }} {{ Str::plural('Copy', $book->copies->count()) }}</span>
                                </div>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($book->copies->take(4) as $copy)
                                        @php
                                            $isMatched = $query && (stripos($copy->copy_code, $query) !== false);
                                        @endphp
                                        <span class="badge {{ $isMatched ? 'bg-success text-white shadow-sm' : ($copy->status === 'available' ? 'bg-light text-dark border' : 'bg-secondary-subtle text-muted') }} font-monospace" style="font-size: 0.72rem; padding: 3px 6px;" title="Status: {{ ucfirst($copy->status) }}">
                                            @if($isMatched)<i class="bi bi-check-circle me-1"></i>@endif{{ $copy->copy_code }}
                                        </span>
                                    @endforeach
                                    @if($book->copies->count() > 4)
                                        <span class="badge bg-light text-muted border font-monospace" style="font-size: 0.7rem;">+{{ $book->copies->count() - 4 }} more</span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- Footer Details & Status -->
                        <div class="pt-2 border-top d-flex align-items-center justify-content-between" style="border-color: #f1f5f9 !important;">
                            <div>
                                <small class="text-uppercase text-muted fw-bold d-block" style="font-size: 0.68rem; letter-spacing: 0.04em;">Location</small>
                                <span class="small fw-semibold text-dark"><i class="bi bi-geo-alt me-1 text-secondary"></i>{{ $book->location?->shelf ?? 'Main' }} ({{ $book->location?->rack ?? 'Rack 1' }})</span>
                            </div>
                            <div>
                                @if(($book->available_copies ?? 0) > 0)
                                    <span class="badge" style="background: rgba(34, 197, 94, 0.12); color: #16a34a; font-weight: 700; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem;">
                                        {{ $book->available_copies }} / {{ $book->total_copies }} Available
                                    </span>
                                @else
                                    <span class="badge" style="background: rgba(239, 68, 68, 0.12); color: #dc2626; font-weight: 700; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem;">
                                        0 / {{ $book->total_copies }} Available
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Action Row -->
                        <div class="pt-2 mt-2 border-top d-flex align-items-center justify-content-between gap-2" style="border-color: #f1f5f9 !important;">
                            <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-light border text-dark fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.78rem; border-radius: 8px; padding: 4px 10px;">
                                <i class="bi bi-eye text-primary"></i> View Details
                            </a>
                            @if(Auth::user()->hasRole(['admin', 'librarian']))
                                <div class="d-flex align-items-center gap-1">
                                    <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-light border text-secondary fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.78rem; border-radius: 8px; padding: 4px 8px;" title="Edit Book">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.78rem; border-radius: 8px; padding: 4px 8px;" onclick="confirmDeleteBook({{ $book->id }}, '{{ addslashes($book->title) }}', '{{ $book->book_code }}', {{ $book->copies?->count() ?? $book->total_copies ?? 1 }})" title="Delete Book">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="card border-0 p-5" style="background: #ffffff; border-radius: 18px; border: 1px solid #e2e8f0;">
                    <i class="bi bi-journal-x text-secondary mb-3" style="font-size: 3rem;"></i>
                    <h5 class="fw-bold text-dark">No Books Found</h5>
                    @if(!empty($hasActiveFilters))
                        <p class="text-secondary small mb-3">
                            No books match the selected search & academic filter criteria
                            @if(!empty($isStudent) && !empty($studentProgramName))
                                within your <strong>{{ $studentProgramName }}</strong> curriculum catalog.
                            @else
                                in the library catalog.
                            @endif
                        </p>
                        <div>
                            <a href="{{ route('books.index') }}" class="btn btn-sm btn-primary fw-semibold px-4 py-2" style="border-radius: 10px;">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset All Filters
                            </a>
                        </div>
                    @else
                        <p class="text-secondary small mb-0">
                            No books are currently listed in the catalog.
                        </p>
                    @endif
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination Footer -->
    @if(method_exists($books, 'links'))
    <div class="card border-0 p-3 mb-4" style="background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0;">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="text-secondary small font-monospace" style="color: #64748b; font-size: 0.88rem;">
                Showing {{ method_exists($books, 'firstItem') ? ($books->firstItem() ?? 0) : ($books->count() ? 1 : 0) }} to {{ method_exists($books, 'lastItem') ? ($books->lastItem() ?? 0) : $books->count() }} of {{ method_exists($books, 'total') ? $books->total() : $books->count() }} entries
            </div>
            <div>
                {{ $books->appends(request()->query())->links('pagination.custom') }}
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Barcode & QR Scanner Modal -->
<div class="modal fade" id="barcodeScannerModal" tabindex="-1" aria-labelledby="barcodeScannerModalLabel" aria-hidden="true" style="backdrop-filter: blur(8px);">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-bottom p-4" style="background: linear-gradient(135deg, #1e293b, #0f172a); color: #ffffff;">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: rgba(99, 102, 241, 0.2); border: 1px solid rgba(99, 102, 241, 0.4);">
                        <i class="bi bi-upc-scan text-primary" style="font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-white mb-0" id="barcodeScannerModalLabel">Book Barcode Scanner</h5>
                        <small class="text-white-50" style="font-size: 0.75rem;">Scan book ISBN, copy barcode (e.g., BK-001-CP1), or QR code</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Nav Tabs for Scanner Type -->
                <ul class="nav nav-pills nav-fill mb-3 gap-2" id="scannerModeTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold py-2" id="camera-scan-tab" data-bs-toggle="pill" data-bs-target="#camera-scan-pane" type="button" role="tab" style="border-radius: 12px; font-size: 0.88rem;">
                            <i class="bi bi-camera-video-fill me-1"></i> Webcam / Camera Scanner
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold py-2" id="usb-scan-tab" data-bs-toggle="pill" data-bs-target="#usb-scan-pane" type="button" role="tab" style="border-radius: 12px; font-size: 0.88rem;">
                            <i class="bi bi-upc me-1"></i> USB Hardware Scanner
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="scannerModeTabContent">
                    <!-- Tab 1: Camera Scanner -->
                    <div class="tab-pane fade show active text-center" id="camera-scan-pane" role="tabpanel">
                        <div id="barcode-scanner-reader" class="rounded-4 overflow-hidden mx-auto position-relative" style="width: 100%; max-width: 480px; min-height: 280px; background: #0f172a; border: 2px dashed #4f46e5; display: flex; align-items: center; justify-content: center;">
                            <div id="camera-placeholder" class="text-white p-4">
                                <i class="bi bi-camera text-primary mb-2" style="font-size: 2.5rem;"></i>
                                <p class="mb-2 fw-semibold">Camera is ready</p>
                                <button type="button" class="btn btn-primary btn-sm fw-bold px-3 rounded-pill" onclick="startBarcodeScanner()">
                                    <i class="bi bi-play-circle-fill me-1"></i> Start Camera Scan
                                </button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center align-items-center gap-2 mt-3 flex-wrap">
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill fw-semibold" id="stopScannerBtn" onclick="stopBarcodeScanner()" style="display: none;">
                                <i class="bi bi-stop-circle me-1"></i> Stop Camera
                            </button>
                            <span class="badge bg-light text-dark border small p-2" style="font-size: 0.78rem;">
                                <i class="bi bi-info-circle text-primary me-1"></i>Point camera at the ISBN barcode or Copy QR sticker
                            </span>
                        </div>
                    </div>

                    <!-- Tab 2: USB Scanner Mode -->
                    <div class="tab-pane fade" id="usb-scan-pane" role="tabpanel">
                        <div class="p-4 rounded-4 text-center" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="mb-3">
                                <i class="bi bi-upc-scan text-indigo mb-2" style="font-size: 3rem; color: #4f46e5;"></i>
                                <h6 class="fw-bold text-dark mb-1">USB Scanner Laser Wedge Active</h6>
                                <p class="text-secondary small mb-3">Plug in your handheld barcode scanner and scan the book barcode sticker.</p>
                            </div>
                            <div class="position-relative mx-auto" style="max-width: 420px;">
                                <input type="text" id="usbScannerInput" class="form-control form-control-lg text-center font-monospace fw-bold" placeholder="Waiting for barcode swipe..." style="height: 52px; border-radius: 12px; border: 2px solid #6366f1; letter-spacing: 1px;" autofocus>
                            </div>
                            <small class="text-muted d-block mt-2" style="font-size: 0.75rem;">The scanner will automatically submit upon detection.</small>
                        </div>
                    </div>
                </div>

                <!-- Scan Feedback Banner -->
                <div id="scanResultFeedback" class="mt-3 p-3 rounded-3" style="display: none; background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 1.2rem;"></i>
                            <div>
                                <span class="fw-bold text-dark d-block" id="scanDetectedText">Barcode Detected:</span>
                                <small class="text-muted font-monospace" id="scanDetectedCode"></small>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-success fw-bold px-3 rounded-pill" id="scanProceedBtn">
                            Search Now <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top p-3 bg-light">
                <button type="button" class="btn btn-sm btn-secondary fw-semibold rounded-pill px-3" data-bs-dismiss="modal" onclick="stopBarcodeScanner()">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Import Modal -->
@if(Auth::user()->hasRole(['admin', 'librarian']))
<div class="modal fade" id="bulkImportModal" tabindex="-1" aria-labelledby="bulkImportModalLabel" aria-hidden="true" style="backdrop-filter: blur(8px);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="background: #ffffff; border-radius: 18px; box-shadow: 0 20px 40px rgba(0,0,0,0.15);">
            <div class="modal-header border-bottom p-4" style="border-color: #f1f5f9 !important;">
                <h5 class="modal-title fw-extrabold text-dark" id="bulkImportModalLabel">
                    <i class="bi bi-file-earmark-spreadsheet-fill text-success me-2"></i>Bulk Import Books
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('books.bulk-import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <p class="text-secondary small mb-3">Upload a CSV file containing catalog entries. The CSV should contain columns: <code>Book Code, ISBN, Title, Subtitle, Author, Publisher, Subject, Category, Edition, Language, Year, Description, Keywords, Total Copies</code>.</p>
                    
                    <div class="mb-3">
                        <label for="csv_file" class="form-label small fw-bold text-dark">Select CSV File</label>
                        <input class="form-control" type="file" id="csv_file" name="csv_file" accept=".csv" required style="border-radius: 10px;">
                    </div>
                </div>
                <div class="modal-footer border-top p-3" style="border-color: #f1f5f9 !important;">
                    <button type="button" class="btn btn-sm btn-light fw-bold" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary fw-bold px-4">Start Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Book Confirmation Modal -->
<div class="modal fade" id="deleteBookModal" tabindex="-1" aria-labelledby="deleteBookModalLabel" aria-hidden="true" style="backdrop-filter: blur(8px);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="background: #ffffff; border-radius: 18px; box-shadow: 0 20px 40px rgba(0,0,0,0.15);">
            <div class="modal-header border-bottom p-4" style="border-color: #f1f5f9 !important;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(239, 68, 68, 0.12); color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
                        <i class="bi bi-trash3-fill"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="deleteBookModalLabel">Delete Book</h5>
                        <p class="text-secondary small mb-0">Permanently remove book from library catalog</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="deleteBookForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="modal-body p-4">
                    <p class="text-dark mb-2">Are you sure you want to remove <strong id="deleteBookTitle">this book</strong> from the catalog?</p>
                    
                    <div class="mb-3 p-2 px-3 rounded-2 d-flex align-items-center justify-content-between" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                        <span class="small text-muted font-monospace"><i class="bi bi-tag me-1"></i>Book Code: <strong id="deleteBookCode" class="text-dark">---</strong></span>
                        <span class="badge bg-secondary-subtle text-secondary font-monospace" id="deleteBookCopiesCount">1 Copy</span>
                    </div>

                    <div class="p-3 mb-2 rounded-3" style="background: #fef2f2; border: 1px solid #fee2e2;">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-exclamation-triangle-fill text-danger mt-1"></i>
                            <div class="small text-danger">
                                <strong>Warning:</strong> This action will delete the book catalog record and all associated copy barcode records. Any past completed borrow records will be purged. This action cannot be undone.
                            </div>
                        </div>
                    </div>
                    <div class="small text-muted mt-2" style="font-size: 0.76rem;">
                        <i class="bi bi-info-circle me-1 text-primary"></i> Books with copies currently checked out to patrons cannot be removed until returned.
                    </div>
                </div>
                <div class="modal-footer border-top p-3" style="border-color: #f1f5f9 !important;">
                    <button type="button" class="btn btn-sm btn-light fw-bold px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-danger fw-bold px-4 d-inline-flex align-items-center gap-2">
                        <i class="bi bi-trash-fill"></i> Permanently Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    let html5QrCode = null;
    let isScannerRunning = false;

    // Beep sound generator for barcode scan feedback
    function playScanBeep() {
        try {
            const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(1200, audioCtx.currentTime); // High pleasant pitch
            gain.gain.setValueAtTime(0.2, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.15);
            osc.connect(gain);
            gain.connect(audioCtx.destination);
            osc.start();
            osc.stop(audioCtx.currentTime + 0.15);
        } catch(e) {
            console.debug('Audio beep unavailable:', e);
        }
    }

    function handleDetectedBarcode(decodedText) {
        playScanBeep();
        const cleanCode = decodedText.trim();

        // Display feedback banner
        const feedback = document.getElementById('scanResultFeedback');
        const codeDisplay = document.getElementById('scanDetectedCode');
        const proceedBtn = document.getElementById('scanProceedBtn');

        if (codeDisplay) codeDisplay.innerText = cleanCode;
        if (feedback) feedback.style.display = 'block';

        // Auto populate search input
        const searchInput = document.getElementById('catalogSearchInput');
        if (searchInput) searchInput.value = cleanCode;

        // Stop camera if running
        stopBarcodeScanner();

        // Perform instant API lookup or form submission
        proceedBtn.onclick = function() {
            executeSearchWithBarcode(cleanCode);
        };

        // Quick auto-redirect if single exact match found
        fetch(`{{ route('books.barcode-lookup') }}?code=${encodeURIComponent(cleanCode)}`)
            .then(res => res.json())
            .then(data => {
                if (data && data.success && data.url) {
                    if (codeDisplay) {
                        codeDisplay.innerHTML = `<strong>${cleanCode}</strong> — <em>${data.book.title}</em> (${data.match_type})`;
                    }
                    setTimeout(() => {
                        window.location.href = data.url;
                    }, 600);
                } else {
                    setTimeout(() => {
                        executeSearchWithBarcode(cleanCode);
                    }, 500);
                }
            })
            .catch(() => {
                setTimeout(() => {
                    executeSearchWithBarcode(cleanCode);
                }, 500);
            });
    }

    function executeSearchWithBarcode(barcode) {
        const modalEl = document.getElementById('barcodeScannerModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();

        const form = document.getElementById('catalogSearchForm');
        const input = document.getElementById('catalogSearchInput');
        if (input && form) {
            input.value = barcode;
            form.submit();
        }
    }

    function startBarcodeScanner() {
        const placeholder = document.getElementById('camera-placeholder');
        if (placeholder) placeholder.style.display = 'none';
        const stopBtn = document.getElementById('stopScannerBtn');
        if (stopBtn) stopBtn.style.display = 'inline-block';

        if (!html5QrCode) {
            html5QrCode = new Html5Qrcode("barcode-scanner-reader", {
                experimentalFeatures: { useBarCodeDetectorIfSupported: true },
                verbose: false
            });
        }

        const config = { 
            fps: 30, 
            qrbox: function(viewfinderWidth, viewfinderHeight) {
                return {
                    width: Math.min(Math.floor(viewfinderWidth * 0.92), 340),
                    height: Math.min(Math.floor(viewfinderHeight * 0.65), 180)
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

        Html5Qrcode.getCameras().then(cameras => {
            if (cameras && cameras.length) {
                // Prefer rear / back camera if on mobile
                let selectedCam = cameras[cameras.length - 1].id;
                for (let c of cameras) {
                    if (c.label.toLowerCase().includes('back') || c.label.toLowerCase().includes('rear')) {
                        selectedCam = c.id;
                        break;
                    }
                }

                html5QrCode.start(
                    selectedCam,
                    config,
                    (decodedText, decodedResult) => {
                        handleDetectedBarcode(decodedText);
                    },
                    (errorMessage) => {
                        // Continuous scanning log, ignore per-frame parse misses
                    }
                ).then(() => {
                    isScannerRunning = true;
                }).catch(err => {
                    console.error("Camera start failed:", err);
                    alert("Could not access camera. Please verify camera permissions or use the USB Hardware Scanner tab.");
                    resetCameraUI();
                });
            } else {
                alert("No cameras detected on this device. Please use the USB Scanner tab.");
                resetCameraUI();
            }
        }).catch(err => {
            console.error("Error getting cameras:", err);
            alert("Camera device access failed. Please use the USB Scanner tab.");
            resetCameraUI();
        });
    }

    function stopBarcodeScanner() {
        if (html5QrCode && isScannerRunning) {
            html5QrCode.stop().then(() => {
                isScannerRunning = false;
                resetCameraUI();
            }).catch(err => {
                console.debug("Error stopping scanner:", err);
                resetCameraUI();
            });
        } else {
            resetCameraUI();
        }
    }

    function resetCameraUI() {
        const placeholder = document.getElementById('camera-placeholder');
        if (placeholder) placeholder.style.display = 'block';
        const stopBtn = document.getElementById('stopScannerBtn');
        if (stopBtn) stopBtn.style.display = 'none';
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Stop scanner when modal closes
        const modalEl = document.getElementById('barcodeScannerModal');
        if (modalEl) {
            modalEl.addEventListener('hidden.bs.modal', function() {
                stopBarcodeScanner();
                const feedback = document.getElementById('scanResultFeedback');
                if (feedback) feedback.style.display = 'none';
            });

            modalEl.addEventListener('shown.bs.modal', function() {
                // Focus USB input when opening modal
                const usbInput = document.getElementById('usbScannerInput');
                if (usbInput) usbInput.focus();
            });
        }

        // USB scanner input handler
        const usbInput = document.getElementById('usbScannerInput');
        if (usbInput) {
            usbInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const code = this.value.trim();
                    if (code) {
                        handleDetectedBarcode(code);
                    }
                }
            });
        }

        // Tab switches inside modal
        const usbTab = document.getElementById('usb-scan-tab');
        if (usbTab) {
            usbTab.addEventListener('shown.bs.tab', function() {
                stopBarcodeScanner();
                const usbInput = document.getElementById('usbScannerInput');
                if (usbInput) {
                    usbInput.focus();
                    usbInput.select();
                }
            });
        }

        const cameraTab = document.getElementById('camera-scan-tab');
        if (cameraTab) {
            cameraTab.addEventListener('shown.bs.tab', function() {
                startBarcodeScanner();
            });
        }

        // Dynamic Chaining for Academic Filters (Department -> Program & Semester)
        const deptSelect = document.getElementById('filterDepartment');
        const progSelect = document.getElementById('filterProgram');
        const semSelect = document.getElementById('filterSemester');
        const semLabel = document.getElementById('filterSemesterLabel');

        const allPrograms = [
            @foreach($programs as $p)
                { id: "{{ $p->id }}", name: "{{ $p->name }}", department_id: "{{ $p->department_id }}" },
            @endforeach
        ];

        const allSemesters = [
            @foreach($semesters->filter(fn($s) => $s->order_index <= 6)->sortBy('order_index') as $s)
                { id: "{{ $s->id }}", name: "{{ $s->name }}", order: {{ $s->order_index }} },
            @endforeach
        ];

        const romanSemesters = [
            @php $romanLabels = [1 => 'I', 2 => 'II', 3 => 'III']; @endphp
            @foreach($semesters->filter(fn($s) => $s->order_index <= 3)->sortBy('order_index') as $s)
                { id: "{{ $s->id }}", name: "{{ $romanLabels[$s->order_index] ?? $s->name }}", order: {{ $s->order_index }} },
            @endforeach
        ];

        const initialSelectedProg = "{{ $selectedProgram ?? 'all' }}";
        const initialSelectedSem = "{{ $selectedSemester ?? 'all' }}";

        function renderAcademicOptions(isUserChange = false) {
            if (!deptSelect || !progSelect || !semSelect) return;

            const selectedDeptVal = deptSelect.value;
            const currentProgVal = isUserChange ? 'all' : (progSelect.value || initialSelectedProg);
            const currentSemVal = isUserChange ? 'all' : (semSelect.value || initialSelectedSem);

            // Determine matching programs
            let targetPrograms = allPrograms;
            if (selectedDeptVal && selectedDeptVal !== 'all') {
                const filtered = allPrograms.filter(p => String(p.department_id) === String(selectedDeptVal));
                if (filtered.length > 0) {
                    targetPrograms = filtered;
                }
            }

            // Determine if health department is selected
            const selectedText = deptSelect.options[deptSelect.selectedIndex]?.text?.toLowerCase() || '';
            const isHealth = selectedText.includes('health') || selectedText.includes('pharm') || selectedText.includes('radio');

            // 1. Update Semester Label
            if (semLabel) {
                semLabel.innerHTML = isHealth 
                    ? '<i class="bi bi-calendar3 text-primary me-1"></i>Year / Semester'
                    : '<i class="bi bi-calendar3 text-primary me-1"></i>Semester';
            }

            // 2. Populate Programs from database
            const defaultProgOption = '<option value="all">All Programs</option>';
            const progOptionsHtml = targetPrograms.map(p => {
                const isSelected = (!isUserChange && String(currentProgVal) === String(p.id)) ? 'selected' : '';
                return `<option value="${p.id}" ${isSelected}>${p.name}</option>`;
            }).join('');
            progSelect.innerHTML = defaultProgOption + progOptionsHtml;

            // 3. Populate Semesters
            const targetSemesters = isHealth ? romanSemesters : allSemesters;
            const defaultSemOption = isHealth 
                ? '<option value="all">All Years / Semesters</option>'
                : '<option value="all">All Semesters</option>';
            const semOptionsHtml = targetSemesters.map(s => {
                const isSelected = (!isUserChange && String(currentSemVal) === String(s.id)) ? 'selected' : '';
                return `<option value="${s.id}" ${isSelected}>${s.name}</option>`;
            }).join('');
            semSelect.innerHTML = defaultSemOption + semOptionsHtml;

            // 4. Set final value
            if (!isUserChange) {
                if (currentProgVal && targetPrograms.some(p => String(p.id) === String(currentProgVal))) {
                    progSelect.value = currentProgVal;
                } else {
                    progSelect.value = 'all';
                }

                if (currentSemVal && targetSemesters.some(s => String(s.id) === String(currentSemVal))) {
                    semSelect.value = currentSemVal;
                } else {
                    semSelect.value = 'all';
                }
            } else {
                progSelect.value = 'all';
                semSelect.value = 'all';
            }
        }

        @if(empty($isStudent))
        if (deptSelect) {
            deptSelect.addEventListener('change', () => renderAcademicOptions(true));
            // Initialize on page load (preserves selection from URL query parameters)
            renderAcademicOptions(false);
        }
        @endif
    });

    // Delete Book confirmation modal handler
    function confirmDeleteBook(id, title, code, copiesCount) {
        const form = document.getElementById('deleteBookForm');
        const titleEl = document.getElementById('deleteBookTitle');
        const codeEl = document.getElementById('deleteBookCode');
        const copiesEl = document.getElementById('deleteBookCopiesCount');

        if (form) form.action = `/books/${id}`;
        if (titleEl) titleEl.innerText = `"${title}"`;
        if (codeEl) codeEl.innerText = code || 'N/A';
        if (copiesEl) copiesEl.innerText = `${copiesCount} ${copiesCount === 1 ? 'Copy' : 'Copies'}`;

        const modalEl = document.getElementById('deleteBookModal');
        if (modalEl) {
            const modal = new bootstrap.Modal(modalEl);
            modal.show();
        }
    }
</script>
@endsection

