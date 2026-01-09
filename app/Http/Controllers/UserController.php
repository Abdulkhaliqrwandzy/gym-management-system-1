<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Trainer;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;

class UserController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(User::class, 'user');
    }

    public function index(Request $request)
    {
        $query = User::query()
            ->with(['trainer', 'subscriptionPlan', 'roles'])
            ->when($request->search, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($request->role, function ($q, $role) {
                $q->role($role);
            })
            ->when($request->status !== null, function ($q) use ($request) {
                $q->where('is_active', $request->status === 'active');
            });

        $users = $query->latest()->paginate(15)->withQueryString();

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'filters' => $request->only(['search', 'role', 'status']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Users/Create', [
            'trainers' => Trainer::where('is_active', true)->get(['id', 'name']),
            'subscriptionPlans' => SubscriptionPlan::where('is_active', true)->get(['id', 'name', 'price']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'emergency_contact' => 'nullable|string|max:255',
            'medical_notes' => 'nullable|string',
            'trainer_id' => 'nullable|exists:trainers,id',
            'subscription_plan_id' => 'nullable|exists:subscription_plans,id',
            'role' => 'required|in:admin,trainer,member',
        ]);

        // Check admin limit
        if ($validated['role'] === 'admin' && !User::canCreateAdmin()) {
            return back()->withErrors(['role' => 'Maximum 3 admin users allowed.']);
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'emergency_contact' => $validated['emergency_contact'] ?? null,
            'medical_notes' => $validated['medical_notes'] ?? null,
            'trainer_id' => $validated['trainer_id'] ?? null,
            'subscription_plan_id' => $validated['subscription_plan_id'] ?? null,
            'join_date' => now(),
            'is_active' => true,
        ]);

        $user->assignRole($validated['role']);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        $user->load([
            'trainer',
            'subscriptionPlan',
            'memberships.subscriptionPlan',
            'enrollments.course',
            'attendances' => fn($q) => $q->latest()->take(20),
            'roles',
        ]);

        return Inertia::render('Admin/Users/Show', [
            'user' => $user,
        ]);
    }

    public function edit(User $user)
    {
        $user->load('roles');

        return Inertia::render('Admin/Users/Edit', [
            'user' => $user,
            'trainers' => Trainer::where('is_active', true)->get(['id', 'name']),
            'subscriptionPlans' => SubscriptionPlan::where('is_active', true)->get(['id', 'name', 'price']),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'emergency_contact' => 'nullable|string|max:255',
            'medical_notes' => 'nullable|string',
            'trainer_id' => 'nullable|exists:trainers,id',
            'subscription_plan_id' => 'nullable|exists:subscription_plans,id',
            'is_active' => 'boolean',
            'role' => 'sometimes|in:admin,trainer,member',
        ]);

        // Check admin limit if changing to admin
        if (isset($validated['role']) && $validated['role'] === 'admin' && !$user->hasRole('admin')) {
            if (!User::canCreateAdmin()) {
                return back()->withErrors(['role' => 'Maximum 3 admin users allowed.']);
            }
        }

        $userData = collect($validated)->except(['password', 'role'])->toArray();

        if (!empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }

        $user->update($userData);

        if (isset($validated['role'])) {
            $user->syncRoles([$validated['role']]);
        }

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if (!$user->canBeDeleted()) {
            return back()->withErrors(['error' => 'User cannot be deleted due to existing records.']);
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully.');
    }

    public function toggleStatus(User $user)
    {
        $this->authorize('activate', $user);

        $user->update(['is_active' => !$user->is_active]);

        return back()->with('success', 'User status updated.');
    }
}
