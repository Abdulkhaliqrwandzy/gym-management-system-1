<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use App\Models\User;
use App\Models\SubscriptionPlan;
use App\Models\Payment;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Inertia\Inertia;

class MembershipController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Membership::class, 'membership');
    }

    public function index(Request $request)
    {
        $query = Membership::query()
            ->with(['user:id,name,email', 'subscriptionPlan:id,name,duration_months'])
            ->when($request->search, function ($q, $search) {
                $q->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($q, $status) {
                $q->where('status', $status);
            })
            ->when($request->plan_id, function ($q, $planId) {
                $q->where('subscription_plan_id', $planId);
            });

        $memberships = $query->latest()->paginate(15)->withQueryString();

        return Inertia::render('Admin/Memberships/Index', [
            'memberships' => $memberships,
            'plans' => SubscriptionPlan::where('is_active', true)->get(['id', 'name']),
            'filters' => $request->only(['search', 'status', 'plan_id']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Memberships/Create', [
            'users' => User::role('member')->where('is_active', true)->get(['id', 'name', 'email']),
            'plans' => SubscriptionPlan::where('is_active', true)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'subscription_plan_id' => 'required|exists:subscription_plans,id',
            'start_date' => 'required|date',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $plan = SubscriptionPlan::findOrFail($validated['subscription_plan_id']);
        $startDate = Carbon::parse($validated['start_date']);

        $membership = Membership::create([
            'user_id' => $validated['user_id'],
            'subscription_plan_id' => $validated['subscription_plan_id'],
            'start_date' => $startDate,
            'end_date' => $startDate->copy()->addMonths($plan->duration_months),
            'total_price' => $plan->final_price,
            'status' => 'pending',
            'payment_method' => $validated['payment_method'],
            'notes' => $validated['notes'] ?? null,
        ]);

        // Create payment record
        Payment::create([
            'membership_id' => $membership->id,
            'amount' => $plan->final_price,
            'payment_method' => $validated['payment_method'],
            'status' => 'pending',
        ]);

        return redirect()->route('memberships.index')
            ->with('success', 'Membership created successfully.');
    }

    public function show(Membership $membership)
    {
        $membership->load(['user', 'subscriptionPlan', 'payments']);

        return Inertia::render('Admin/Memberships/Show', [
            'membership' => $membership,
        ]);
    }

    public function edit(Membership $membership)
    {
        return Inertia::render('Admin/Memberships/Edit', [
            'membership' => $membership->load(['user', 'subscriptionPlan']),
            'plans' => SubscriptionPlan::where('is_active', true)->get(),
        ]);
    }

    public function update(Request $request, Membership $membership)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,expired,cancelled,pending,suspended',
            'end_date' => 'nullable|date|after:start_date',
            'notes' => 'nullable|string',
        ]);

        $membership->update($validated);

        return redirect()->route('memberships.index')
            ->with('success', 'Membership updated successfully.');
    }

    public function destroy(Membership $membership)
    {
        if ($membership->status === 'active') {
            return back()->withErrors(['error' => 'Cannot delete active membership.']);
        }

        $membership->delete();

        return redirect()->route('memberships.index')
            ->with('success', 'Membership deleted successfully.');
    }

    public function confirm(Membership $membership)
    {
        $this->authorize('update', $membership);

        $membership->update([
            'status' => 'active',
            'payment_confirmed' => true,
        ]);

        // Update associated payment
        $membership->payments()->where('status', 'pending')->update([
            'status' => 'completed',
        ]);

        return back()->with('success', 'Membership confirmed.');
    }

    public function cancel(Membership $membership)
    {
        $this->authorize('cancel', $membership);

        $membership->update(['status' => 'cancelled']);

        return back()->with('success', 'Membership cancelled.');
    }

    // Member's own memberships
    public function myMemberships()
    {
        $memberships = auth()->user()->memberships()
            ->with('subscriptionPlan')
            ->latest()
            ->get();

        return Inertia::render('Member/Memberships', [
            'memberships' => $memberships,
        ]);
    }

    // Subscribe to a plan
    public function subscribe(Request $request, SubscriptionPlan $plan)
    {
        $user = auth()->user();

        // Check if user already has active membership
        if ($user->activeMembership) {
            return back()->withErrors(['error' => 'You already have an active membership.']);
        }

        $membership = Membership::create([
            'user_id' => $user->id,
            'subscription_plan_id' => $plan->id,
            'start_date' => now(),
            'end_date' => now()->addMonths($plan->duration_months),
            'total_price' => $plan->final_price,
            'status' => 'pending',
            'payment_method' => $request->payment_method ?? 'pending',
        ]);

        Payment::create([
            'membership_id' => $membership->id,
            'amount' => $plan->final_price,
            'payment_method' => $request->payment_method ?? 'pending',
            'status' => 'pending',
        ]);

        return redirect()->route('payments.checkout', $membership)
            ->with('success', 'Please complete your payment.');
    }
}
