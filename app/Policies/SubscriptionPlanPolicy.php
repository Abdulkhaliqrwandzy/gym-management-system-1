<?php

namespace App\Policies;

use App\Models\User;
use App\Models\SubscriptionPlan;
use Illuminate\Auth\Access\HandlesAuthorization;

class SubscriptionPlanPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return true; // Everyone can view subscription plans
    }

    public function view(User $user, SubscriptionPlan $subscriptionPlan): bool
    {
        return true; // Everyone can view subscription plans
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, SubscriptionPlan $subscriptionPlan): bool
    {
        // Admins can update if no active memberships exist
        if (!$user->hasRole('admin')) {
            return false;
        }

        // Prevent updating if there are active memberships
        if ($subscriptionPlan->hasActiveMemberships()) {
            return false;
        }

        return true;
    }

    public function delete(User $user, SubscriptionPlan $subscriptionPlan): bool
    {
        // Only admins can delete
        if (!$user->hasRole('admin')) {
            return false;
        }

        // Cannot delete if there are any memberships (even expired)
        if ($subscriptionPlan->memberships()->count() > 0) {
            return false;
        }

        return true;
    }

    public function restore(User $user, SubscriptionPlan $subscriptionPlan): bool
    {
        return $user->hasRole('admin');
    }

    public function forceDelete(User $user, SubscriptionPlan $subscriptionPlan): bool
    {
        return $user->hasRole('admin');
    }

    // Check if plan can be purchased
    public function canPurchase(User $user, SubscriptionPlan $subscriptionPlan): bool
    {
        // Only members can purchase
        if (!$user->hasRole('member')) {
            return false;
        }

        // Check if plan is active
        if (!$subscriptionPlan->is_active) {
            return false;
        }

        // Check if user already has an active subscription
        if ($user->activeMembership) {
            return false;
        }

        return true;
    }

    // Check if plan can be renewed
    public function canRenew(User $user, SubscriptionPlan $subscriptionPlan): bool
    {
        // Only members can renew
        if (!$user->hasRole('member')) {
            return false;
        }

        // Check if plan is active
        if (!$subscriptionPlan->is_active) {
            return false;
        }

        // User must have an active or recently expired membership
        $membership = $user->memberships()->latest()->first();

        if (!$membership) {
            return false;
        }

        // Can renew if membership is expired or expiring soon (within 7 days)
        if ($membership->status === 'active') {
            return $membership->remaining_days <= 7;
        }

        return $membership->status === 'expired' &&
               $membership->end_date->diffInDays(now()) <= 30;
    }
}
