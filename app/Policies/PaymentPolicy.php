<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Payment;
use Illuminate\Auth\Access\HandlesAuthorization;

class PaymentPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'member']);
    }

    public function view(User $user, Payment $payment): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->id === $payment->membership->user_id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'member']);
    }

    public function update(User $user, Payment $payment): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Payment $payment): bool
    {
        return $user->hasRole('admin') && $payment->status === 'pending';
    }

    public function restore(User $user, Payment $payment): bool
    {
        return $user->hasRole('admin');
    }

    public function forceDelete(User $user, Payment $payment): bool
    {
        return $user->hasRole('admin');
    }

    // Additional permissions
    public function confirm(User $user, Payment $payment): bool
    {
        return $user->hasRole('admin') && $payment->status === 'pending';
    }

    public function refund(User $user, Payment $payment): bool
    {
        return $user->hasRole('admin') && $payment->status === 'completed';
    }

    // View payment history
    public function viewHistory(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'member']);
    }

    // Generate invoice
    public function generateInvoice(User $user, Payment $payment): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->id === $payment->membership->user_id;
    }
}
