<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TrainerController extends Controller
{
    public function index(Request $request)
    {
        $query = Trainer::query();

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('specialty', 'like', '%' . $request->search . '%');
            });
        }

        $trainers = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.trainers.index', compact('trainers'));
    }

    public function create()
    {
        return view('admin.trainers.create');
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
        ]);

        Trainer::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'specialty' => $validated['specialty'],
            'experience_years' => $validated['experience_years'],
            'bio' => $validated['bio'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->route('admin.trainers.index')
            ->with('success', 'Trainer created successfully!');
    }

    public function edit(Trainer $trainer)
    {
        return view('admin.trainers.edit', compact('trainer'));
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
            'is_active' => 'boolean',
        ]);

        $trainer->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'specialty' => $validated['specialty'],
            'experience_years' => $validated['experience_years'],
            'bio' => $validated['bio'] ?? null,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.trainers.index')
            ->with('success', 'Trainer updated successfully!');
    }

    public function destroy(Trainer $trainer)
    {
        $user = User::where('email', $trainer->email)->first();

        if ($user && method_exists($user, 'hasRole') && $user->hasRole('trainer')) {
            $roleCount = method_exists($user, 'getRoleNames') ? $user->getRoleNames()->count() : null;

            // Only delete the user account if it's strictly a trainer account.
            if ($roleCount === null || $roleCount <= 1) {
                $user->delete();
            }
        }

        $trainer->delete();

        return redirect()->route('admin.trainers.index')
            ->with('success', 'Trainer deleted successfully!');
    }
}
