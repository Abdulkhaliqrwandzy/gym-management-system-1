@extends('layouts.app')

@section('title', 'Subscription Plans')
@section('page-title', 'Subscription Plans')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <p class="text-gray-600 dark:text-gray-300">Manage subscription plans and pricing</p>
        <a href="{{ route('admin.plans.create') }}"
           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-lg">
            <i class="fas fa-plus mr-2"></i>
            Add New Plan
        </a>
    </div>

    <!-- Alerts -->
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
    @endif

    <!-- Plans Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($plans as $plan)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-md transition {{ !$plan->is_active ? 'opacity-60' : '' }}">
            <div class="p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ $plan->name }}</h3>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">{{ $plan->duration_days }} days</p>
                    </div>
                    @if(!$plan->is_active)
                    <span class="px-2 py-1 bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-200 text-xs rounded-full">Inactive</span>
                    @endif
                </div>

                <div class="mb-6">
                    <span class="text-4xl font-bold text-indigo-600">{{ number_format($plan->price, 0) }} IQD</span>
                    <span class="text-gray-500 dark:text-gray-400">/{{ $plan->duration_days >= 30 ? 'month' : 'period' }}</span>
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

                <div class="flex items-center justify-end space-x-2 pt-4 border-t border-gray-100 dark:border-gray-700">
                    <a href="{{ route('admin.plans.edit', $plan) }}"
                       class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium border border-indigo-200 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 dark:border-indigo-800 dark:bg-indigo-900/20 dark:text-indigo-200 dark:hover:bg-indigo-900/30 transition shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-gray-900" title="{{ __('messages.edit') }}">
                        <i class="fas fa-edit"></i>
                        <span class="text-sm font-medium">{{ __('messages.edit') }}</span>
                    </a>
                    <form action="{{ route('admin.plans.destroy', $plan) }}" method="POST" class="inline"
                          onsubmit="return confirm('Delete this plan?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 dark:border-red-800 dark:bg-red-900/20 dark:text-red-200 dark:hover:bg-red-900/30 transition shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-gray-900" title="{{ __('messages.delete') }}">
                            <i class="fas fa-trash"></i>
                            <span class="text-sm font-medium">{{ __('messages.delete') }}</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-12 text-center">
            <i class="fas fa-tags text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 dark:text-gray-400">No subscription plans found</p>
            <a href="{{ route('admin.plans.create') }}" class="inline-block mt-4 text-indigo-600 hover:text-indigo-800">
                Create your first plan
            </a>
        </div>
        @endforelse
    </div>

    @if($plans->hasPages())
    <div class="flex justify-center">
        {{ $plans->links() }}
    </div>
    @endif
</div>
@endsection
