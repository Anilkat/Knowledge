<?php

namespace App\Policies;

use App\Models\User;
use App\Models\LearningResource;
use Illuminate\Auth\Access\HandlesAuthorization;

class LearningResourcePolicy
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
        return true; // Everyone can view the list, but queries are filtered.
    }

    public function view(User $user, LearningResource $resource)
    {
        // Public resources are visible to everyone
        if ($resource->visibility === 'Public') {
            return true;
        }

        // Staff can view if they manage the course
        if ($user->hasRole('staff') || $user->hasRole('faculty')) {
            return $user->staffCourses()->where('course_id', $resource->course_id)->exists();
        }

        // Student visibility logic would go here based on enrollment.
        // For now, if require_login is true, we assume they are allowed.
        return true; 
    }

    public function create(User $user)
    {
        return $user->hasRole('staff') || $user->hasRole('faculty');
    }

    public function update(User $user, LearningResource $resource)
    {
        if ($user->id === $resource->uploaded_by) {
            return true;
        }

        return $user->staffCourses()->where('course_id', $resource->course_id)->exists();
    }

    public function delete(User $user, LearningResource $resource)
    {
        return $this->update($user, $resource);
    }
}
