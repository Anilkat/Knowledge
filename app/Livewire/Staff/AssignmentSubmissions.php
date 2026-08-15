<?php

namespace App\Livewire\Staff;

use Livewire\Component;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use Illuminate\Support\Facades\Auth;

class AssignmentSubmissions extends Component
{
    public $assignmentId;
    public $assignment;
    public $submissions = [];
    public $isOpen = false;
    
    // Grading Form Data
    public $selectedSubmissionId;
    public $marks_obtained;
    public $feedback;

    protected $listeners = ['open-grader' => 'loadAssignment'];

    public function loadAssignment($data)
    {
        $this->assignmentId = $data['id'];
        $this->assignment = Assignment::with(['submissions.student'])->findOrFail($this->assignmentId);
        $this->submissions = $this->assignment->submissions;
        $this->isOpen = true;
    }

    public function selectSubmission($id)
    {
        $this->selectedSubmissionId = $id;
        $submission = AssignmentSubmission::find($id);
        $this->marks_obtained = $submission->marks_obtained;
        $this->feedback = $submission->feedback;
    }

    public function saveGrade()
    {
        $this->validate([
            'marks_obtained' => 'required|numeric|min:0|max:' . $this->assignment->total_marks,
            'feedback' => 'nullable|string'
        ]);

        $submission = AssignmentSubmission::findOrFail($this->selectedSubmissionId);
        $submission->marks_obtained = $this->marks_obtained;
        $submission->feedback = $this->feedback;
        $submission->graded_by = Auth::id();
        $submission->graded_at = now();
        $submission->status = 'graded';
        $submission->save();

        session()->flash('message', 'Grade saved successfully.');
        $this->loadAssignment(['id' => $this->assignmentId]); // reload data
    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->selectedSubmissionId = null;
    }

    public function render()
    {
        return view('livewire.staff.assignment-submissions');
    }
}
