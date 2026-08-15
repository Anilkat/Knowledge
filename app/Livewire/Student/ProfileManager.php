<?php

namespace App\Livewire\Student;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfileManager extends Component
{
    use WithFileUploads;

    public $user;
    public $student;
    
    public $name;
    public $email;
    public $phone;
    public $address;
    public $newPhoto;
    
    public function mount()
    {
        $this->user = Auth::user();
        $this->student = $this->user->student;
        
        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->phone = $this->user->phone;
        $this->address = $this->student->address ?? '';
    }

    public function updateProfile()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'newPhoto' => 'nullable|image|max:2048',
        ]);

        $photoPath = $this->student->photo ?? null;

        if ($this->newPhoto) {
            $photoPath = $this->newPhoto->store('students/photos', 'public');
        }

        $this->user->update([
            'name' => $this->name,
            'phone' => $this->phone,
        ]);

        if ($this->user->student) {
            $this->user->student->update([
                'phone' => $this->phone,
                'address' => $this->address,
                'photo' => $photoPath,
            ]);
            $this->student = $this->user->student->fresh();
        }

        session()->flash('message', 'Profile information and photo updated successfully.');
    }

    public function render()
    {
        return view('livewire.student.profile-manager');
    }
}
