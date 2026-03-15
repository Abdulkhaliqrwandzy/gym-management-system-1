<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Trainer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class CourseController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Course::class, 'course');
    }

    public function index(Request $request)
    {
        // filteringggg
        $query = Course::query()
            ->with('trainer:id,name')
            ->withCount('enrollments')
            ->when($request->search, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->trainer_id, function ($q, $trainerId) {
                $q->where('trainer_id', $trainerId);
            })
            ->when($request->difficulty, function ($q, $difficulty) {
                $q->where('difficulty_level', $difficulty);
            })
            ->when($request->status !== null, function ($q) use ($request) {
                $q->where('is_active', $request->status === 'active');
            });
          //
        $courses = $query->latest()->paginate(15)->appends($request->query());

        return Inertia::render('Admin/Courses/Index', [
            'courses' => $courses,
            'trainers' => Trainer::where('is_active', true)->get(['id', 'name']),
            'filters' => $request->only(['search', 'trainer_id', 'difficulty', 'status']),
        ]);
    }



    public function create()
    {
        return Inertia::render('Admin/Courses/Create', [
            'trainers' => Trainer::where('is_active', true)->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'trainer_id' => 'required|exists:trainers,id',
            'max_members' => 'required|integer|min:1',
            'price_per_session' => 'nullable|numeric|min:0',
            'difficulty_level' => 'required|in:beginner,intermediate,advanced',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(5);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('courses', 'public');
        }

        Course::create($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course)
    {
        $course->load([
            'trainer',
            'schedules',
            'enrollments.user',
        ]);

        return Inertia::render('Admin/Courses/Show', [
            'course' => $course,
        ]);
    }

    public function edit(Course $course)
    {
        return Inertia::render('Admin/Courses/Edit', [
            'course' => $course,
            'trainers' => Trainer::where('is_active', true)->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'trainer_id' => 'required|exists:trainers,id',
            'max_members' => 'required|integer|min:1',
            'price_per_session' => 'nullable|numeric|min:0',
            'difficulty_level' => 'required|in:beginner,intermediate,advanced',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($course->image) {
                Storage::disk('public')->delete($course->image);
            }
            $validated['image'] = $request->file('image')->store('courses', 'public');
        }

        $course->update($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        if ($course->enrollments()->count() > 0) {
            return back()->withErrors(['error' => 'Course has active enrollments.']);
        }

        if ($course->image) {
            Storage::disk('public')->delete($course->image);
        }

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    // Public course listing for members
    public function browse(Request $request)
    {
        $courses = Course::query()
            ->where('is_active', true)
            ->with(['trainer:id,name,specialty', 'schedules'])
            ->when($request->search, function ($q, $search) {
                $q->where('name', 'like', "%{$search}%");
            })
            ->when($request->difficulty, function ($q, $difficulty) {
                $q->where('difficulty_level', $difficulty);
            })
            ->paginate(12)
            ->appends($request->query());

        return Inertia::render('Courses/Browse', [
            'courses' => $courses,
            'filters' => $request->only(['search', 'difficulty']),
        ]);
    }
}
