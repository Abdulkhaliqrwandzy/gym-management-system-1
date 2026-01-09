@extends('layouts.app')

@section('title', __('messages.dashboard'))
@section('page-title', __('messages.dashboard'))

@section('content')
<div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl p-6 text-white">
        <h1 class="text-2xl font-bold mb-2">{{ __('messages.welcome_back_name', ['name' => auth()->user()->name]) }}</h1>
        <p class="text-indigo-100">{{ __('messages.admin.whats_happening_today') }}</p>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Total Members -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Total Members</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($stats['totalMembers']) }}</p>
                    <p class="text-xs text-green-600 mt-1">
                    <i class="fas fa-user-check mr-1"></i>
                        {{ __('messages.admin.active_count', ['count' => $stats['activeMembers']]) }}
                </p>
            </div>
        </div>

        <!-- Active Courses -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">{{ __('messages.active_courses') }}</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['activeCourses'] }}</p>
                <p class="text-xs text-purple-600 mt-1">
                    <i class="fas fa-calendar-check mr-1"></i>
                        {{ __('messages.admin.running_now') }}
                </p>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">{{ __('messages.total_revenue') }}</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">IQD {{ number_format($stats['totalRevenue'], 2) }}</p>
                <p class="text-xs text-green-600 mt-1">
                    <i class="fas fa-dollar-sign mr-1"></i>
                        {{ __('messages.admin.completed_payments') }}
                </p>
            </div>
        </div>

    </div>

    <!-- Second Row Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Active Memberships -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">{{ __('messages.active_memberships') }}</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['activeMemberships'] }}</p>
            </div>
        </div>

        <!-- Today's Attendance -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">{{ __('messages.today_attendance') }}</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['todayAttendance'] }}</p>
            </div>
        </div>

        <!-- Pending Payments -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">{{ __('messages.pending_payments') }}</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['pendingPayments'] }}</p>
            </div>
        </div>

        <!-- Refunded / Cancelled Members -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Refunded / Cancelled Members</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($stats['refundedOrCancelledMembers'] ?? 0) }}</p>
            </div>
        </div>
    </div>

    <!-- Tables Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Members -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="p-6 border-b border-gray-100 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('messages.recent_members') }}</h3>
                    <a href="{{ route('admin.users.index') }}" class="text-sm text-indigo-600 hover:text-indigo-700 dark:text-indigo-300 dark:hover:text-indigo-200">
                        {{ __('messages.view_all_arrow') }}
                    </a>
                </div>
            </div>
            <div class="p-6">
                @if($recentMembers->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentMembers as $member)
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                    {{ strtoupper(substr($member->name, 0, 1)) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">{{ $member->name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $member->email }}</p>
                                </div>
                                <span class="text-xs text-gray-400 dark:text-gray-500">{{ $member->created_at->diffForHumans() }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 dark:text-gray-400 text-sm text-center py-4">No recent members</p>
                @endif
            </div>
        </div>

        <!-- Expiring Memberships -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="p-6 border-b border-gray-100 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('messages.expiring_memberships') }}</h3>
                    <a href="{{ route('admin.memberships.index') }}" class="text-sm text-indigo-600 hover:text-indigo-700 dark:text-indigo-300 dark:hover:text-indigo-200">
                        {{ __('messages.view_all_arrow') }}
                    </a>
                </div>
            </div>
            <div class="p-6">
                @if($expiringMemberships->count() > 0)
                    <div class="space-y-4">
                        @foreach($expiringMemberships as $membership)
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-exclamation-triangle text-amber-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $membership->user->name ?? 'Unknown' }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $membership->subscriptionPlan->name ?? 'Unknown Plan' }}</p>
                                    </div>
                                </div>
                                <span class="text-xs px-2 py-1 bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-200 rounded-full">
                                    {{ \Carbon\Carbon::parse($membership->end_date)->diffForHumans() }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 dark:text-gray-400 text-sm text-center py-4">No memberships expiring soon</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
