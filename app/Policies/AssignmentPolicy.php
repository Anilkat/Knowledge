<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Assignment;
use Illuminate\Auth\Access\HandlesAuthorization;

class AssignmentPolicy
{
    use HandlesAuthorization;

    public function before(User $user, $ability)
    {
        if ($user->hasRole('admin')) {
            return true;
        }
    }

    public function viewAny(User $user)
    {
        return true;
    }

    public function view(User $user, Assignment $assignment)
    {
        return true; 
    }

    public function create(User $user)
    {
        return $user->hasRole('staff') || $user->hasRole('faculty');
    }

    public function update(User $user, Assignment $assignment)
    {
        if ($user->id === $assignment->created_by) {
            return true;
        }
        return $user->staffCourses()->where('course_id', $assignment->course_id)->exists();
    }

    public function delete(User $user, Assignment $assignment)
    {
        return $this->update($user, $assignment);
    }
}
