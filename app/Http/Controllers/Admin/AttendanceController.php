<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with('user');

        if ($request->search) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->date) {
            $query->whereDate('attendance_date', $request->date);
        } else {
            $query->whereDate('attendance_date', Carbon::today());
        }

        $attendances = $query->orderBy('attendance_date', 'desc')->paginate(20);
        $members = User::role('member')->where('is_active', true)->get();

        $todayStats = [
            'total' => Attendance::whereDate('attendance_date', Carbon::today())->count(),
            'checked_out' => Attendance::whereDate('attendance_date', Carbon::today())
                ->whereNotNull('check_out')->count(),
            'still_in' => Attendance::whereDate('attendance_date', Carbon::today())
                ->whereNull('check_out')->count(),
        ];

        return view('admin.attendance.index', compact('attendances', 'members', 'todayStats'));
    }

    public function checkin(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        // Check if already checked in today without checkout
        $existingAttendance = Attendance::where('user_id', $validated['user_id'])
            ->whereDate('attendance_date', Carbon::today())
            ->whereNull('check_out')
            ->first();

        if ($existingAttendance) {
            return redirect()->route('admin.attendance.index')
                ->with('error', __('messages.attendance.already_checked_in'));
        }

        Attendance::create([
            'user_id' => $validated['user_id'],
            'schedule_id' => 1, // Default schedule
            'attendance_date' => Carbon::today(),
            'check_in' => Carbon::now()->format('H:i:s'),
            'present' => true,
            'status' => 'present',
        ]);

        return redirect()->route('admin.attendance.index')
            ->with('success', __('messages.attendance.checkin_success'));
    }

    public function checkout(Attendance $attendance)
    {
        if ($attendance->check_out) {
            return redirect()->route('admin.attendance.index')
                ->with('error', __('messages.attendance.already_checked_out'));
        }

        $attendance->update([
            'check_out' => Carbon::now()->format('H:i:s'),
        ]);

        return redirect()->route('admin.attendance.index')
            ->with('success', __('messages.attendance.checkout_success'));
    }
}
