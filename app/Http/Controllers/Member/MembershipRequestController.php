<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\MembershipRequest;
use App\Models\SubscriptionPlan;
use App\Models\Membership;
use Illuminate\Http\Request;

class MembershipRequestController extends Controller
{
    /**
     * Show available subscription plans for member to request.
     */
    public function plans()
    {
        $plans = SubscriptionPlan::where('is_active', true)
            ->orderBy('price')
            ->get();

        $user = auth()->user();

        // Check if user has active membership
        $hasActiveMembership = Membership::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('end_date', '>=', now())
            ->exists();

        // Check if user has pending request
        $pendingRequest = MembershipRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        return view('member.plans', compact('plans', 'hasActiveMembership', 'pendingRequest'));
    }

    /**
     * Submit a membership request for a plan.
     */
    public function request(Request $request, SubscriptionPlan $plan)
    {
        $user = auth()->user();

        // Check if user has active membership
        $hasActiveMembership = Membership::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('end_date', '>=', now())
            ->exists();

        if ($hasActiveMembership) {
            return redirect()->route('member.plans')
                ->with('error', __('messages.membership_request.already_have_active'));
        }

        // Check if user already has pending request
        $existingRequest = MembershipRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->exists();

        if ($existingRequest) {
            return redirect()->route('member.plans')
                ->with('error', __('messages.membership_request.already_pending'));
        }

        // Create membership request
        MembershipRequest::create([
            'user_id' => $user->id,
            'subscription_plan_id' => $plan->id,
            'status' => 'pending',
            'member_notes' => $request->input('notes'),
        ]);

        return redirect()->route('member.my-requests')
            ->with('success', __('messages.membership_request.submitted'));
    }

    /**
     * Show user's membership requests.
     */
    public function myRequests()
    {
        $requests = MembershipRequest::where('user_id', auth()->id())
            ->with('subscriptionPlan')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('member.my-requests', compact('requests'));
    }
}
