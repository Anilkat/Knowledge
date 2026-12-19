@extends('layouts.app')
@section('title', 'Create Assignment')

@section('content')
<div class="row justify-content-center animate-in">
    <div class="col-lg-9 col-md-11">
        <div class="glass-card" style="border: 1px solid var(--border-subtle);">
            <div class="card-header border-bottom border-light-subtle p-4 d-flex align-items-center justify-content-between" style="background: transparent;">
                <div>
                    <h4 class="mb-1 fw-bold" style="color: var(--text-primary);"><i class="bi bi-plus-square text-primary me-2"></i> Create & Assign Assignment</h4>
                    <p class="text-secondary small mb-0">Select the target program and semester to assign coursework directly to enrolled students.</p>
                </div>
                <a href="{{ route('staff.assignments.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 8px;">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>
            
            <div class="card-body p-4">
                @if ($errors->any())
                <div class="alert alert-danger" style="background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.2); color: #ef4444;">
                    <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Please fix the following errors:</div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('staff.assignments.store') }}" method="POST" enctype="multipart/form-data" id="createAssignmentForm">
                    @csrf
                    
                    <!-- Assignment Title -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: var(--text-primary);">Assignment Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Surveying Field Work Report, Thermodynamics Problem Set 2" value="{{ old('title') }}" style="background: #ffffff; border: 1px solid #cbd5e1; color: var(--text-primary);" required>
                    </div>

                    <!-- Program & Semester Row -->
                    <div class="row">
                        <!-- Program Dropdown -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold" style="color: var(--text-primary);">
                                <i class="bi bi-mortarboard-fill text-primary me-1"></i> Academic Program <span class="text-danger">*</span>
                            </label>
                            <select name="program_id" id="programSelect" class="form-select" style="background: #ffffff; border: 1px solid #cbd5e1; color: var(--text-primary);" required>
                                <option value="">Select Academic Program...</option>
                                @php
                                    $groupedPrograms = $programs->groupBy(fn($p) => $p->department?->name ?? 'Other');
                                @endphp
                                @foreach($groupedPrograms as $deptName => $progs)
                                    <optgroup label="{{ $deptName }} Department">
                                        @foreach($progs as $prog)
                                            <option value="{{ $prog->id }}" 
                                                    data-dept="{{ strtolower($deptName) }}"
                                                    data-name="{{ strtolower($prog->name) }}"
                                                    {{ old('program_id') == $prog->id ? 'selected' : '' }}>
                                                {{ $prog->name }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>

                        <!-- Semester Dropdown -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold" id="semesterLabel" style="color: var(--text-primary);">
                                <i class="bi bi-calendar3 text-primary me-1"></i> Semester / Year <span class="text-danger">*</span>
                            </label>
                            <select name="semester_id" id="semesterSelect" class="form-select" style="background: #ffffff; border: 1px solid #cbd5e1; color: var(--text-primary);" required>
                                <option value="">Choose Semester...</option>
                                @foreach($semesters as $sem)
                                    <option value="{{ $sem->id }}" data-order="{{ $sem->order_index }}" {{ old('semester_id') == $sem->id ? 'selected' : '' }}>
                                        {{ $sem->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Course Dropdown -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: var(--text-primary);">
                            <i class="bi bi-book-fill text-primary me-1"></i> Course / Subject <span class="text-danger">*</span>
                        </label>
                        <select name="course_id" id="courseSelect" class="form-select" style="background: #ffffff; border: 1px solid #cbd5e1; color: var(--text-primary);" required>
                            <option value="">Select Program & Semester first...</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" 
                                        data-program="{{ $course->program_id }}" 
                                        data-semester="{{ $course->semester_id }}"
                                        {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->code }} - {{ $course->name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-secondary d-block mt-1">
                            <i class="bi bi-info-circle me-1"></i> Available courses update dynamically to match the selected Program and Semester.
                        </small>
                    </div>

                    <!-- Assign Target Students Card -->
                    <div class="mb-4 p-3 rounded-3" style="background: rgba(99, 102, 241, 0.05); border: 1px solid rgba(99, 102, 241, 0.2);">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="form-label fw-bold mb-0" style="color: var(--text-primary);">
                                <i class="bi bi-people-fill text-primary me-1"></i> Target Students
                            </label>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1 rounded-pill small" id="studentCountBadge">
                                <i class="bi bi-person-check-fill me-1"></i> <span id="studentCountText">Select program & semester</span>
                            </span>
                        </div>
                        
                        <div class="d-flex gap-4 mb-2 flex-wrap">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="target_mode" id="targetAll" value="all" {{ old('target_mode', 'all') === 'all' ? 'checked' : '' }} onchange="handleTargetModeChange()">
                                <label class="form-check-label fw-semibold" for="targetAll" style="color: var(--text-primary); cursor: pointer;">
                                    All Enrolled Students in this Program & Semester
                                </label>
                                <div class="text-secondary small">Every student admitted to this program and semester will automatically receive this assignment.</div>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="target_mode" id="targetSpecific" value="specific" {{ old('target_mode') === 'specific' ? 'checked' : '' }} onchange="handleTargetModeChange()">
                                <label class="form-check-label fw-semibold" for="targetSpecific" style="color: var(--text-primary); cursor: pointer;">
                                    Select Specific Student(s)
                                </label>
                                <div class="text-secondary small">Target only chosen individual students within this program and semester.</div>
                            </div>
                        </div>

                        <!-- Specific Student Selection List -->
                        <div id="specificStudentsBox" style="display: {{ old('target_mode') === 'specific' ? 'block' : 'none' }}; margin-top: 12px;">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="small fw-bold" style="color: var(--text-primary);">Select Students:</span>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0" style="font-size: 0.75rem;" onclick="selectAllVisibleStudents(true)">Select All</button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0" style="font-size: 0.75rem;" onclick="selectAllVisibleStudents(false)">Deselect All</button>
                                </div>
                            </div>
                            <div class="p-2 rounded-2" style="max-height: 220px; overflow-y: auto; background: #ffffff; border: 1px solid #cbd5e1;" id="studentsListWrapper">
                                @forelse($students as $st)
                                    <div class="form-check student-item py-1.5 px-2 border-bottom border-light-subtle" 
                                         data-dept="{{ strtolower($st->department ?? '') }}"
                                         data-sem="{{ strtolower($st->semester ?? '') }}">
                                        <input class="form-check-input student-chk" type="checkbox" name="assigned_student_ids[]" value="{{ $st->user_id }}" id="st_{{ $st->id }}"
                                               {{ is_array(old('assigned_student_ids')) && in_array($st->user_id, old('assigned_student_ids')) ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="st_{{ $st->id }}" style="cursor: pointer; color: var(--text-primary);">
                                            <strong style="color: var(--text-primary);">{{ $st->name }}</strong> <span class="text-secondary">(ID: {{ $st->student_id }})</span>
                                            <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle ms-1" style="font-size: 0.72rem;">{{ $st->department }} | {{ $st->semester }}</span>
                                        </label>
                                    </div>
                                @empty
                                    <div class="text-secondary small p-2 text-center">No enrolled students found in database.</div>
                                @endforelse
                                <div id="noMatchingStudentsNotice" class="text-secondary small p-2 text-center" style="display: none;">
                                    No students match the chosen Program and Semester.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Assignment Questions / Problems -->
                    <div class="mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <label class="form-label fw-semibold mb-0" style="color: var(--text-primary);">
                                <i class="bi bi-patch-question-fill text-primary me-1"></i> Assignment Question(s) / Problems <span class="text-danger">*</span>
                            </label>
                            <span class="text-secondary small">Enter Q1, Q2, numerical problems, or assignment tasks</span>
                        </div>
                        <textarea name="questions" class="form-control" rows="6" placeholder="Example:&#10;Q1. [12 Marks] Calculate the Reduced Levels (RL) using Height of Collimation method...&#10;Q2. [8 Marks] State five characteristics of contour lines on topographical maps...&#10;Q3. [5 Marks] Define Back Sight, Fore Sight and Intermediate Sight." style="background: #ffffff; border: 1px solid #cbd5e1; color: var(--text-primary);" required>{{ old('questions') }}</textarea>
                    </div>

                    <!-- Description / Instructions -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: var(--text-primary);">
                            <i class="bi bi-info-circle text-info me-1"></i> Instructions & Submission Guidelines (Optional)
                        </label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Detail submission requirements, accepted formats, reference chapters, or special instructions..." style="background: #ffffff; border: 1px solid #cbd5e1; color: var(--text-primary);">{{ old('description') }}</textarea>
                    </div>

                    <!-- Marks -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold" style="color: var(--text-primary);">Total Marks <span class="text-danger">*</span></label>
                            <input type="number" name="total_marks" class="form-control" step="0.5" min="0" value="{{ old('total_marks', 100) }}" style="background: #ffffff; border: 1px solid #cbd5e1; color: var(--text-primary);" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold" style="color: var(--text-primary);">Passing Marks <span class="text-danger">*</span></label>
                            <input type="number" name="passing_marks" class="form-control" step="0.5" min="0" value="{{ old('passing_marks', 40) }}" style="background: #ffffff; border: 1px solid #cbd5e1; color: var(--text-primary);" required>
                        </div>
                    </div>

                    <!-- Due Date & Attachment -->
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold" style="color: var(--text-primary);">Due Date & Time <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="due_date" class="form-control" value="{{ old('due_date') }}" style="background: #ffffff; border: 1px solid #cbd5e1; color: var(--text-primary);" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold" style="color: var(--text-primary);">Attachment / Problem Sheet (Optional)</label>
                            <input type="file" name="attachment" class="form-control" style="background: #ffffff; border: 1px solid #cbd5e1; color: var(--text-primary);">
                            <small class="text-secondary d-block mt-1">Accepts PDF, DOCX, ZIP, Images (up to 20MB)</small>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex justify-content-end gap-2 pt-2 border-top border-light-subtle">
                        <a href="{{ route('staff.assignments.index') }}" class="btn btn-outline-secondary px-4" style="border-radius: 8px;">Cancel</a>
                        <button type="submit" class="btn btn-primary-glow px-4" style="border-radius: 8px;">
                            <i class="bi bi-send-fill me-1"></i> Save & Assign Assignment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const programSelect = document.getElementById('programSelect');
    const semesterSelect = document.getElementById('semesterSelect');
    const semesterLabel = document.getElementById('semesterLabel');
    const courseSelect = document.getElementById('courseSelect');
    const studentCountBadge = document.getElementById('studentCountBadge');
    const studentCountText = document.getElementById('studentCountText');
    const studentItems = document.querySelectorAll('.student-item');
    const noMatchingNotice = document.getElementById('noMatchingStudentsNotice');

    // Store all course options initially
    const allCourseOptions = Array.from(courseSelect.options).filter(opt => opt.value !== "");

    function updateCourseDropdown() {
        const selectedProg = programSelect.value;
        const selectedSem = semesterSelect.value;

        // Reset course options
        courseSelect.innerHTML = '';

        if (!selectedProg && !selectedSem) {
            courseSelect.innerHTML = '<option value="">Select Program & Semester first...</option>';
            return;
        }

        const filtered = allCourseOptions.filter(opt => {
            const optProg = opt.getAttribute('data-program');
            const optSem = opt.getAttribute('data-semester');
            const matchProg = !selectedProg || String(optProg) === String(selectedProg);
            const matchSem = !selectedSem || String(optSem) === String(selectedSem);
            return matchProg && matchSem;
        });

        if (filtered.length > 0) {
            courseSelect.innerHTML = '<option value="">Select Course (' + filtered.length + ' available)...</option>';
            filtered.forEach(opt => {
                const clone = opt.cloneNode(true);
                courseSelect.appendChild(clone);
            });
        } else {
            // Fallback: if no courses match both, try matching program
            const progOnly = allCourseOptions.filter(opt => String(opt.getAttribute('data-program')) === String(selectedProg));
            if (progOnly.length > 0) {
                courseSelect.innerHTML = '<option value="">Choose Course in this Program...</option>';
                progOnly.forEach(opt => courseSelect.appendChild(opt.cloneNode(true)));
            } else {
                courseSelect.innerHTML = '<option value="">No specific course found for this combination</option>';
            }
        }

        // Restore old course_id if valid
        const oldCourse = "{{ old('course_id') }}";
        if (oldCourse && Array.from(courseSelect.options).some(o => o.value === oldCourse)) {
            courseSelect.value = oldCourse;
        }
    }

    function updateSemesterLabelsAndOptions() {
        const selectedOption = programSelect.selectedOptions[0];
        const dept = selectedOption ? (selectedOption.getAttribute('data-dept') || '') : '';
        const isHealth = dept.includes('health') || (selectedOption && (selectedOption.text.toLowerCase().includes('pharm') || selectedOption.text.toLowerCase().includes('radio')));

        const romanMap = { 1: 'Year I', 2: 'Year II', 3: 'Year III' };

        Array.from(semesterSelect.options).forEach(opt => {
            if (!opt.value) return;
            const order = parseInt(opt.getAttribute('data-order') || 0);
            if (isHealth) {
                if (order > 3) {
                    opt.style.display = 'none';
                } else {
                    opt.style.display = '';
                    opt.textContent = romanMap[order] || (order + ' Year');
                }
            } else {
                opt.style.display = '';
                opt.textContent = order + (order === 1 ? 'st' : (order === 2 ? 'nd' : (order === 3 ? 'rd' : 'th'))) + ' Semester';
            }
        });

        if (semesterLabel) {
            semesterLabel.innerHTML = isHealth 
                ? '<i class="bi bi-calendar3 text-primary me-1"></i> Academic Year <span class="text-danger">*</span>'
                : '<i class="bi bi-calendar3 text-primary me-1"></i> Semester <span class="text-danger">*</span>';
        }
    }

    function filterStudentsList() {
        const selectedOption = programSelect.selectedOptions[0];
        const progName = selectedOption ? selectedOption.text.toLowerCase() : '';
        const selectedSemOption = semesterSelect.selectedOptions[0];
        const semOrder = selectedSemOption ? (selectedSemOption.getAttribute('data-order') || '') : '';

        let visibleCount = 0;

        studentItems.forEach(item => {
            const stDept = item.getAttribute('data-dept') || '';
            const stSem = item.getAttribute('data-sem') || '';

            let matchProg = true;
            if (progName) {
                if (progName.includes('civil')) {
                    matchProg = stDept.includes('civil');
                } else if (progName.includes('mech')) {
                    matchProg = stDept.includes('mech') || stDept.includes('auto');
                } else if (progName.includes('electr')) {
                    matchProg = stDept.includes('electr');
                } else if (progName.includes('pharm')) {
                    matchProg = stDept.includes('pharm');
                } else if (progName.includes('radio')) {
                    matchProg = stDept.includes('radio') || stDept.includes('x-ray');
                } else {
                    matchProg = stDept.includes('comp') || stDept.includes('cs') || stDept.includes('software');
                }
            }

            let matchSem = true;
            if (semOrder) {
                const romanNumerals = { 1: 'i', 2: 'ii', 3: 'iii', 4: 'iv', 5: 'v', 6: 'vi' };
                const roman = romanNumerals[semOrder] || '';
                matchSem = stSem.includes(semOrder) || (roman && stSem === roman) || stSem.includes(semOrder + 'st') || stSem.includes(semOrder + 'nd') || stSem.includes(semOrder + 'rd') || stSem.includes(semOrder + 'th');
            }

            if (matchProg && matchSem) {
                item.style.display = '';
                visibleCount++;
            } else {
                item.style.display = 'none';
                const chk = item.querySelector('.student-chk');
                if (chk && document.getElementById('targetAll').checked) {
                    chk.checked = false;
                }
            }
        });

        if (noMatchingNotice) {
            noMatchingNotice.style.display = visibleCount === 0 ? '' : 'none';
        }

        if (studentCountText) {
            if (progName && semOrder) {
                studentCountText.textContent = visibleCount + ' enrolled ' + (visibleCount === 1 ? 'student' : 'students');
            } else if (progName) {
                studentCountText.textContent = 'Select semester to view student count';
            } else {
                studentCountText.textContent = 'Select program & semester';
            }
        }
    }

    programSelect.addEventListener('change', function () {
        updateSemesterLabelsAndOptions();
        updateCourseDropdown();
        filterStudentsList();
    });

    semesterSelect.addEventListener('change', function () {
        updateCourseDropdown();
        filterStudentsList();
    });

    // Run on initial load
    updateSemesterLabelsAndOptions();
    updateCourseDropdown();
    filterStudentsList();
});

function handleTargetModeChange() {
    const isSpecific = document.getElementById('targetSpecific').checked;
    const container = document.getElementById('specificStudentsBox');
    if (container) {
        container.style.display = isSpecific ? 'block' : 'none';
    }
}

function selectAllVisibleStudents(selectAll) {
    document.querySelectorAll('.student-item').forEach(item => {
        if (item.style.display !== 'none') {
            const chk = item.querySelector('.student-chk');
            if (chk) chk.checked = selectAll;
        }
    });
}
</script>
@endsection
