<?php

namespace App\Policies;

use App\Models\AcademicProgram;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AcademicProgramPolicy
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

    public function view(User $user, AcademicProgram $academicProgram): bool
    {
        return $user->department_id === $academicProgram->department_id;
    }

    public function create(User $user): bool
    {
        return false; // Only super admin
    }

    public function update(User $user, AcademicProgram $academicProgram): bool
    {
        return $user->hasRole('department_head') && $user->department_id === $academicProgram->department_id;
    }

    public function delete(User $user, AcademicProgram $academicProgram): bool
    {
        return false; // Only super admin
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, AcademicProgram $academicProgram): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, AcademicProgram $academicProgram): bool
    {
        return false;
    }
}
