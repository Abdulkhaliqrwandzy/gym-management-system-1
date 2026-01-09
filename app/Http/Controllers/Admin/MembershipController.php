<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MembershipController extends Controller
{
    public function index(Request $request)
    {
        $query = Membership::with(['user', 'subscriptionPlan']);

        if ($request->search) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $memberships = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.memberships.index', compact('memberships'));
    }

    public function create()
    {
        $users = User::role('member')->get();
        $plans = SubscriptionPlan::where('is_active', true)->get();
        return view('admin.memberships.create', compact('users', 'plans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'subscription_plan_id' => 'required|exists:subscription_plans,id',
            'start_date' => 'required|date',
        ]);

        $plan = SubscriptionPlan::findOrFail($validated['subscription_plan_id']);
        $startDate = \Carbon\Carbon::parse($validated['start_date']);

        $membership = Membership::create([
            'user_id' => $validated['user_id'],
            'subscription_plan_id' => $validated['subscription_plan_id'],
            'start_date' => $startDate,
            'end_date' => $startDate->copy()->addDays($plan->duration_days),
            'total_price' => $plan->final_price,
            'status' => 'active',
        ]);

        // Create payment record for revenue tracking
        Payment::create([
            'membership_id' => $membership->id,
            'amount' => $plan->final_price,
            'payment_method' => 'cash',
            'transaction_id' => 'TXN-' . strtoupper(Str::random(10)),
            'status' => 'completed',
            'notes' => 'Payment for ' . $plan->name . ' membership',
        ]);

        return redirect()->route('admin.memberships.index')
            ->with('success', 'Membership created successfully!');
    }

    public function edit(Membership $membership)
    {
        $users = User::role('member')->get();
        $plans = SubscriptionPlan::where('is_active', true)->get();
        return view('admin.memberships.edit', compact('membership', 'users', 'plans'));
    }

    public function update(Request $request, Membership $membership)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,active,expired,cancelled',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $membership->update($validated);

        return redirect()->route('admin.memberships.index')
            ->with('success', 'Membership updated successfully!');
    }

    public function destroy(Membership $membership)
    {
        $membership->delete();

        return redirect()->route('admin.memberships.index')
            ->with('success', 'Membership deleted successfully!');
    }

    public function invoice(Membership $membership)
    {
        $membership->load(['user', 'subscriptionPlan', 'payments' => function ($q) {
            $q->orderByDesc('created_at');
        }]);

        $plan = $membership->subscriptionPlan;
        $user = $membership->user;

        $payment = $membership->payments
            ->firstWhere('status', 'completed')
            ?? $membership->payments->first();

        $durationMonths = $plan?->duration_months;
        if (!$durationMonths && $membership->start_date && $membership->end_date) {
            $durationMonths = max(1, $membership->start_date->diffInMonths($membership->end_date));
        }

        $invoiceNumber = 'INV-' . str_pad((string) $membership->id, 6, '0', STR_PAD_LEFT);

        return view('admin.memberships.invoice', compact(
            'membership',
            'plan',
            'user',
            'payment',
            'durationMonths',
            'invoiceNumber'
        ));
    }
}
