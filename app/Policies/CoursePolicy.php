<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Course;
use Illuminate\Auth\Access\HandlesAuthorization;

class CoursePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return true; // Everyone can view courses
    }

    public function view(User $user, Course $course): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, Course $course): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Course $course): bool
    {
        return $user->hasRole('admin') &&
               $course->enrollments()->count() === 0;
    }

    public function enroll(User $user, Course $course): bool
    {
        return $user->hasRole('member') &&
               $user->is_active &&
               $course->is_active &&
               $course->available_slots > 0 &&
               !$user->enrollments()->where('course_id', $course->id)->exists();
    }
}
