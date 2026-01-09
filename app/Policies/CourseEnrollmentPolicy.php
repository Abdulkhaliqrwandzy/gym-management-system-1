<?php

namespace App\Policies;

use App\Models\User;
use App\Models\CourseEnrollment;
use Illuminate\Auth\Access\HandlesAuthorization;

class CourseEnrollmentPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'trainer']);
    }

    public function view(User $user, CourseEnrollment $enrollment): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('trainer') && $enrollment->course->trainer_id === $user->trainer_id) {
            return true;
        }

        return $user->id === $enrollment->user_id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'member']);
    }

    public function update(User $user, CourseEnrollment $enrollment): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, CourseEnrollment $enrollment): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        // Members can only cancel their own pending enrollments
        if ($user->hasRole('member') && $user->id === $enrollment->user_id) {
            return $enrollment->status === 'pending' || $enrollment->status === 'active';
        }

        return false;
    }

    public function restore(User $user, CourseEnrollment $enrollment): bool
    {
        return $user->hasRole('admin');
    }

    public function forceDelete(User $user, CourseEnrollment $enrollment): bool
    {
        return $user->hasRole('admin');
    }

    // Additional permissions
    public function approve(User $user, CourseEnrollment $enrollment): bool
    {
        return $user->hasRole('admin');
    }

    public function cancel(User $user, CourseEnrollment $enrollment): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('member') && $user->id === $enrollment->user_id;
    }

    public function markComplete(User $user, CourseEnrollment $enrollment): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('trainer') && $enrollment->course->trainer_id === $user->trainer_id;
    }
}
