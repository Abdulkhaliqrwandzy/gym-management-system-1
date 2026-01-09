@extends('layouts.app')

@section('title', __('messages.membership_request.my_requests'))
@section('page-title', __('messages.membership_request.my_requests'))

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <p class="text-gray-600 dark:text-gray-300">{{ __('messages.membership_request.my_requests_desc') }}</p>
        <a href="{{ route('member.plans') }}"
           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-lg">
            <i class="fas fa-plus mr-2"></i>
            {{ __('messages.membership_request.browse_plans') }}
        </a>
    </div>

    <!-- Requests Table -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-100 dark:border-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.membership_request.plan') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.membership_request.price') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.membership_request.requested_at') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.status') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.membership_request.admin_notes') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($requests as $request)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40 transition">
                        <td class="px-6 py-4">
                            <p class="font-semibold text-gray-900 dark:text-gray-100">{{ $request->subscriptionPlan->name ?? __('messages.na') }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $request->subscriptionPlan->duration_days ?? 0 }} {{ __('messages.membership_request.days') }}</p>
                        </td>
                        <td class="px-6 py-4 text-gray-900 dark:text-gray-100">
                            {{ number_format($request->subscriptionPlan->price ?? 0, 0) }} IQD
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $request->created_at->format('M d, Y') }}
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $request->created_at->format('H:i') }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $request->status === 'pending' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-200' : '' }}
                                {{ $request->status === 'approved' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200' : '' }}
                                {{ $request->status === 'rejected' ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-200' : '' }}">
                                {{ __('messages.membership_request.status_' . $request->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $request->admin_notes ?? '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                            <i class="fas fa-inbox text-4xl mb-4 text-gray-300"></i>
                            <p>{{ __('messages.membership_request.no_requests') }}</p>
                            <a href="{{ route('member.plans') }}" class="inline-block mt-4 text-indigo-600 hover:text-indigo-800">
                                {{ __('messages.membership_request.browse_plans') }}
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($requests->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">
            {{ $requests->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
