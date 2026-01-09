<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Schedule;
use App\Models\Trainer;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class TrainerDashboardController extends Controller
{
    private function getTrainer()
    {
        return Trainer::where('email', auth()->user()->email)->first();
    }

    public function index()
    {
        $trainer = $this->getTrainer();
        $today = Carbon::now()->format('l');

        $courseIds = $trainer ? Course::where('trainer_id', $trainer->id)->pluck('id') : collect();

        $todaySchedules = Schedule::with('course')
            ->whereIn('course_id', $courseIds)
            ->where('day_of_week', strtolower($today))
            ->where('is_active', true)
            ->orderBy('start_time')
            ->get();

        $courses = $trainer ? Course::where('trainer_id', $trainer->id)
            ->withCount(['enrollments' => fn($q) => $q->where('status', 'active')])
            ->get() : collect();

        $totalStudents = CourseEnrollment::whereIn('course_id', $courseIds)
            ->where('status', 'active')
            ->count();

        return view('trainer.dashboard', [
            'trainer' => $trainer,
            'todaySchedules' => $todaySchedules,
            'courses' => $courses,
            'totalStudents' => $totalStudents,
        ]);
    }

    public function courses()
    {
        $trainer = $this->getTrainer();

        $courses = $trainer ? Course::where('trainer_id', $trainer->id)
            ->withCount(['enrollments' => fn($q) => $q->where('status', 'active')])
            ->with(['schedules' => fn($q) => $q->where('is_active', true)])
            ->orderBy('created_at', 'desc')
            ->get() : collect();

        return view('trainer.courses', [
            'trainer' => $trainer,
            'courses' => $courses,
        ]);
    }

    public function students(Request $request)
    {
        $trainer = $this->getTrainer();

        $courseIds = $trainer ? Course::where('trainer_id', $trainer->id)->pluck('id') : collect();

        $query = CourseEnrollment::with(['user', 'course'])
            ->whereIn('course_id', $courseIds)
            ->where('status', 'active');

        if ($request->course_id) {
            $query->where('course_id', $request->course_id);
        }

        if ($request->search) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $students = $query->orderBy('created_at', 'desc')->paginate(15);

        $courses = $trainer ? Course::where('trainer_id', $trainer->id)->get() : collect();

        return view('trainer.students', [
            'trainer' => $trainer,
            'students' => $students,
            'courses' => $courses,
            'filters' => $request->only(['search', 'course_id']),
        ]);
    }

    public function schedule()
    {
        $trainer = $this->getTrainer();

        $courseIds = $trainer ? Course::where('trainer_id', $trainer->id)->pluck('id') : collect();

        $dayOrder = ['monday' => 1, 'tuesday' => 2, 'wednesday' => 3, 'thursday' => 4, 'friday' => 5, 'saturday' => 6, 'sunday' => 7];

        $schedules = Schedule::with('course')
            ->whereIn('course_id', $courseIds)
            ->where('is_active', true)
            ->orderBy('start_time')
            ->get()
            ->sortBy(fn($s) => $dayOrder[$s->day_of_week] ?? 8);

        return view('trainer.schedule', [
            'trainer' => $trainer,
            'schedules' => $schedules,
        ]);
    }

    public function attendance(Request $request)
    {
        $trainer = $this->getTrainer();

        $courseIds = $trainer ? Course::where('trainer_id', $trainer->id)->pluck('id') : collect();

        $date = $request->date ? Carbon::parse($request->date) : Carbon::today();

        $query = CourseEnrollment::with(['user', 'course'])
            ->whereIn('course_id', $courseIds)
            ->where('status', 'active');

        if ($request->course_id) {
            $query->where('course_id', $request->course_id);
        }

        $enrollments = $query->get();

        // Get today's attendance for these users
        $userIds = $enrollments->pluck('user_id');
        $attendanceRecords = Attendance::whereIn('user_id', $userIds)
            ->whereDate('check_in', $date)
            ->get();

        // Convert to object with user_id as keys
        $todayAttendance = [];
        foreach ($attendanceRecords as $record) {
            $todayAttendance[$record->user_id] = $record;
        }

        $courses = $trainer ? Course::where('trainer_id', $trainer->id)->get() : collect();

        return view('trainer.attendance', [
            'trainer' => $trainer,
            'enrollments' => $enrollments,
            'todayAttendance' => $todayAttendance,
            'courses' => $courses,
            'selectedDate' => $date->format('Y-m-d'),
            'filters' => $request->only(['course_id', 'date']),
        ]);
    }

    public function markAttendance(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:present,absent',
            'date' => 'nullable|date',
        ]);

        $date = $request->date ? Carbon::parse($request->date) : Carbon::today();

        $attendance = Attendance::updateOrCreate(
            [
                'user_id' => $request->user_id,
                'check_in' => $date,
            ],
            [
                'check_out' => $request->status === 'present' ? null : $date->copy()->endOfDay(),
            ]
        );

        return back()->with('success', 'Attendance marked successfully');
    }
}
