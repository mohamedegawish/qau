<?php

namespace App\Policies;

use App\Models\ProgramSpecification;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProgramSpecificationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function before(User $user, string $ability): bool|null
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }
        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['department_head', 'doctor']);
    }

    public function view(User $user, ProgramSpecification $programSpecification): bool
    {
        return $user->department_id === $programSpecification->academicProgram->department_id;
    }

    public function create(User $user, ProgramSpecification $programSpecification = null): bool
    {
        if (!$programSpecification || !$programSpecification->relationLoaded('academicProgram')) {
            return $user->hasRole('department_head');
        }
        
        return $user->hasRole('department_head') && $user->department_id === $programSpecification->academicProgram->department_id;
    }

    public function update(User $user, ProgramSpecification $programSpecification): bool
    {
        return $user->hasRole('department_head') && $user->department_id === $programSpecification->academicProgram->department_id;
    }

    public function delete(User $user, ProgramSpecification $programSpecification): bool
    {
        return false; // Only super admin
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ProgramSpecification $programSpecification): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ProgramSpecification $programSpecification): bool
    {
        return false;
    }
}
