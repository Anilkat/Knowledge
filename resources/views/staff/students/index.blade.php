@extends('layouts.app')
@section('title', 'Student List')

@section('content')
<div class="row mb-4 animate-in">
    <div class="col-12">
        <h2 class="h4 mb-1" style="font-weight: 800; color: var(--text-primary);">
            <i class="bi bi-mortarboard text-primary"></i> Enrolled Students
        </h2>
        <p class="text-secondary mb-0">View students enrolled in your courses and their overall progress.</p>
    </div>
</div>

<div class="row mb-4 animate-in">
    <div class="col-12">
        <div class="glass-card p-3" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
            <form action="{{ route('staff.students.index') }}" method="GET" class="row g-3 align-items-end">
                <!-- Academic Program Selection -->
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-dark mb-1"><i class="bi bi-mortarboard me-1 text-primary"></i> Academic Program</label>
                    <select name="program_id" class="form-select form-select-sm" style="background: #f8fafc; border: 1px solid #cbd5e1; color: #0f172a; font-weight: 500;">
                        @foreach($programs as $program)
                            <option value="{{ $program->id }}" {{ $programId == $program->id ? 'selected' : '' }}>
                                {{ $program->name }} ({{ $program->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Semester Selection -->
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-dark mb-1"><i class="bi bi-calendar3 me-1 text-primary"></i> Semester</label>
                    <select name="semester_id" class="form-select form-select-sm" style="background: #f8fafc; border: 1px solid #cbd5e1; color: #0f172a; font-weight: 500;">
                        @foreach($semesters as $semester)
                            <option value="{{ $semester->id }}" {{ $semesterId == $semester->id ? 'selected' : '' }}>
                                {{ $semester->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Course Selection -->
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-dark mb-1"><i class="bi bi-book me-1 text-primary"></i> Course</label>
                    <select name="course_id" class="form-select form-select-sm" style="background: #f8fafc; border: 1px solid #cbd5e1; color: #0f172a; font-weight: 500;">
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ $courseId == $course->id ? 'selected' : '' }}>
                                {{ $course->code }} — {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100 fw-semibold" style="padding: 6px 14px;">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                    <a href="{{ route('staff.students.index') }}" class="btn btn-sm btn-outline-secondary fw-semibold" style="padding: 6px 14px;">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row g-4 animate-in">
    <div class="col-12">
        <div class="glass-card p-4" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr style="border-bottom: 2px solid #e2e8f0;">
                            <th style="color: #64748b; font-size: 0.8rem; text-transform: uppercase;">Student</th>
                            <th style="color: #64748b; font-size: 0.8rem; text-transform: uppercase;">Student ID / Code</th>
                            <th style="color: #64748b; font-size: 0.8rem; text-transform: uppercase;">Email</th>
                            <th style="color: #64748b; font-size: 0.8rem; text-transform: uppercase;" class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                        <tr>
                            <td class="align-middle">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white me-3" style="width: 38px; height: 38px; font-weight: 700; font-size: 0.9rem;">
                                        {{ strtoupper(substr($student->name, 0, 1)) }}
                                    </div>
                                    <div class="fw-bold" style="color: #0f172a;">{{ $student->name }}</div>
                                </div>
                            </td>
                            <td class="align-middle text-secondary" style="font-weight: 500;">{{ $student->member_id ?? ('STU-' . str_pad($student->id, 5, '0', STR_PAD_LEFT)) }}</td>
                            <td class="align-middle text-secondary">{{ $student->email }}</td>
                            <td class="align-middle text-end">
                                <a href="#" class="btn btn-sm btn-outline-primary fw-semibold" style="font-size: 0.8rem;">
                                    <i class="bi bi-graph-up"></i> View Progress
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">No students found for this course selection.</td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="py-3 px-3" style="border-top: 1px solid #e2e8f0; background: #f8fafc;">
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
@endsection
