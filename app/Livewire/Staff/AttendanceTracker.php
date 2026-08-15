<?php

namespace App\Livewire\Staff;

use Livewire\Component;
use App\Models\Course;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;

class AttendanceTracker extends Component
{
    public $course_id;
    public $date;
    public $students = [];
    public $attendanceData = [];

    public function mount()
    {
        $this->date = date('Y-m-d');
    }

    public function updatedCourseId()
    {
        $this->loadStudents();
    }

    public function updatedDate()
    {
        $this->loadStudents();
    }

    public function loadStudents()
    {
        if (!$this->course_id) {
            $this->students = [];
            return;
        }

        $course = Course::with('program.department')->find($this->course_id);
        
        // Find students enrolled matching the department
        $departmentName = $course->program->department->name ?? null;
        $this->students = User::whereHas('student', function ($q) use ($departmentName) {
            if ($departmentName) {
                $q->where('department', $departmentName);
            }
        })->get();

        // Load existing attendance
        $existing = Attendance::where('course_id', $this->course_id)
            ->where('date', $this->date)
            ->get()->keyBy('student_id');

        $this->attendanceData = [];
        foreach ($this->students as $student) {
            $this->attendanceData[$student->id] = $existing->has($student->id) ? $existing[$student->id]->status : 'present';
        }
    }

    public function saveAttendance()
    {
        if (!$this->course_id || !$this->date) {
            return;
        }

        foreach ($this->attendanceData as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'course_id' => $this->course_id,
                    'student_id' => $studentId,
                    'date' => $this->date
                ],
                [
                    'status' => $status,
                    'recorded_by' => Auth::id()
                ]
            );
        }

        session()->flash('message', 'Attendance saved successfully for ' . $this->date);
    }

    public function render()
    {
        return view('livewire.staff.attendance-tracker');
    }
}
