<?php

namespace App\Livewire\Student;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Student;

class ProfileManager extends Component
{
    use WithFileUploads;

    public $user;
    public $student;
    public $selectedStudentId;
    public $isLibrarian = false;
    
    public $name;
    public $email;
    public $phone;
    public $address;
    public $department;
    public $semester;
    public $newPhoto;
    
    public function mount($studentId = null, $userId = null)
    {
        $currentUser = Auth::user();
        $this->isLibrarian = $currentUser && $currentUser->hasRole(['librarian', 'admin', 'super_admin']);

        $studentId = $studentId ?? request()->query('student_id');
        $userId = $userId ?? request()->query('user_id');

        $targetStudent = null;

        if ($this->isLibrarian) {
            if ($studentId) {
                $targetStudent = Student::where('id', $studentId)
                    ->orWhere('student_id', $studentId)
                    ->first();
            } elseif ($userId) {
                $targetStudent = Student::where('user_id', $userId)->first();
            }

            if (!$targetStudent && !$currentUser->student) {
                $targetStudent = Student::first();
            }
        }

        if ($targetStudent) {
            $this->student = $targetStudent;
            $this->user = $targetStudent->user ?? $currentUser;
            $this->selectedStudentId = $targetStudent->id;
        } else {
            $this->user = $currentUser;
            $this->student = $this->user->student ?? Student::where('user_id', $this->user->id)->first();
            $this->selectedStudentId = $this->student?->id;
        }

        $this->loadStudentData();
    }

    public function updatedSelectedStudentId($val)
    {
        if (!$this->isLibrarian || !$val) return;

        $target = Student::find($val);
        if ($target) {
            $this->student = $target;
            $this->user = $target->user ?? Auth::user();
            $this->loadStudentData();
        }
    }

    private function loadStudentData()
    {
        if ($this->student) {
            $this->name = $this->student->name ?: ($this->user->name ?? '');
            $this->email = $this->student->email ?: ($this->user->email ?? '');
            $this->phone = $this->student->phone ?? ($this->user->phone ?? '');
            $this->address = $this->student->address ?? '';
            $this->department = $this->student->department ?? '';
            $this->semester = $this->student->semester ?? '';
        } elseif ($this->user) {
            $this->name = $this->user->name;
            $this->email = $this->user->email;
            $this->phone = $this->user->phone ?? '';
            $this->address = '';
            $this->department = '';
            $this->semester = '';
        }

        // If department/program is empty, resolve from database via AcademicProgramManager
        if (empty($this->department) && $this->user) {
            $this->department = \App\Support\AcademicProgramManager::getStudentProgram($this->user);
            if ($this->student && !empty($this->department)) {
                $this->student->update(['department' => $this->department]);
            }
        }
    }

    public function updateProfile()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'department' => 'nullable|string|max:255',
            'semester' => 'nullable|string|max:50',
            'newPhoto' => 'nullable|image|max:2048',
        ]);

        // Enforce program access protection for Civil Engineering students (unless librarian/admin is editing)
        $isCivil = $this->student && $this->student->isCivilEngineering();
        if (!$this->isLibrarian && $isCivil && !str_contains(strtolower($this->department ?? ''), 'civil')) {
            $this->department = $this->student->department;
            session()->flash('error', 'Program Transfer Restricted: You are enrolled in Civil Engineering and are restricted to Civil Engineering academic programs.');
            return;
        }

        $photoPath = $this->student->photo ?? ($this->user->photo ?? null);

        if ($this->newPhoto) {
            $photoPath = $this->newPhoto->store('students/photos', 'public');
        }

        if ($this->user) {
            $userUpdates = ['name' => $this->name];
            if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'phone')) {
                $userUpdates['phone'] = $this->phone;
            }
            if ($photoPath && \Illuminate\Support\Facades\Schema::hasColumn('users', 'photo')) {
                $userUpdates['photo'] = $photoPath;
            }
            $this->user->update($userUpdates);
        }

        if ($this->student) {
            $this->student->update([
                'name' => $this->name,
                'phone' => $this->phone,
                'address' => $this->address,
                'department' => $this->department,
                'semester' => $this->semester,
                'photo' => $photoPath,
            ]);
            $this->student = $this->student->fresh();
        } elseif ($this->user && $this->user->student) {
            $this->user->student->update([
                'name' => $this->name,
                'phone' => $this->phone,
                'address' => $this->address,
                'department' => $this->department,
                'semester' => $this->semester,
                'photo' => $photoPath,
            ]);
            $this->student = $this->user->student->fresh();
        }

        $this->reset('newPhoto');

        session()->flash('message', 'Profile information and photo updated successfully.');
    }

    public function render()
    {
        \App\Support\AcademicProgramManager::ensureAllAcademicStructure();

        $isCivil = $this->student && $this->student->isCivilEngineering();

        // Fetch active programs directly from the programs database table
        $dbPrograms = \App\Models\Program::with('department')->orderBy('name')->get();
        $programs = $dbPrograms->pluck('name')->unique()->values()->all();

        if (empty($programs)) {
            $programs = \App\Models\Student::PROGRAMS;
        }

        if (!$this->isLibrarian && $isCivil) {
            $programs = array_values(array_filter($programs, fn($p) => str_contains(strtolower($p), 'civil')));
        }

        $allStudents = $this->isLibrarian 
            ? Student::orderBy('name')->get() 
            : collect();

        // Resolved enrolled Program model from database
        $enrolledProgramModel = null;
        if (!empty($this->department)) {
            $enrolledProgramModel = $dbPrograms->first(function($p) {
                return strcasecmp($p->name, $this->department) === 0
                    || str_contains(strtolower($p->name), strtolower($this->department))
                    || str_contains(strtolower($this->department), strtolower($p->name));
            });
        }

        return view('livewire.student.profile-manager', [
            'programs' => $programs,
            'dbPrograms' => $dbPrograms,
            'enrolledProgramModel' => $enrolledProgramModel,
            'semesters' => Student::SEMESTERS,
            'isCivil' => $isCivil,
            'allStudents' => $allStudents,
        ]);
    }
}
