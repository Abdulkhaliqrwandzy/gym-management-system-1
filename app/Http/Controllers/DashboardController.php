<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\Attendance;
use App\Models\CourseEnrollment;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return $this->adminDashboard();
        }

        if ($user->hasRole('trainer')) {
            return redirect()->route('trainer.dashboard');
        }

        return $this->memberDashboard();
    }

    private function adminDashboard()
    {
        $refundedOrCancelledMembers = Membership::query()
            ->whereHas('user')
            ->where(function ($q) {
                $q->where('status', 'cancelled')
                    ->orWhereHas('payments', fn ($p) => $p->where('status', 'refunded'))
                    ->orWhereHas('subscriptionPlan', fn ($p) => $p->where('is_active', false));
            })
            ->distinct('user_id')
            ->count('user_id');

        $stats = [
            'totalMembers' => User::role('member')->count(),
            'activeMembers' => User::role('member')->where('is_active', true)->count(),
            'activeCourses' => Course::where('is_active', true)->count(),
            'activeMemberships' => Membership::where('status', 'active')->where('end_date', '>=', now())->count(),
            'todayAttendance' => Attendance::whereDate('attendance_date', today())->count(),
            'pendingPayments' => Payment::where('status', 'pending')
                ->whereHas('membership', fn ($q) => $q->whereHas('user')
                    ->where('status', '!=', 'cancelled')
                    ->whereHas('subscriptionPlan', fn ($p) => $p->where('is_active', true)))
                ->count(),
            'totalRevenue' => Payment::where('status', 'completed')
                ->whereHas('membership', fn ($q) => $q->whereHas('user')
                    ->where('status', '!=', 'cancelled')
                    ->whereHas('subscriptionPlan', fn ($p) => $p->where('is_active', true)))
                ->sum('amount'),
            'refundedOrCancelledMembers' => $refundedOrCancelledMembers,
        ];

        $recentMembers = User::role('member')
            ->latest()
            ->take(5)
            ->get();

        $expiringMemberships = Membership::with(['user', 'subscriptionPlan'])
            ->where('status', 'active')
            ->whereBetween('end_date', [now(), now()->addDays(7)])
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentMembers' => $recentMembers,
            'expiringMemberships' => $expiringMemberships,
        ]);
    }

    private function memberDashboard()
    {
        $user = auth()->user();

        $membership = Membership::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('end_date', '>=', now())
            ->first();

        $enrollmentCount = CourseEnrollment::where('user_id', $user->id)
            ->where('status', 'enrolled')
            ->count();

        $attendanceCount = Attendance::where('user_id', $user->id)
            ->whereMonth('attendance_date', now()->month)
            ->count();

        $enrollments = CourseEnrollment::with(['course.trainer'])
            ->where('user_id', $user->id)
            ->where('status', 'enrolled')
            ->take(5)
            ->get();

        return view('member.dashboard', [
            'membership' => $membership,
            'enrollmentCount' => $enrollmentCount,
            'attendanceCount' => $attendanceCount,
            'enrollments' => $enrollments,
        ]);
    }
}
