<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['membership.user', 'membership.subscriptionPlan'])
            ->whereHas('membership', fn ($q) => $q->whereHas('user'));

        if ($request->search) {
            $query->whereHas('membership.user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(10);
        $totalRevenue = Payment::where('status', 'completed')
            ->whereHas('membership', function ($q) {
                $q->whereHas('user')
                    ->where('status', '!=', 'cancelled')
                    ->whereHas('subscriptionPlan', fn ($p) => $p->where('is_active', true));
            })
            ->sum('amount');

        return view('admin.payments.index', compact('payments', 'totalRevenue'));
    }

    public function show(Payment $payment)
    {
        $payment->load(['membership.user', 'membership.subscriptionPlan']);
        return view('admin.payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $payment->load(['membership.user', 'membership.subscriptionPlan']);
        return view('admin.payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'transaction_id' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:completed,pending,failed,refunded'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $payment->update($validated);

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Payment deleted successfully.');
    }
}
