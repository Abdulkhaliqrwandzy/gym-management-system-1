@extends('layouts.app')

@section('title', __('messages.membership_request.title'))
@section('page-title', __('messages.membership_request.title'))

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-gray-600 dark:text-gray-300">{{ __('messages.membership_request.admin_desc') }}</p>
            @if($pendingCount > 0)
            <p class="text-sm text-yellow-600 dark:text-yellow-400 mt-1">
                <i class="fas fa-clock mr-1"></i>
                {{ __('messages.membership_request.pending_count', ['count' => $pendingCount]) }}
            </p>
            @endif
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-4">
        <form action="{{ route('admin.membership-requests.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="{{ __('messages.membership_request.search_placeholder') }}"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500">
            </div>
            <select name="status" class="px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500">
                <option value="">{{ __('messages.membership_request.all_status') }}</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>{{ __('messages.membership_request.status_pending') }}</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>{{ __('messages.membership_request.status_approved') }}</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>{{ __('messages.membership_request.status_rejected') }}</option>
            </select>
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                {{ __('messages.filter') }}
            </button>
        </form>
    </div>

    <!-- Requests Table -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-100 dark:border-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.membership_request.member') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.membership_request.plan') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.membership_request.requested_at') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.status') }}</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($requests as $request)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40 transition {{ $request->isPending() ? 'bg-yellow-50/50 dark:bg-yellow-900/10' : '' }}">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white font-semibold">
                                    {{ strtoupper(substr($request->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div class="ml-3">
                                    <p class="font-semibold text-gray-900 dark:text-gray-100">{{ $request->user->name ?? __('messages.na') }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $request->user->email ?? '' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-gray-900 dark:text-gray-100">{{ $request->subscriptionPlan->name ?? __('messages.na') }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ number_format($request->subscriptionPlan->price ?? 0, 0) }} IQD</p>
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $request->created_at->format('M d, Y') }}
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $request->created_at->diffForHumans() }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $request->status === 'pending' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-200' : '' }}
                                {{ $request->status === 'approved' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200' : '' }}
                                {{ $request->status === 'rejected' ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-200' : '' }}">
                                {{ __('messages.membership_request.status_' . $request->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if($request->isPending())
                            <div class="flex items-center justify-end space-x-2">
                                <form action="{{ route('admin.membership-requests.approve', $request) }}" method="POST" class="inline"
                                      onsubmit="return confirm('{{ __('messages.membership_request.confirm_approve') }}');">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium border border-green-200 bg-green-50 text-green-700 hover:bg-green-100 dark:border-green-800 dark:bg-green-900/20 dark:text-green-200 dark:hover:bg-green-900/30 transition shadow-sm">
                                        <i class="fas fa-check"></i>
                                        <span>{{ __('messages.membership_request.approve') }}</span>
                                    </button>
                                </form>
                                <form action="{{ route('admin.membership-requests.reject', $request) }}" method="POST" class="inline"
                                      onsubmit="return confirm('{{ __('messages.membership_request.confirm_reject') }}');">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 dark:border-red-800 dark:bg-red-900/20 dark:text-red-200 dark:hover:bg-red-900/30 transition shadow-sm">
                                        <i class="fas fa-times"></i>
                                        <span>{{ __('messages.membership_request.reject') }}</span>
                                    </button>
                                </form>
                            </div>
                            @else
                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                @if($request->approved_at)
                                {{ $request->approved_at->format('M d, Y') }}
                                @endif
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                            <i class="fas fa-inbox text-4xl mb-4 text-gray-300"></i>
                            <p>{{ __('messages.membership_request.no_requests') }}</p>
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
