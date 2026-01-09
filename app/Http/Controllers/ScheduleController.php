<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Course;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ScheduleController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Schedule::class, 'schedule');
    }

    public function index(Request $request)
    {
        $query = Schedule::query()
            ->with('course:id,name,trainer_id', 'course.trainer:id,name')
            ->when($request->course_id, function ($q, $courseId) {
                $q->where('course_id', $courseId);
            })
            ->when($request->day, function ($q, $day) {
                $q->where('day_of_week', $day);
            })
            ->when($request->status !== null, function ($q) use ($request) {
                $q->where('is_active', $request->status === 'active');
            });

        $schedules = $query->orderByRaw("FIELD(day_of_week, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday')")
            ->orderBy('start_time')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Schedules/Index', [
            'schedules' => $schedules,
            'courses' => Course::where('is_active', true)->get(['id', 'name']),
            'filters' => $request->only(['course_id', 'day', 'status']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Schedules/Create', [
            'courses' => Course::where('is_active', true)->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'day_of_week' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'is_active' => 'boolean',
        ]);

        // Check for overlapping schedules
        $overlap = Schedule::where('course_id', $validated['course_id'])
            ->where('day_of_week', $validated['day_of_week'])
            ->where(function ($q) use ($validated) {
                $q->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']]);
            })
            ->exists();

        if ($overlap) {
            return back()->withErrors(['time' => 'Schedule overlaps with existing schedule.']);
        }

        Schedule::create($validated);

        return redirect()->route('schedules.index')
            ->with('success', 'Schedule created successfully.');
    }

    public function show(Schedule $schedule)
    {
        $schedule->load(['course.trainer', 'attendances.user']);

        return Inertia::render('Admin/Schedules/Show', [
            'schedule' => $schedule,
        ]);
    }

    public function edit(Schedule $schedule)
    {
        return Inertia::render('Admin/Schedules/Edit', [
            'schedule' => $schedule,
            'courses' => Course::where('is_active', true)->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'day_of_week' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'is_active' => 'boolean',
        ]);

        // Check for overlapping schedules (excluding current)
        $overlap = Schedule::where('course_id', $validated['course_id'])
            ->where('day_of_week', $validated['day_of_week'])
            ->where('id', '!=', $schedule->id)
            ->where(function ($q) use ($validated) {
                $q->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']]);
            })
            ->exists();

        if ($overlap) {
            return back()->withErrors(['time' => 'Schedule overlaps with existing schedule.']);
        }

        $schedule->update($validated);

        return redirect()->route('schedules.index')
            ->with('success', 'Schedule updated successfully.');
    }

    public function destroy(Schedule $schedule)
    {
        if ($schedule->attendances()->count() > 0) {
            return back()->withErrors(['error' => 'Schedule has attendance records.']);
        }

        $schedule->delete();

        return redirect()->route('schedules.index')
            ->with('success', 'Schedule deleted successfully.');
    }

    // Weekly calendar view
    public function calendar()
    {
        $schedules = Schedule::with('course:id,name,trainer_id', 'course.trainer:id,name')
            ->where('is_active', true)
            ->get()
            ->groupBy('day_of_week');

        return Inertia::render('Schedules/Calendar', [
            'schedules' => $schedules,
        ]);
    }
}
