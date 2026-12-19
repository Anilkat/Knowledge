<?php

namespace App\Livewire\Staff;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use Illuminate\Support\Facades\Auth;

class AssignmentSubmissions extends Component
{
    public $assignmentId;
    public $assignment;
    public $submissions = [];
    public $isOpen = false;
    public $activeTab = 'submissions'; // 'submissions' or 'details'
    
    // Grading Form Data
    public $selectedSubmissionId;
    public $marks_obtained;
    public $feedback;

    protected $listeners = ['open-grader' => 'loadAssignment'];

    public function setTab($tab)
    {
        $this->activeTab = $tab;
    }

    #[On('open-grader')]
    public function loadAssignment($id = null, $data = null)
    {
        $targetId = null;
        if (is_numeric($id)) {
            $targetId = (int)$id;
        } elseif (is_array($id)) {
            $targetId = $id['id'] ?? null;
        } elseif (is_numeric($data)) {
            $targetId = (int)$data;
        } elseif (is_array($data)) {
            $targetId = $data['id'] ?? null;
        }

        if (!$targetId) {
            return;
        }

        $this->assignmentId = $targetId;
        $this->assignment = Assignment::with([
            'submissions.student.student',
            'course',
            'program',
            'semester',
            'creator'
        ])->findOrFail($this->assignmentId);
        $this->submissions = $this->assignment->submissions;
        $this->isOpen = true;

        if ($this->submissions->isNotEmpty()) {
            $currentOrFirst = $this->selectedSubmissionId && $this->submissions->contains('id', $this->selectedSubmissionId)
                ? $this->selectedSubmissionId
                : $this->submissions->first()->id;
            $this->selectSubmission($currentOrFirst);
            if ($this->activeTab !== 'details') {
                $this->activeTab = 'submissions';
            }
        } else {
            $this->selectedSubmissionId = null;
            $this->activeTab = 'details';
        }
    }

    public function selectSubmission($id)
    {
        $this->selectedSubmissionId = $id;
        $submission = AssignmentSubmission::with('student.student')->find($id);
        if ($submission) {
            $this->marks_obtained = $submission->marks_obtained;
            $this->feedback = $submission->feedback;
        }
    }

    public function saveGrade()
    {
        $this->validate([
            'marks_obtained' => 'required|numeric|min:0|max:' . ($this->assignment->total_marks ?? 100),
            'feedback' => 'nullable|string'
        ]);

        $submission = AssignmentSubmission::findOrFail($this->selectedSubmissionId);
        $submission->marks_obtained = $this->marks_obtained;
        $submission->feedback = $this->feedback;
        $submission->graded_by = Auth::id();
        $submission->graded_at = now();
        $submission->status = 'graded';
        $submission->save();

        session()->flash('message', 'Grade and feedback saved successfully.');
        
        $this->loadAssignment(['id' => $this->assignmentId]);
        $this->selectSubmission($submission->id);
    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->selectedSubmissionId = null;
        $this->activeTab = 'submissions';
    }

    public function render()
    {
        return view('livewire.staff.assignment-submissions');
    }
}
