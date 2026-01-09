<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Exports\MembersExport;
use App\Exports\TrainersExport;
use App\Exports\AdminsExport;
use App\Imports\MembersImport;
use App\Imports\TrainersImport;
use App\Imports\AdminsImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $plans = SubscriptionPlan::query()
            ->where('is_active', true)
            ->orderBy('price')
            ->get();

        return view('admin.users.create', compact('plans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'height' => 'nullable|numeric|min:0|max:9999.99',
            'weight' => 'nullable|numeric|min:0|max:9999.99',
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => 'required|in:admin,member',
            'subscription_plan_id' => 'nullable|integer|exists:subscription_plans,id',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'height' => $validated['height'] ?? null,
            'weight' => $validated['weight'] ?? null,
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        $user->assignRole($validated['role']);

        // If creating a member, also create a membership.
        // - If a plan is selected: create an ACTIVE membership (paid)
        // - If no plan: create a PENDING membership (unpaid)
        if ($validated['role'] === 'member') {
            $today = now()->toDateString();

            $selectedPlanId = $validated['subscription_plan_id'] ?? null;

            if ($selectedPlanId) {
                $plan = SubscriptionPlan::where('id', $selectedPlanId)->first();
                if ($plan) {
                    $membership = Membership::create([
                        'user_id' => $user->id,
                        'subscription_plan_id' => $plan->id,
                        'start_date' => $today,
                        'end_date' => now()->addMonths((int) $plan->duration_months)->toDateString(),
                        'total_price' => $plan->final_price,
                        'status' => 'active',
                        'payment_confirmed' => true,
                        'notes' => 'Created by admin (plan selected on user creation).',
                    ]);

                    Payment::create([
                        'membership_id' => $membership->id,
                        'amount' => $plan->final_price,
                        'payment_method' => 'cash',
                        'transaction_id' => 'TXN-' . strtoupper(Str::random(10)),
                        'status' => 'completed',
                        'notes' => 'Payment created by admin during user creation.',
                    ]);
                }
            } else {
                // Membership table requires a plan; use a hidden placeholder plan for unpaid/pending.
                $pendingPlan = SubscriptionPlan::firstOrCreate(
                    ['slug' => 'pending-unpaid'],
                    [
                        'name' => 'Pending (Unpaid)',
                        'duration_months' => 1,
                        'price' => 0,
                        'discount_percentage' => 0,
                        'features' => [],
                        'is_popular' => false,
                        'is_active' => false,
                    ]
                );

                // Ensure slug is valid/unique if it ever changes.
                if (!$pendingPlan->slug) {
                    $pendingPlan->slug = Str::slug($pendingPlan->name) ?: 'pending-unpaid';
                    $pendingPlan->save();
                }

                Membership::create([
                    'user_id' => $user->id,
                    'subscription_plan_id' => $pendingPlan->id,
                    'start_date' => $today,
                    'end_date' => now()->addMonths((int) $pendingPlan->duration_months)->toDateString(),
                    'total_price' => 0,
                    'status' => 'pending',
                    'payment_confirmed' => false,
                    'notes' => 'Created by admin with no plan selected (pending/unpaid).',
                ]);
            }
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully!');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'height' => 'nullable|numeric|min:0|max:9999.99',
            'weight' => 'nullable|numeric|min:0|max:9999.99',
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'role' => 'required|in:admin,member',
            'is_active' => 'boolean',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;
        $user->height = $validated['height'] ?? null;
        $user->weight = $validated['weight'] ?? null;
        $user->is_active = $request->has('is_active');

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();
        $user->syncRoles([$validated['role']]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully!');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'You cannot delete your own account!');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully!');
    }

    public function exportMembers()
    {
        return Excel::download(new MembersExport, 'members.xlsx');
    }

    public function exportTrainers()
    {
        return Excel::download(new TrainersExport, 'trainers.xlsx');
    }

    public function exportAdmins()
    {
        return Excel::download(new AdminsExport, 'admins.xlsx');
    }

    public function importMembers(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Excel::import(new MembersImport, $request->file('file'));

            return redirect()->route('admin.users.index')
                ->with('success', 'Members imported successfully! (Existing emails were skipped)');
        } catch (\Exception $e) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Error importing members: ' . $e->getMessage());
        }
    }

    public function importTrainers(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Excel::import(new TrainersImport, $request->file('file'));

            return redirect()->route('admin.users.index')
                ->with('success', 'Trainers imported successfully! (Existing emails were skipped)');
        } catch (\Exception $e) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Error importing trainers: ' . $e->getMessage());
        }
    }

    public function importAdmins(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Excel::import(new AdminsImport, $request->file('file'));

            return redirect()->route('admin.users.index')
                ->with('success', 'Admins imported successfully! (Existing emails were skipped)');
        } catch (\Exception $e) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Error importing admins: ' . $e->getMessage());
        }
    }
}
