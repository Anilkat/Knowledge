<div>
    <div class="row mb-4">
        <div class="col-md-6">
            <label class="form-label text-secondary">Select Date</label>
            <input type="date" wire:model.live="date" class="form-control" style="background: var(--bg-input); border: 1px solid var(--border-subtle); color: white;">
        </div>
        <div class="col-md-6">
            <label class="form-label text-secondary">Course & Section</label>
            <select wire:model.live="course_id" class="form-select" style="background: var(--bg-input); border: 1px solid var(--border-subtle); color: white;">
                <option value="">Choose Course...</option>
                @foreach(\App\Models\Course::whereHas('staff', function($q) { $q->where('user_id', auth()->id()); })->get() as $c)
                    <option value="{{ $c->id }}">{{ $c->code }} - {{ $c->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    @if(session()->has('message'))
        <div class="alert alert-success py-2 mb-4">{{ session('message') }}</div>
    @endif

    @if($course_id && count($students) > 0)
    <div class="glass-card">
        <form wire:submit.prevent="saveAttendance">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0" style="background: transparent;">
                    <thead>
                        <tr style="border-bottom: 1px solid var(--border-subtle);">
                            <th class="text-secondary">Student Name</th>
                            <th class="text-secondary">Student ID</th>
                            <th class="text-secondary text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                        <tr>
                            <td class="align-middle text-white fw-bold">{{ $student->name }}</td>
                            <td class="align-middle text-secondary">{{ $student->member_id }}</td>
                            <td class="align-middle">
                                <div class="d-flex justify-content-center gap-2">
                                    <div class="form-check form-check-inline form-check-custom">
                                        <input class="form-check-input bg-success border-success" type="radio" wire:model="attendanceData.{{ $student->id }}" value="present" id="present_{{ $student->id }}">
                                        <label class="form-check-label text-white" for="present_{{ $student->id }}">Present</label>
                                    </div>
                                    <div class="form-check form-check-inline form-check-custom">
                                        <input class="form-check-input bg-danger border-danger" type="radio" wire:model="attendanceData.{{ $student->id }}" value="absent" id="absent_{{ $student->id }}">
                                        <label class="form-check-label text-white" for="absent_{{ $student->id }}">Absent</label>
                                    </div>
                                    <div class="form-check form-check-inline form-check-custom">
                                        <input class="form-check-input bg-warning border-warning" type="radio" wire:model="attendanceData.{{ $student->id }}" value="late" id="late_{{ $student->id }}">
                                        <label class="form-check-label text-white" for="late_{{ $student->id }}">Late</label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="p-3 border-top border-secondary d-flex justify-content-end">
                <button type="submit" class="btn btn-primary-glow">
                    <i class="bi bi-save"></i> Save Attendance
                </button>
            </div>
        </form>
    </div>
    @elseif($course_id && count($students) == 0)
    <div class="glass-card text-center p-5 text-secondary">
        <i class="bi bi-people mb-3" style="font-size: 2rem;"></i>
        <p>No students found for this course's program.</p>
    </div>
    @else
    <div class="glass-card text-center p-5 text-secondary">
        <i class="bi bi-calendar-check mb-3" style="font-size: 2rem;"></i>
        <p>Please select a date and course to track attendance.</p>
    </div>
    @endif

    <style>
    .form-check-custom .form-check-input:checked {
        box-shadow: 0 0 10px currentColor;
    }
    </style>
</div>
