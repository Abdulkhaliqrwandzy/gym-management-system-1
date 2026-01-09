<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Membership;
use Illuminate\Http\Request;

class MemberDashboardController extends Controller
{
    public function courses()
    {
        $courses = Course::with('trainer')
            ->where('is_active', true)
            ->paginate(12);

        $enrolledCourseIds = CourseEnrollment::where('user_id', auth()->id())
            ->where('status', 'active')
            ->pluck('course_id')
            ->toArray();

        return view('member.courses', compact('courses', 'enrolledCourseIds'));
    }

    public function enroll(Course $course)
    {
        $user = auth()->user();

        // Enrollment is unique per (user_id, course_id). If a record exists (even cancelled/soft-deleted),
        // reactivate it instead of inserting a new row.
        $existingEnrollment = CourseEnrollment::withTrashed()
            ->where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existingEnrollment && $existingEnrollment->status === 'active' && !$existingEnrollment->trashed()) {
            return redirect()->route('member.courses')
                ->with('error', 'You are already enrolled in this course!');
        }

        // Check capacity
        $currentEnrollments = CourseEnrollment::where('course_id', $course->id)
            ->where('status', 'active')
            ->where('user_id', '!=', $user->id)
            ->count();

        if ($course->max_members && $currentEnrollments >= $course->max_members) {
            return redirect()->route('member.courses')
                ->with('error', 'This course is full!');
        }

        if ($existingEnrollment) {
            if ($existingEnrollment->trashed()) {
                $existingEnrollment->restore();
            }

            $existingEnrollment->update([
                'status' => 'active',
                'enrollment_date' => now(),
            ]);
        } else {
            CourseEnrollment::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'status' => 'active',
                'enrollment_date' => now(),
            ]);
        }

        return redirect()->route('member.courses')
            ->with('success', 'Successfully enrolled in ' . $course->name . '!');
    }

    public function unenroll(Course $course)
    {
        $user = auth()->user();

        $enrollment = CourseEnrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('status', 'active')
            ->first();

        if (!$enrollment) {
            return redirect()->route('member.courses')
                ->with('error', 'You are not enrolled in this course!');
        }

        $enrollment->update(['status' => 'cancelled']);

        return redirect()->route('member.courses')
            ->with('success', 'Successfully unenrolled from ' . $course->name . '!');
    }

    public function membership()
    {
        $user = auth()->user();

        $currentMembership = Membership::with('subscriptionPlan')
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->where('end_date', '>=', now())
            ->first();

        $membershipHistory = Membership::with('subscriptionPlan')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('member.membership', compact('currentMembership', 'membershipHistory'));
    }

    public function attendance()
    {
        $user = auth()->user();

        // Show all members' attendance records
        $attendances = Attendance::with('user:id,name,email')
            ->orderBy('attendance_date', 'desc')
            ->paginate(20);

        // Current user's stats
        $thisMonthCount = Attendance::where('user_id', $user->id)
            ->whereMonth('attendance_date', now()->month)
            ->whereYear('attendance_date', now()->year)
            ->count();

        $totalCount = Attendance::where('user_id', $user->id)->count();

        return view('member.attendance', compact('attendances', 'thisMonthCount', 'totalCount'));
    }
}
