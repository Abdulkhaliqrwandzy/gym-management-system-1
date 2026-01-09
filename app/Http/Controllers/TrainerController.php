<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class TrainerController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Trainer::class, 'trainer');
    }

    public function index(Request $request)
    {
        $query = Trainer::query()
            ->withCount(['courses', 'users'])
            ->when($request->search, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('specialty', 'like', "%{$search}%");
                });
            })
            ->when($request->status !== null, function ($q) use ($request) {
                $q->where('is_active', $request->status === 'active');
            });

        $trainers = $query->latest()->paginate(15)->withQueryString();

        return Inertia::render('Admin/Trainers/Index', [
            'trainers' => $trainers,
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Trainers/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:trainers',
            'phone' => 'required|string|max:20',
            'specialty' => 'required|string|max:255',
            'experience_years' => 'required|integer|min:0',
            'bio' => 'nullable|string',
            'certifications' => 'nullable|array',
            'certifications.*' => 'string',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('trainers', 'public');
        }

        Trainer::create($validated);

        return redirect()->route('trainers.index')
            ->with('success', 'Trainer created successfully.');
    }

    public function show(Trainer $trainer)
    {
        $trainer->load([
            'courses.schedules',
            'users' => fn($q) => $q->take(10),
        ]);

        return Inertia::render('Admin/Trainers/Show', [
            'trainer' => $trainer,
        ]);
    }

    public function edit(Trainer $trainer)
    {
        return Inertia::render('Admin/Trainers/Edit', [
            'trainer' => $trainer,
        ]);
    }

    public function update(Request $request, Trainer $trainer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:trainers,email,' . $trainer->id,
            'phone' => 'required|string|max:20',
            'specialty' => 'required|string|max:255',
            'experience_years' => 'required|integer|min:0',
            'bio' => 'nullable|string',
            'certifications' => 'nullable|array',
            'certifications.*' => 'string',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($trainer->image) {
                Storage::disk('public')->delete($trainer->image);
            }
            $validated['image'] = $request->file('image')->store('trainers', 'public');
        }

        $trainer->update($validated);

        return redirect()->route('trainers.index')
            ->with('success', 'Trainer updated successfully.');
    }

    public function destroy(Trainer $trainer)
    {
        if ($trainer->courses()->count() > 0 || $trainer->users()->count() > 0) {
            return back()->withErrors(['error' => 'Trainer has associated courses or members.']);
        }

        if ($trainer->image) {
            Storage::disk('public')->delete($trainer->image);
        }

        $trainer->delete();

        return redirect()->route('trainers.index')
            ->with('success', 'Trainer deleted successfully.');
    }
}
