<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Membership;
use Illuminate\Auth\Access\HandlesAuthorization;

class MembershipPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function view(User $user, Membership $membership): bool
    {
        // Admins can view all
        if ($user->hasRole('admin')) {
            return true;
        }

        // Users can view their own memberships
        return $user->id === $membership->user_id;
    }

    public function create(User $user): bool
    {
        // Only admins can create memberships directly
        return $user->hasRole('admin');
    }

    public function update(User $user, Membership $membership): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Membership $membership): bool
    {
        // Only admins can delete
        if (!$user->hasRole('admin')) {
            return false;
        }

        // Cannot delete active memberships
        if ($membership->status === 'active') {
            return false;
        }

        // Cannot delete if there are payments
        if ($membership->payments()->count() > 0) {
            return false;
        }

        return true;
    }

    public function restore(User $user, Membership $membership): bool
    {
        return $user->hasRole('admin');
    }

    public function forceDelete(User $user, Membership $membership): bool
    {
        return $user->hasRole('admin');
    }

    // Check if membership can be renewed
    public function renew(User $user, Membership $membership): bool
    {
        // User must own the membership
        if ($user->id !== $membership->user_id) {
            return false;
        }

        // Only members can renew
        if (!$user->hasRole('member')) {
            return false;
        }

        // Check membership status
        if ($membership->status === 'active') {
            // Can renew if expiring soon (within 7 days)
            return $membership->remaining_days <= 7;
        }

        if ($membership->status === 'expired') {
            // Can renew if expired within last 30 days
            return $membership->end_date->diffInDays(now()) <= 30;
        }

        return false;
    }

    // Check if membership can be cancelled
    public function cancel(User $user, Membership $membership): bool
    {
        // Admins can cancel any membership
        if ($user->hasRole('admin')) {
            return true;
        }

        // Users can only cancel their own pending memberships
        return $user->id === $membership->user_id &&
               $membership->status === 'pending';
    }

    // Check if membership can be suspended
    public function suspend(User $user, Membership $membership): bool
    {
        return $user->hasRole('admin') &&
               $membership->status === 'active';
    }

    // Check if membership can be activated
    public function activate(User $user, Membership $membership): bool
    {
        return $user->hasRole('admin') &&
               $membership->status === 'pending' &&
               $membership->payment_confirmed;
    }

    // Check if membership payment can be confirmed
    public function confirmPayment(User $user, Membership $membership): bool
    {
        return $user->hasRole('admin') &&
               $membership->status === 'pending' &&
               !$membership->payment_confirmed;
    }
}
