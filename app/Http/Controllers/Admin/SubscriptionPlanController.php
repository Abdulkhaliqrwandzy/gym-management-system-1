<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;

class SubscriptionPlanController extends Controller
{
    public function index()
    {
        $plans = SubscriptionPlan::orderBy('price', 'asc')->paginate(10);
        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.plans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'features' => 'nullable|string',
        ]);

        $features = $validated['features']
            ? array_map('trim', explode("\n", $validated['features']))
            : [];

        $durationMonths = (int) max(1, (int) ceil(((int) $validated['duration_days']) / 30));

        SubscriptionPlan::create([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'duration_months' => $durationMonths,
            'features' => $features,
            'is_active' => true,
        ]);

        return redirect()->route('admin.plans.index')
            ->with('success', 'Plan created successfully!');
    }

    public function edit(SubscriptionPlan $plan)
    {
        return view('admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, SubscriptionPlan $plan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'features' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $features = $validated['features']
            ? array_map('trim', explode("\n", $validated['features']))
            : [];

        $durationMonths = (int) max(1, (int) ceil(((int) $validated['duration_days']) / 30));

        $plan->update([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'duration_months' => $durationMonths,
            'features' => $features,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.plans.index')
            ->with('success', 'Plan updated successfully!');
    }

    public function destroy(SubscriptionPlan $plan)
    {
        $plan->delete();

        return redirect()->route('admin.plans.index')
            ->with('success', 'Plan deleted successfully!');
    }
}
