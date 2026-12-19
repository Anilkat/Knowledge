@extends('layouts.app')
@section('title', 'Enrolled Students')

@section('content')
<style>
    .filter-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px 22px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03);
    }
    .filter-label {
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #475569;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .filter-select {
        height: 42px;
        border-radius: 10px;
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
    .filter-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.76rem;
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

<div class="row mb-3 animate-in">
    <div class="col-12 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <!-- <h2 class="h4 mb-1" style="font-weight: 800; color: var(--text-primary);">
                <i class="bi bi-mortarboard text-primary me-2"></i>Enrolled Students
            </h2> -->
            <!-- <p class="text-secondary small mb-0">Browse and filter students enrolled across academic departments, programs, and semesters.</p> -->
        </div>
    </div>
</div>

@if(isset($enrolledPrograms) && $enrolledPrograms->isNotEmpty())
    <div class="mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2 animate-in">
        <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill" style="background: rgba(79, 70, 229, 0.08); border: 1px solid rgba(79, 70, 229, 0.2);">
            <i class="bi bi-mortarboard-fill text-primary"></i>
            <span class="small fw-bold text-primary">
                Enrolled Program: {{ $enrolledPrograms->pluck('name')->join(', ') }}
            </span>
        </div>
        <span class="badge bg-secondary-subtle text-secondary font-monospace" style="font-size: 0.78rem;">
            Showing students in your enrolled academic program
        </span>
    </div>
@endif

<!-- Academic Filter Card (Department, Program, Semester) -->
<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="filter-card">
            <form action="{{ route('staff.students.index') }}" method="GET" id="studentFilterForm" class="row g-3 align-items-end">
                <!-- Department Selection (Engineering, Health, All) -->
                <div class="col-lg-3 col-md-6">
                    <label class="filter-label"><i class="bi bi-building text-primary"></i> Department</label>
                    <select name="department_id" id="filterDepartment" class="filter-select form-select form-select-sm w-100">
                        @if($departments->count() > 1)
                            <option value="all" {{ empty($departmentId) || $departmentId === 'all' ? 'selected' : '' }}>All Departments</option>
                        @endif
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ (string)$departmentId === (string)$dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Program Selection (Dynamically populated based on Department) -->
                <div class="col-lg-4 col-md-6">
                    <label class="filter-label"><i class="bi bi-journal-bookmark text-primary"></i> Program</label>
                    <select name="program_id" id="filterProgram" class="filter-select form-select form-select-sm w-100">
                        @if($programs->count() > 1)
                            <option value="all" {{ empty($programId) || $programId === 'all' ? 'selected' : '' }}>All Programs</option>
                        @endif
                        @foreach($programs as $prog)
                            <option value="{{ $prog->id }}" {{ (string)$programId === (string)$prog->id ? 'selected' : '' }}>
                                {{ $prog->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Semester Selection (Dynamically labeled Semester or Year/Semester) -->
                <div class="col-lg-3 col-md-6">
                    <label class="filter-label" id="filterSemesterLabel"><i class="bi bi-calendar3 text-primary"></i> Semester</label>
                    <select name="semester_id" id="filterSemester" class="filter-select form-select form-select-sm w-100">
                        <option value="all" {{ empty($semesterId) || $semesterId === 'all' ? 'selected' : '' }}>All Semesters</option>
                        @foreach($semesters as $sem)
                            <option value="{{ $sem->id }}" {{ (string)$semesterId === (string)$sem->id ? 'selected' : '' }}>
                                {{ $sem->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="col-lg-2 col-md-6 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-primary flex-grow-1 fw-bold" style="height: 42px; border-radius: 10px;">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    <a href="{{ route('staff.students.index') }}" class="btn btn-sm btn-outline-secondary fw-semibold d-inline-flex align-items-center justify-content-center" style="height: 42px; border-radius: 10px; padding: 0 14px;" title="Reset filters">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Active Filter Feedback Bar -->
@php
    $hasActiveFilters = (!empty($departmentId) && $departmentId !== 'all' && $departments->count() > 1)
        || (!empty($programId) && $programId !== 'all' && $programs->count() > 1)
        || (!empty($semesterId) && $semesterId !== 'all');
@endphp

@if($hasActiveFilters)
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 p-3 mb-4 rounded-3" style="background: rgba(37, 99, 235, 0.05); border: 1px solid rgba(37, 99, 235, 0.15);">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="small fw-bold text-dark me-1"><i class="bi bi-funnel-fill text-primary me-1"></i>Active Filters:</span>
            
            @if(!empty($departmentId) && $departmentId !== 'all')
                @php $activeDept = $departments->firstWhere('id', $departmentId); @endphp
                <span class="filter-badge-pill">
                    <i class="bi bi-building me-1"></i>Dept: {{ $activeDept?->name ?? $departmentId }}
                    <a href="{{ route('staff.students.index', array_filter(request()->except(['department_id', 'department']))) }}" title="Remove department filter">✕</a>
                </span>
            @endif

            @if(!empty($programId) && $programId !== 'all')
                @php $activeProg = $programs->firstWhere('id', $programId); @endphp
                <span class="filter-badge-pill">
                    <i class="bi bi-journal-bookmark me-1"></i>Program: {{ $activeProg?->name ?? $programId }}
                    <a href="{{ route('staff.students.index', array_filter(request()->except(['program_id', 'program']))) }}" title="Remove program filter">✕</a>
                </span>
            @endif

            @if(!empty($semesterId) && $semesterId !== 'all')
                @php 
                    $activeSem = $semesters->firstWhere('id', $semesterId);
                    $isHealthActive = !empty($activeDept) && str_contains(strtolower($activeDept->name), 'health');
                    $romanLabels = [1 => 'I', 2 => 'II', 3 => 'III'];
                    $displaySemName = ($isHealthActive && $activeSem && isset($romanLabels[$activeSem->order_index]))
                        ? $romanLabels[$activeSem->order_index]
                        : ($activeSem?->name ?? $semesterId);
                @endphp
                <span class="filter-badge-pill">
                    <i class="bi bi-calendar3 me-1"></i>{{ $isHealthActive ? 'Year' : 'Semester' }}: {{ $displaySemName }}
                    <a href="{{ route('staff.students.index', array_filter(request()->except(['semester_id', 'semester']))) }}" title="Remove semester filter">✕</a>
                </span>
            @endif

            <span class="badge bg-secondary-subtle text-secondary ms-2" style="font-size: 0.78rem;">
                {{ $students->total() }} matching {{ Str::plural('student', $students->total()) }}
            </span>
        </div>
        <a href="{{ route('staff.students.index') }}" class="btn btn-sm btn-outline-secondary fw-semibold" style="font-size: 0.8rem; border-radius: 8px;">
            <i class="bi bi-x-circle me-1"></i> Clear All
        </a>
    </div>
@endif

<!-- Students Table -->
<div class="row g-4 animate-in">
    <div class="col-12">
        <div class="glass-card p-4" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr style="border-bottom: 2px solid #e2e8f0;">
                            <th style="color: #64748b; font-size: 0.78rem; text-transform: uppercase;">Student</th>
                            <th style="color: #64748b; font-size: 0.78rem; text-transform: uppercase;">Student ID / Code</th>
                            <th style="color: #64748b; font-size: 0.78rem; text-transform: uppercase;">Department & Program</th>
                            <th style="color: #64748b; font-size: 0.78rem; text-transform: uppercase;">Semester / Year</th>
                            <th style="color: #64748b; font-size: 0.78rem; text-transform: uppercase;">Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                        @php
                            $studentIdCode = $student->student_id ?? ($student->student?->student_id ?? ($student->member_id ?? ('STU-' . str_pad($student->id, 5, '0', STR_PAD_LEFT))));
                            $studentDeptName = $student->department ?? ($student->student?->department ?? 'General');
                            $studentSemName = $student->semester ?? ($student->student?->semester ?? '—');
                        @endphp
                        <tr>
                            <td class="align-middle">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary-subtle text-primary border border-primary-subtle rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 38px; height: 38px; font-weight: 700; font-size: 0.9rem;">
                                        {{ strtoupper(substr($student->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold" style="color: #0f172a;">{{ $student->name }}</div>
                                        <small class="text-muted" style="font-size: 0.72rem;">{{ $student->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="align-middle text-secondary font-monospace" style="font-weight: 600; font-size: 0.85rem;">
                                {{ $studentIdCode }}
                            </td>
                            <td class="align-middle">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1" style="font-size: 0.76rem; font-weight: 600;">
                                    {{ $studentDeptName }}
                                </span>
                            </td>
                            <td class="align-middle">
                                <span class="badge bg-secondary-subtle text-secondary border px-2.5 py-1 font-monospace" style="font-size: 0.76rem; font-weight: 600;">
                                    {{ $studentSemName }}
                                </span>
                            </td>
                            <td class="align-middle text-secondary small">{{ $student->email }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-mortarboard mb-2 d-block text-secondary" style="font-size: 2.2rem; opacity: 0.5;"></i>
                                <div class="fw-bold">No enrolled students found matching the selected academic criteria.</div>
                                <div class="small text-muted mt-1">Try resetting the filters to view all enrolled students.</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="py-3 px-3" style="border-top: 1px solid #e2e8f0; background: #f8fafc;">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                    <div class="text-secondary small font-monospace">
                                        Showing <span class="fw-bold text-dark">{{ $students->firstItem() ?? 0 }}</span> to <span class="fw-bold text-dark">{{ $students->lastItem() ?? 0 }}</span> of <span class="fw-bold text-dark">{{ $students->total() }}</span> students
                                    </div>
                                    <div>
                                        {{ $students->appends(request()->query())->links('pagination::bootstrap-5') }}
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

<!-- Dynamic Cascading Academic Dropdowns JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deptSelect = document.getElementById('filterDepartment');
        const progSelect = document.getElementById('filterProgram');
        const semSelect = document.getElementById('filterSemester');
        const semLabel = document.getElementById('filterSemesterLabel');

        @php
            $engDeptObj = $departments->firstWhere('name', 'Engineering');
            $healthDeptObj = $departments->firstWhere('name', 'Health');
        @endphp

        const engDeptId = "{{ $engDeptObj?->id ?? '' }}";
        const healthDeptId = "{{ $healthDeptObj?->id ?? '' }}";

        const academicConfig = {
            engineering: {
                programs: [
                    @foreach($programs->filter(fn($p) => $p->department_id == ($engDeptObj?->id ?? -1)) as $p)
                        { id: "{{ $p->id }}", name: "{{ $p->name }}" },
                    @endforeach
                ],
                semesters: [
                    @foreach($semesters->filter(fn($s) => $s->order_index <= 6)->sortBy('order_index') as $s)
                        { id: "{{ $s->id }}", name: "{{ $s->name }}" },
                    @endforeach
                ],
                semesterLabel: '<i class="bi bi-calendar3 text-primary"></i> Semester'
            },
            health: {
                programs: [
                    @foreach($programs->filter(fn($p) => $p->department_id == ($healthDeptObj?->id ?? -1)) as $p)
                        { id: "{{ $p->id }}", name: "{{ $p->name }}" },
                    @endforeach
                ],
                semesters: [
                    @php $romanLabels = [1 => 'I', 2 => 'II', 3 => 'III']; @endphp
                    @foreach($semesters->filter(fn($s) => $s->order_index <= 3)->sortBy('order_index') as $s)
                        { id: "{{ $s->id }}", name: "{{ $romanLabels[$s->order_index] ?? $s->name }}" },
                    @endforeach
                ],
                semesterLabel: '<i class="bi bi-calendar3 text-primary"></i> Year / Semester'
            },
            all: {
                programs: [
                    @foreach($programs as $p)
                        { id: "{{ $p->id }}", name: "{{ $p->name }}" },
                    @endforeach
                ],
                semesters: [
                    @foreach($semesters->filter(fn($s) => $s->order_index <= 6)->sortBy('order_index') as $s)
                        { id: "{{ $s->id }}", name: "{{ $s->name }}" },
                    @endforeach
                ],
                semesterLabel: '<i class="bi bi-calendar3 text-primary"></i> Semester'
            }
        };

        const initialSelectedProg = "{{ $programId ?? 'all' }}";
        const initialSelectedSem = "{{ $semesterId ?? 'all' }}";

        function renderAcademicOptions(isUserChange = false) {
            if (!deptSelect || !progSelect || !semSelect) return;

            const selectedDeptVal = deptSelect.value;
            const currentProgVal = isUserChange ? 'all' : (progSelect.value || initialSelectedProg);
            const currentSemVal = isUserChange ? 'all' : (semSelect.value || initialSelectedSem);

            let schemaKey = 'all';
            if (String(selectedDeptVal) === String(engDeptId) || selectedDeptVal.toLowerCase() === 'engineering') {
                schemaKey = 'engineering';
            } else if (String(selectedDeptVal) === String(healthDeptId) || selectedDeptVal.toLowerCase() === 'health') {
                schemaKey = 'health';
            }

            const schema = academicConfig[schemaKey] || academicConfig.all;

            // 1. Update Semester Label
            if (semLabel && schema.semesterLabel) {
                semLabel.innerHTML = schema.semesterLabel;
            }

            // 2. Populate Programs
            const defaultProgOption = schema.programs.length > 1 ? '<option value="all">All Programs</option>' : '';
            const progOptionsHtml = schema.programs.map(p => {
                const isSelected = (!isUserChange && String(currentProgVal) === String(p.id)) ? 'selected' : '';
                return `<option value="${p.id}" ${isSelected}>${p.name}</option>`;
            }).join('');
            progSelect.innerHTML = defaultProgOption + progOptionsHtml;

            // 3. Populate Semesters
            const defaultSemOption = schemaKey === 'health' 
                ? '<option value="all">All Years / Semesters</option>'
                : '<option value="all">All Semesters</option>';
            const semOptionsHtml = schema.semesters.map(s => {
                const isSelected = (!isUserChange && String(currentSemVal) === String(s.id)) ? 'selected' : '';
                return `<option value="${s.id}" ${isSelected}>${s.name}</option>`;
            }).join('');
            semSelect.innerHTML = defaultSemOption + semOptionsHtml;

            // 4. Set final value
            if (!isUserChange) {
                if (currentProgVal && schema.programs.some(p => String(p.id) === String(currentProgVal))) {
                    progSelect.value = currentProgVal;
                } else if (schema.programs.length === 1) {
                    progSelect.value = schema.programs[0].id;
                } else {
                    progSelect.value = 'all';
                }

                if (currentSemVal && schema.semesters.some(s => String(s.id) === String(currentSemVal))) {
                    semSelect.value = currentSemVal;
                } else {
                    semSelect.value = 'all';
                }
            } else {
                progSelect.value = schema.programs.length === 1 ? schema.programs[0].id : 'all';
                semSelect.value = 'all';
            }
        }

        if (deptSelect) {
            deptSelect.addEventListener('change', () => renderAcademicOptions(true));
            // Initialize on page load (preserves selection from URL query parameters)
            renderAcademicOptions(false);
        }
    });
</script>
@endsection
