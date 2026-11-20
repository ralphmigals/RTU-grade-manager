<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use App\UserRole;

class TaskPolicy
{
    /**
     * Determine whether the user can view any tasks.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the task.
     */
    public function view(User $user, Task $task): bool
    {
        return $this->ownsOrAdmin($user, $task->user_id);
    }

    /**
     * Determine whether the user can create tasks.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the task.
     */
    public function update(User $user, Task $task): bool
    {
        return $this->ownsOrAdmin($user, $task->user_id);
    }

    /**
     * Determine whether the user can delete the task.
     */
    public function delete(User $user, Task $task): bool
    {
        return $this->ownsOrAdmin($user, $task->user_id);
    }

    /**
     * Determine whether the user owns the model or is an administrator.
     */
    private function ownsOrAdmin(User $user, int $ownerId): bool
    {
        return $user->id === $ownerId || $user->role?->name === UserRole::Admin->value;
    }
}
