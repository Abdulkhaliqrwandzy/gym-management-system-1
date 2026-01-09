<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        \App\Models\User::class => \App\Policies\UserPolicy::class,
        \App\Models\Trainer::class => \App\Policies\TrainerPolicy::class,
        \App\Models\Course::class => \App\Policies\CoursePolicy::class,
        \App\Models\Schedule::class => \App\Policies\SchedulePolicy::class,
        \App\Models\SubscriptionPlan::class => \App\Policies\SubscriptionPlanPolicy::class,
        \App\Models\Membership::class => \App\Policies\MembershipPolicy::class,
        \App\Models\CourseEnrollment::class => \App\Policies\CourseEnrollmentPolicy::class,
        \App\Models\Attendance::class => \App\Policies\AttendancePolicy::class,
        \App\Models\Payment::class => \App\Policies\PaymentPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        // Admin gate
        Gate::define('is-admin', function ($user) {
            return $user->hasRole('admin');
        });

        // Member gate
        Gate::define('is-member', function ($user) {
            return $user->hasRole('member');
        });

        // Trainer gate
        Gate::define('is-trainer', function ($user) {
            return $user->hasRole('trainer');
        });

        // Additional gates
        Gate::define('manage-users', function ($user) {
            return $user->hasRole('admin');
        });

        Gate::define('manage-courses', function ($user) {
            return $user->hasRole('admin');
        });

        Gate::define('manage-subscriptions', function ($user) {
            return $user->hasRole('admin');
        });

        Gate::define('view-reports', function ($user) {
            return $user->hasRole('admin');
        });

        Gate::define('view-own-profile', function ($user, $profileUser) {
            return $user->id === $profileUser->id || $user->hasRole('admin');
        });
    }
}
