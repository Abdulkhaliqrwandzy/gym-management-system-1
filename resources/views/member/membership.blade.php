@extends('layouts.app')

@section('title', __('messages.nav.my_membership'))
@section('page-title', __('messages.nav.my_membership'))

@section('content')
<div class="space-y-6">
    <!-- Current Membership -->
    @if($currentMembership)
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl p-8 text-white">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-indigo-200 mb-1">{{ __('messages.member.current_plan') }}</p>
                <h2 class="text-3xl font-bold mb-2">{{ $currentMembership->subscriptionPlan->name ?? __('messages.member.unknown_plan') }}</h2>
                <div class="flex items-center space-x-4 text-indigo-100">
                    <span><i class="fas fa-calendar-alt mr-2"></i>{{ $currentMembership->start_date?->format('M d, Y') }}</span>
                    <span>→</span>
                    <span>{{ $currentMembership->end_date?->format('M d, Y') }}</span>
                </div>
            </div>
            <div class="mt-4 md:mt-0">
                @php
                    $daysLeft = now()->diffInDays($currentMembership->end_date, false);
                @endphp
                <div class="text-center">
                    <p class="text-5xl font-bold">{{ max(0, $daysLeft) }}</p>
                    <p class="text-indigo-200">{{ __('messages.membership.days_remaining') }}</p>
                </div>
            </div>
        </div>

        <!-- Progress Bar -->
        @php
            $totalDays = $currentMembership->start_date->diffInDays($currentMembership->end_date);
            $usedDays = $currentMembership->start_date->diffInDays(now());
            $progress = $totalDays > 0 ? min(100, ($usedDays / $totalDays) * 100) : 0;
        @endphp
        <div class="mt-6">
            <div class="flex justify-between text-sm text-indigo-200 mb-2">
                <span>{{ __('messages.member.started') }}</span>
                <span>{{ __('messages.member.percent_used', ['percent' => round($progress)]) }}</span>
                <span>{{ __('messages.member.expires') }}</span>
            </div>
            <div class="h-3 bg-white/20 rounded-full overflow-hidden">
                <div class="h-full bg-white rounded-full transition-all duration-500" style="width: {{ $progress }}%;"></div>
            </div>
        </div>
    </div>
    @else
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-8 text-center">
        <div class="w-20 h-20 bg-gray-100 dark:bg-gray-900/40 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-id-card text-3xl text-gray-400 dark:text-gray-500"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">{{ __('messages.membership.no_membership') }}</h3>
        <p class="text-gray-500 dark:text-gray-400 mb-6">{{ __('messages.member.no_active_membership_desc') }}</p>
    </div>
    @endif

    <!-- Membership Features -->
    @if($currentMembership && $currentMembership->subscriptionPlan)
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">{{ __('messages.member.plan_features') }}</h3>
        @php
            $features = $currentMembership->subscriptionPlan->features;
            if (is_string($features)) {
                $features = json_decode($features, true) ?? [];
            }
        @endphp
        @if($features && is_array($features) && count($features) > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @foreach($features as $feature)
            <div class="flex items-center">
                <span class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-check text-green-600 text-xs"></i>
                </span>
                <span class="text-gray-700 dark:text-gray-200">{{ $feature }}</span>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-500 dark:text-gray-400">{{ __('messages.member.no_plan_features') }}</p>
        @endif
    </div>
    @endif

    <!-- Membership History -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('messages.member.membership_history') }}</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-900/50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.membership.plan') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.membership.period') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.status') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($membershipHistory as $membership)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40">
                        <td class="px-6 py-4">
                            <p class="font-medium text-gray-900 dark:text-gray-100">{{ $membership->subscriptionPlan->name ?? __('messages.na') }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ number_format($membership->subscriptionPlan->price ?? 0, 2) }} IQD</p>
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $membership->start_date?->format('M d, Y') }} - {{ $membership->end_date?->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $membership->status === 'active' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200' : '' }}
                                {{ $membership->status === 'expired' ? 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-100' : '' }}
                                {{ $membership->status === 'cancelled' ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-200' : '' }}
                                {{ $membership->status === 'pending' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-200' : '' }}">
                                {{ __('messages.' . $membership->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                            {{ __('messages.member.no_membership_history') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
