<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\User;
use App\Models\CourseEnrollment;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Inertia\Inertia;

class AttendanceController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Attendance::class, 'attendance');
    }

    public function index(Request $request)
    {
        $query = Attendance::query()
            ->with(['user:id,name,email', 'schedule.course:id,name'])
            ->when($request->search, function ($q, $search) {
                $q->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->when($request->date, function ($q, $date) {
                $q->whereDate('attendance_date', $date);
            })
            ->when($request->status, function ($q, $status) {
                $q->where('status', $status);
            })
            ->when($request->schedule_id, function ($q, $scheduleId) {
                $q->where('schedule_id', $scheduleId);
            });

        $attendances = $query->latest('attendance_date')->paginate(20)->withQueryString();

        return Inertia::render('Admin/Attendance/Index', [
            'attendances' => $attendances,
            'schedules' => Schedule::with('course:id,name')->where('is_active', true)->get(),
            'filters' => $request->only(['search', 'date', 'status', 'schedule_id']),
        ]);
    }

    public function create()
    {
        $today = strtolower(now()->format('l'));

        $schedules = Schedule::with('course:id,name')
            ->where('is_active', true)
            ->where('day_of_week', $today)
            ->get();

        return Inertia::render('Admin/Attendance/Create', [
            'schedules' => $schedules,
            'date' => now()->format('Y-m-d'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'attendance_date' => 'required|date',
            'attendances' => 'required|array',
            'attendances.*.user_id' => 'required|exists:users,id',
            'attendances.*.present' => 'required|boolean',
            'attendances.*.notes' => 'nullable|string',
        ]);

        foreach ($validated['attendances'] as $record) {
            Attendance::updateOrCreate(
                [
                    'user_id' => $record['user_id'],
                    'schedule_id' => $validated['schedule_id'],
                    'attendance_date' => $validated['attendance_date'],
                ],
                [
                    'present' => $record['present'],
                    'status' => $record['present'] ? 'present' : 'absent',
                    'check_in' => $record['present'] ? now()->format('H:i:s') : null,
                    'notes' => $record['notes'] ?? null,
                ]
            );
        }

        return redirect()->route('attendance.index')
            ->with('success', 'Attendance recorded successfully.');
    }

    public function show(Attendance $attendance)
    {
        $attendance->load(['user', 'schedule.course']);

        return Inertia::render('Admin/Attendance/Show', [
            'attendance' => $attendance,
        ]);
    }

    public function edit(Attendance $attendance)
    {
        $attendance->load(['user', 'schedule.course']);

        return Inertia::render('Admin/Attendance/Edit', [
            'attendance' => $attendance,
        ]);
    }

    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'present' => 'required|boolean',
            'status' => 'required|in:present,absent,late,excused',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
            'notes' => 'nullable|string',
        ]);

        $attendance->update($validated);

        return redirect()->route('attendance.index')
            ->with('success', 'Attendance updated successfully.');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()->route('attendance.index')
            ->with('success', 'Attendance record deleted.');
    }

    // Mark attendance for a specific schedule
    public function markAttendance(Request $request, Schedule $schedule)
    {
        $this->authorize('markAttendance', Attendance::class);

        // Get enrolled members for this course
        $enrolledUsers = CourseEnrollment::where('course_id', $schedule->course_id)
            ->where('status', 'active')
            ->with('user:id,name,email')
            ->get()
            ->pluck('user');

        // Get existing attendance for today
        $existingAttendance = Attendance::where('schedule_id', $schedule->id)
            ->whereDate('attendance_date', today())
            ->pluck('user_id')
            ->toArray();

        return Inertia::render('Admin/Attendance/Mark', [
            'schedule' => $schedule->load('course'),
            'enrolledUsers' => $enrolledUsers,
            'existingAttendance' => $existingAttendance,
            'date' => now()->format('Y-m-d'),
        ]);
    }

    // Quick check-in
    public function checkIn(Request $request)
    {
        $validated = $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $attendance = Attendance::updateOrCreate(
            [
                'user_id' => $validated['user_id'],
                'schedule_id' => $validated['schedule_id'],
                'attendance_date' => today(),
            ],
            [
                'present' => true,
                'status' => 'present',
                'check_in' => now()->format('H:i:s'),
            ]
        );

        return back()->with('success', 'Checked in successfully.');
    }

    // Quick check-out
    public function checkOut(Request $request, Attendance $attendance)
    {
        $this->authorize('checkOut', $attendance);

        $attendance->checkOut();

        return back()->with('success', 'Checked out successfully.');
    }

    // Member's own attendance history
    public function myAttendance()
    {
        $attendances = auth()->user()->attendances()
            ->with('schedule.course')
            ->latest('attendance_date')
            ->paginate(20);

        $stats = [
            'total' => auth()->user()->attendances()->count(),
            'present' => auth()->user()->attendances()->where('present', true)->count(),
            'thisMonth' => auth()->user()->attendances()
                ->whereMonth('attendance_date', now()->month)
                ->where('present', true)
                ->count(),
        ];

        return Inertia::render('Member/Attendance', [
            'attendances' => $attendances,
            'stats' => $stats,
        ]);
    }

    // Daily attendance report
    public function dailyReport(Request $request)
    {
        $date = $request->date ? Carbon::parse($request->date) : today();

        $attendances = Attendance::with(['user', 'schedule.course'])
            ->whereDate('attendance_date', $date)
            ->get()
            ->groupBy('schedule_id');

        $schedules = Schedule::with('course')
            ->where('day_of_week', strtolower($date->format('l')))
            ->where('is_active', true)
            ->get();

        return Inertia::render('Admin/Attendance/DailyReport', [
            'date' => $date->format('Y-m-d'),
            'attendances' => $attendances,
            'schedules' => $schedules,
        ]);
    }
}
