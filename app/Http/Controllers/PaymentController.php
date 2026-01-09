<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Membership;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Payment::class, 'payment');
    }

    public function index(Request $request)
    {
        $query = Payment::query()
            ->with(['membership.user:id,name,email', 'membership.subscriptionPlan:id,name'])
            ->when($request->search, function ($q, $search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                    ->orWhereHas('membership.user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->when($request->status, function ($q, $status) {
                $q->where('status', $status);
            })
            ->when($request->method, function ($q, $method) {
                $q->where('payment_method', $method);
            })
            ->when($request->from, function ($q, $from) {
                $q->whereDate('created_at', '>=', $from);
            })
            ->when($request->to, function ($q, $to) {
                $q->whereDate('created_at', '<=', $to);
            });

        $payments = $query->latest()->paginate(15)->appends($request->query());

        $stats = [
            'total' => Payment::where('status', 'completed')
                ->whereHas('membership', fn ($q) => $q->whereHas('user')
                    ->where('status', '!=', 'cancelled')
                    ->whereHas('subscriptionPlan', fn ($p) => $p->where('is_active', true)))
                ->sum('amount'),
            'thisMonth' => Payment::where('status', 'completed')
                ->whereHas('membership', fn ($q) => $q->whereHas('user')
                    ->where('status', '!=', 'cancelled')
                    ->whereHas('subscriptionPlan', fn ($p) => $p->where('is_active', true)))
                ->whereMonth('created_at', now()->month)
                ->sum('amount'),
            'pending' => Payment::where('status', 'pending')
                ->whereHas('membership', fn ($q) => $q->whereHas('user')
                    ->where('status', '!=', 'cancelled')
                    ->whereHas('subscriptionPlan', fn ($p) => $p->where('is_active', true)))
                ->count(),
        ];

        return Inertia::render('Admin/Payments/Index', [
            'payments' => $payments,
            'stats' => $stats,
            'filters' => $request->only(['search', 'status', 'method', 'from', 'to']),
        ]);
    }

    public function show(Payment $payment)
    {
        $payment->load(['membership.user', 'membership.subscriptionPlan']);

        return Inertia::render('Admin/Payments/Show', [
            'payment' => $payment,
        ]);
    }

    public function confirm(Payment $payment)
    {
        $this->authorize('confirm', $payment);

        $payment->update([
            'status' => 'completed',
            'transaction_id' => 'TXN-' . strtoupper(Str::random(10)),
        ]);

        // Activate membership
        $payment->membership->update([
            'status' => 'active',
            'payment_confirmed' => true,
        ]);

        return back()->with('success', 'Payment confirmed and membership activated.');
    }

    public function refund(Payment $payment)
    {
        $this->authorize('refund', $payment);

        $payment->update(['status' => 'refunded']);

        // Cancel membership
        $payment->membership->update(['status' => 'cancelled']);

        return back()->with('success', 'Payment refunded and membership cancelled.');
    }

    // Checkout page for members
    public function checkout(Membership $membership)
    {
        $this->authorize('view', $membership);

        if ($membership->payment_confirmed) {
            return redirect()->route('member.dashboard')
                ->with('error', 'Payment already confirmed.');
        }

        $membership->load(['subscriptionPlan', 'payments']);

        return Inertia::render('Member/Checkout', [
            'membership' => $membership,
        ]);
    }

    // Process payment (simplified - in real app, integrate with payment gateway)
    public function process(Request $request, Membership $membership)
    {
        $this->authorize('view', $membership);

        $validated = $request->validate([
            'payment_method' => 'required|in:credit_card,debit_card,bank_transfer,cash',
        ]);

        $payment = $membership->payments()->where('status', 'pending')->first();

        if (!$payment) {
            return back()->withErrors(['error' => 'No pending payment found.']);
        }

        // In real application, process with payment gateway here
        // For demo, we'll mark as completed

        $payment->update([
            'status' => 'completed',
            'payment_method' => $validated['payment_method'],
            'transaction_id' => 'TXN-' . strtoupper(Str::random(10)),
        ]);

        $membership->update([
            'status' => 'active',
            'payment_confirmed' => true,
            'payment_method' => $validated['payment_method'],
        ]);

        return redirect()->route('member.dashboard')
            ->with('success', 'Payment successful! Your membership is now active.');
    }

    // Member's payment history
    public function myPayments()
    {
        $payments = Payment::whereHas('membership', function ($q) {
            $q->where('user_id', auth()->id());
        })
            ->with('membership.subscriptionPlan')
            ->latest()
            ->paginate(15);

        return Inertia::render('Member/Payments', [
            'payments' => $payments,
        ]);
    }
}
