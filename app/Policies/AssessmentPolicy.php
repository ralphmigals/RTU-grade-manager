<?php

namespace App\Policies;

use App\Models\Assessment;
use App\Models\User;
use App\UserRole;

class AssessmentPolicy
{
    /**
     * Determine whether the user can view any assessments.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the assessment.
     */
    public function view(User $user, Assessment $assessment): bool
    {
        return $this->ownsOrAdmin($user, $assessment->user_id);
    }

    /**
     * Determine whether the user can create assessments.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the assessment.
     */
    public function update(User $user, Assessment $assessment): bool
    {
        return $this->ownsOrAdmin($user, $assessment->user_id);
    }

    /**
     * Determine whether the user can delete the assessment.
     */
    public function delete(User $user, Assessment $assessment): bool
    {
        return $this->ownsOrAdmin($user, $assessment->user_id);
    }

    /**
     * Determine whether the user owns the model or is an administrator.
     */
    private function ownsOrAdmin(User $user, int $ownerId): bool
    {
        return $user->id === $ownerId || $user->role?->name === UserRole::Admin->value;
    }
}
