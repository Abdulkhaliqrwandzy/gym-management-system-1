<?php

namespace App\Http\Controllers;

use App\Models\CourseEnrollment;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CourseEnrollmentController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(CourseEnrollment::class, 'enrollment');
    }

    public function index(Request $request)
    {
        $query = CourseEnrollment::query()
            ->with(['user:id,name,email', 'course:id,name'])
            ->when($request->search, function ($q, $search) {
                $q->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->when($request->course_id, function ($q, $courseId) {
                $q->where('course_id', $courseId);
            })
            ->when($request->status, function ($q, $status) {
                $q->where('status', $status);
            });

        $enrollments = $query->latest()->paginate(15)->withQueryString();

        return Inertia::render('Admin/Enrollments/Index', [
            'enrollments' => $enrollments,
            'courses' => Course::where('is_active', true)->get(['id', 'name']),
            'filters' => $request->only(['search', 'course_id', 'status']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Enrollments/Create', [
            'users' => User::role('member')->where('is_active', true)->get(['id', 'name', 'email']),
            'courses' => Course::where('is_active', true)
                ->whereRaw('current_members < max_members')
                ->get(['id', 'name', 'max_members', 'current_members']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'course_id' => 'required|exists:courses,id',
        ]);

        // Check if already enrolled
        $exists = CourseEnrollment::where('user_id', $validated['user_id'])
            ->where('course_id', $validated['course_id'])
            ->whereIn('status', ['active', 'waiting'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['error' => 'User is already enrolled in this course.']);
        }

        // Check if course is full
        $course = Course::findOrFail($validated['course_id']);
        if ($course->is_full) {
            return back()->withErrors(['error' => 'Course is full.']);
        }

        CourseEnrollment::create([
            'user_id' => $validated['user_id'],
            'course_id' => $validated['course_id'],
            'enrollment_date' => now(),
            'status' => 'active',
        ]);

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment created successfully.');
    }

    public function show(CourseEnrollment $enrollment)
    {
        $enrollment->load(['user', 'course.trainer', 'course.schedules']);

        return Inertia::render('Admin/Enrollments/Show', [
            'enrollment' => $enrollment,
        ]);
    }

    public function update(Request $request, CourseEnrollment $enrollment)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,completed,cancelled,waiting',
        ]);

        $enrollment->update($validated);

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment updated successfully.');
    }

    public function destroy(CourseEnrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->route('enrollments.index')
            ->with('success', 'Enrollment deleted successfully.');
    }

    // Member enrolls in a course
    public function enroll(Request $request, Course $course)
    {
        $user = auth()->user();

        // Check authorization
        if (!$user->can('enroll', $course)) {
            return back()->withErrors(['error' => 'You cannot enroll in this course.']);
        }

        CourseEnrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'enrollment_date' => now(),
            'status' => 'active',
        ]);

        return back()->with('success', 'Successfully enrolled in the course.');
    }

    // Member cancels enrollment
    public function cancelEnrollment(CourseEnrollment $enrollment)
    {
        $this->authorize('cancel', $enrollment);

        $enrollment->update(['status' => 'cancelled']);

        return back()->with('success', 'Enrollment cancelled.');
    }

    // Member's enrollments
    public function myEnrollments()
    {
        $enrollments = auth()->user()->enrollments()
            ->with(['course.trainer', 'course.schedules'])
            ->latest()
            ->get();

        return Inertia::render('Member/Enrollments', [
            'enrollments' => $enrollments,
        ]);
    }
}
