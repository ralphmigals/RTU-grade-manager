<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;
use App\UserRole;

class CoursePolicy
{
    /**
     * Determine whether the user can view any courses.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the course.
     */
    public function view(User $user, Course $course): bool
    {
        return $this->ownsOrAdmin($user, $course->user_id);
    }

    /**
     * Determine whether the user can create courses.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the course.
     */
    public function update(User $user, Course $course): bool
    {
        return $this->ownsOrAdmin($user, $course->user_id);
    }

    /**
     * Determine whether the user can delete the course.
     */
    public function delete(User $user, Course $course): bool
    {
        return $this->ownsOrAdmin($user, $course->user_id);
    }

    /**
     * Determine whether the user owns the model or is an administrator.
     */
    private function ownsOrAdmin(User $user, int $ownerId): bool
    {
        return $user->id === $ownerId || $user->role?->name === UserRole::Admin->value;
    }
}
