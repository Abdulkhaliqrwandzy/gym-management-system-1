@extends('layouts.app')

@section('title', __('messages.membership_request.subscribe_to_plan'))
@section('page-title', __('messages.membership_request.subscribe_to_plan'))

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <p class="text-gray-600 dark:text-gray-300">{{ __('messages.membership_request.choose_plan_desc') }}</p>
        <a href="{{ route('member.my-requests') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-700 transition">
            <i class="fas fa-history mr-2"></i>
            {{ __('messages.membership_request.my_requests') }}
        </a>
    </div>

    <!-- Alerts -->
    @if($hasActiveMembership)
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center">
        <i class="fas fa-check-circle mr-2"></i>
        {{ __('messages.membership_request.already_have_active') }}
    </div>
    @endif

    @if($pendingRequest)
    <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-3 rounded-lg flex items-center">
        <i class="fas fa-clock mr-2"></i>
        {{ __('messages.membership_request.already_pending') }}
        <a href="{{ route('member.my-requests') }}" class="ml-2 underline">{{ __('messages.membership_request.view_request') }}</a>
    </div>
    @endif

    <!-- Plans Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($plans as $plan)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-lg transition">
            <div class="p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ $plan->name }}</h3>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">{{ $plan->duration_days }} {{ __('messages.membership_request.days') }}</p>
                    </div>
                </div>

                <div class="mb-6">
                    <span class="text-4xl font-bold text-indigo-600">{{ number_format($plan->price, 0) }}</span>
                    <span class="text-gray-500 dark:text-gray-400">IQD</span>
                </div>

                @if($plan->description)
                <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">{{ $plan->description }}</p>
                @endif

                @php
                    $features = is_array($plan->features) ? $plan->features : (is_string($plan->features) ? json_decode($plan->features, true) : []);
                @endphp
                @if(!empty($features))
                <ul class="space-y-2 mb-6">
                    @foreach($features as $feature)
                    <li class="flex items-center text-sm text-gray-600 dark:text-gray-300">
                        <i class="fas fa-check text-green-500 mr-2"></i>
                        {{ $feature }}
                    </li>
                    @endforeach
                </ul>
                @endif

                <div class="pt-4 border-t border-gray-100 dark:border-gray-700">
                    @if($hasActiveMembership || $pendingRequest)
                    <button disabled class="w-full px-4 py-3 bg-gray-200 text-gray-500 rounded-lg cursor-not-allowed">
                        {{ $hasActiveMembership ? __('messages.membership_request.already_subscribed') : __('messages.membership_request.request_pending') }}
                    </button>
                    @else
                    <form action="{{ route('member.plans.request', $plan) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full px-4 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-lg font-medium">
                            <i class="fas fa-paper-plane mr-2"></i>
                            {{ __('messages.membership_request.request_plan') }}
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-12 text-center">
            <i class="fas fa-tags text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 dark:text-gray-400">{{ __('messages.membership_request.no_plans') }}</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
