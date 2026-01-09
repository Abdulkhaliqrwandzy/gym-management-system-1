<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Attendance;
use Illuminate\Auth\Access\HandlesAuthorization;

class AttendancePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'trainer', 'member']);
    }

    public function view(User $user, Attendance $attendance): bool
    {
        // updateeeeeeeee
        return $user->hasAnyRole(['admin', 'trainer', 'member']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'trainer']);
    }

    public function update(User $user, Attendance $attendance): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('trainer')) {
            // Trainers can only update attendance for their own courses
            return $attendance->schedule->course->trainer_id === $user->trainer_id;
        }

        return false;
    }

    public function delete(User $user, Attendance $attendance): bool
    {
        return $user->hasRole('admin');
    }

    public function restore(User $user, Attendance $attendance): bool
    {
        return $user->hasRole('admin');
    }

    public function forceDelete(User $user, Attendance $attendance): bool
    {
        return $user->hasRole('admin');
    }

    // Mark attendance
    public function markAttendance(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'trainer']);
    }

    // Check in/out
    public function checkIn(User $user, Attendance $attendance): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('trainer')) {
            return $attendance->schedule->course->trainer_id === $user->trainer_id;
        }

        // Members can only check in for themselves
        return $user->id === $attendance->user_id;
    }

    public function checkOut(User $user, Attendance $attendance): bool
    {
        return $this->checkIn($user, $attendance);
    }
}
