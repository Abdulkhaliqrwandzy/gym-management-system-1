<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Schedule;
use Illuminate\Auth\Access\HandlesAuthorization;

class SchedulePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return true; // Everyone can view schedules
    }

    public function view(User $user, Schedule $schedule): bool
    {
        // Admins can view all
        if ($user->hasRole('admin')) {
            return true;
        }

        // Trainers can view their own schedules
        if ($user->hasRole('trainer') && $schedule->course->trainer_id === $user->trainer_id) {
            return true;
        }

        // Members can view schedules of courses they're enrolled in
        if ($user->hasRole('member')) {
            return $user->enrollments()
                ->where('course_id', $schedule->course_id)
                ->where('status', 'active')
                ->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, Schedule $schedule): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Schedule $schedule): bool
    {
        // Only admins can delete, and only if no attendance records exist
        return $user->hasRole('admin') &&
               $schedule->attendances()->count() === 0;
    }

    public function restore(User $user, Schedule $schedule): bool
    {
        return $user->hasRole('admin');
    }

    public function forceDelete(User $user, Schedule $schedule): bool
    {
        return $user->hasRole('admin');
    }

    // Check if schedule has available slots
    public function canEnroll(User $user, Schedule $schedule): bool
    {
        if (!$user->hasRole('member')) {
            return false;
        }

        // Check if course is active
        if (!$schedule->course->is_active) {
            return false;
        }

        // Check if schedule is active
        if (!$schedule->is_active) {
            return false;
        }

        // Check if user is already enrolled in this course
        $isEnrolled = $user->enrollments()
            ->where('course_id', $schedule->course_id)
            ->where('status', 'active')
            ->exists();

        if ($isEnrolled) {
            return false;
        }

        // Check if course has available slots
        if ($schedule->course->current_members >= $schedule->course->max_members) {
            return false;
        }

        // Check if user has active membership
        if (!$user->activeMembership) {
            return false;
        }

        return true;
    }
}
