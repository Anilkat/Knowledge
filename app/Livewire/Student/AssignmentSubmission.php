<?php

namespace App\Livewire\Student;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Assignment;
use App\Models\AssignmentSubmission as SubmissionRecord;
use Illuminate\Support\Facades\Auth;

class AssignmentSubmission extends Component
{
    use WithFileUploads;

    public $assignment;
    public $submissionText;
    public $attachment;
    public $existingSubmission;

    public function mount(Assignment $assignment)
    {
        $this->assignment = $assignment;
        $this->existingSubmission = SubmissionRecord::where('assignment_id', $assignment->id)
                                    ->where('student_id', Auth::id())
                                    ->first();
                                    
        if ($this->existingSubmission) {
            $this->submissionText = $this->existingSubmission->submission_text;
        }
    }

    public function submitAssignment()
    {
        $this->validate([
            'submissionText' => 'nullable|string',
            'attachment' => 'nullable|file|max:10240', // 10MB Max
        ]);

        if (empty($this->submissionText) && empty($this->attachment)) {
            session()->flash('error', 'Please provide text or a file to submit.');
            return;
        }

        $path = null;
        if ($this->attachment) {
            $path = $this->attachment->store('assignments/submissions', 'public');
        }

        if ($this->existingSubmission) {
            $this->existingSubmission->update([
                'submission_text' => $this->submissionText ?: $this->existingSubmission->submission_text,
                'file_path' => $path ?: $this->existingSubmission->file_path,
                'submitted_at' => now(),
                'attempt_number' => $this->existingSubmission->attempt_number + 1,
            ]);
            session()->flash('message', 'Assignment updated successfully.');
        } else {
            $this->existingSubmission = SubmissionRecord::create([
                'assignment_id' => $this->assignment->id,
                'student_id' => Auth::id(),
                'submission_text' => $this->submissionText,
                'file_path' => $path,
                'submitted_at' => now(),
                'status' => 'pending'
            ]);
            session()->flash('message', 'Assignment submitted successfully.');
        }
    }

    public function render()
    {
        return view('livewire.student.assignment-submission');
    }
}
