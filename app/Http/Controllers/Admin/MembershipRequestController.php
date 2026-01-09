<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipRequest;
use App\Models\Membership;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MembershipRequestController extends Controller
{
    /**
     * Show all membership requests for admin.
     */
    public function index(Request $request)
    {
        $query = MembershipRequest::with(['user', 'subscriptionPlan']);

        if ($request->search) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        } else {
            // Default to showing pending first
            $query->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')");
        }

        $requests = $query->orderByDesc('created_at')->paginate(15);

        $pendingCount = MembershipRequest::where('status', 'pending')->count();

        return view('admin.membership-requests.index', compact('requests', 'pendingCount'));
    }

    /**
     * Approve a membership request.
     */
    public function approve(Request $request, MembershipRequest $membershipRequest)
    {
        if (!$membershipRequest->isPending()) {
            return redirect()->route('admin.membership-requests.index')
                ->with('error', __('messages.membership_request.not_pending'));
        }

        $plan = $membershipRequest->subscriptionPlan;
        $user = $membershipRequest->user;

        // Create the membership
        $startDate = now();
        $membership = Membership::create([
            'user_id' => $user->id,
            'subscription_plan_id' => $plan->id,
            'start_date' => $startDate,
            'end_date' => $startDate->copy()->addDays($plan->duration_days),
            'total_price' => $plan->final_price,
            'status' => 'active',
        ]);

        // Create payment record
        Payment::create([
            'membership_id' => $membership->id,
            'amount' => $plan->final_price,
            'payment_method' => 'cash',
            'transaction_id' => 'TXN-' . strtoupper(Str::random(10)),
            'status' => 'completed',
            'notes' => __('messages.membership_request.payment_note', ['plan' => $plan->name]),
        ]);

        // Update request status
        $membershipRequest->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'admin_notes' => $request->input('admin_notes'),
        ]);

        return redirect()->route('admin.membership-requests.index')
            ->with('success', __('messages.membership_request.approved_success', ['name' => $user->name]));
    }

    /**
     * Reject a membership request.
     */
    public function reject(Request $request, MembershipRequest $membershipRequest)
    {
        if (!$membershipRequest->isPending()) {
            return redirect()->route('admin.membership-requests.index')
                ->with('error', __('messages.membership_request.not_pending'));
        }

        $membershipRequest->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'admin_notes' => $request->input('admin_notes'),
        ]);

        return redirect()->route('admin.membership-requests.index')
            ->with('success', __('messages.membership_request.rejected_success'));
    }
}
