@extends('layouts.app')

@section('title', __('messages.attendance.title'))
@section('page-title', __('messages.attendance.management'))

@section('content')
<div class="space-y-6">
    <!-- Today's Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100">{{ __('messages.attendance.total_checkins_today') }}</p>
                    <p class="text-3xl font-bold">{{ $todayStats['total'] }}</p>
                </div>
                <i class="fas fa-sign-in-alt text-3xl text-blue-200"></i>
            </div>
        </div>
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100">{{ __('messages.attendance.checked_out') }}</p>
                    <p class="text-3xl font-bold">{{ $todayStats['checked_out'] }}</p>
                </div>
                <i class="fas fa-sign-out-alt text-3xl text-green-200"></i>
            </div>
        </div>
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100">{{ __('messages.attendance.currently_in_gym') }}</p>
                    <p class="text-3xl font-bold">{{ $todayStats['still_in'] }}</p>
                </div>
                <i class="fas fa-running text-3xl text-orange-200"></i>
            </div>
        </div>
    </div>

    <!-- Quick Check-in -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">{{ __('messages.attendance.quick_checkin') }}</h3>
        <form action="{{ route('admin.attendance.checkin') }}" method="POST" class="flex flex-col sm:flex-row gap-4">
            @csrf
            <div class="flex-1">
                <select name="user_id" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500">
                    <option value="">{{ __('messages.attendance.select_member') }}</option>
                    @foreach($members as $member)
                    <option value="{{ $member->id }}">{{ $member->name }} ({{ $member->email }})</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition shadow-lg">
                <i class="fas fa-sign-in-alt mr-2"></i>{{ __('messages.attendance.check_in') }}
            </button>
        </form>
    </div>

    <!-- Alerts -->
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
    </div>
    @endif

    <!-- Filters -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-4">
        <form action="{{ route('admin.attendance.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="{{ __('messages.attendance.search_placeholder') }}"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <input type="date" name="date" value="{{ request('date', date('Y-m-d')) }}"
                       class="px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-indigo-500">
            </div>
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                {{ __('messages.filter') }}
            </button>
        </form>
    </div>

    <!-- Attendance Table -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-100 dark:border-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.attendance.member') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.attendance.check_in') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.attendance.check_out') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.attendance.duration') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.status') }}</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($attendances as $attendance)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white font-semibold">
                                    {{ strtoupper(substr($attendance->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div class="ml-3">
                                    <p class="font-semibold text-gray-900 dark:text-gray-100">{{ $attendance->user->name ?? __('messages.unknown') }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $attendance->user->email ?? '' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-gray-900 dark:text-gray-100">{{ $attendance->check_in ?? __('messages.na') }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $attendance->attendance_date?->format('M d, Y') ?? $attendance->attendance_date }}</p>
                        </td>
                        <td class="px-6 py-4">
                            @if($attendance->check_out)
                            <p class="text-gray-900 dark:text-gray-100">{{ $attendance->check_out }}</p>
                            @else
                            <span class="text-gray-400 dark:text-gray-500">{{ __('messages.attendance.not_yet') }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            @if($attendance->check_out && $attendance->check_in)
                                @php
                                    $checkIn = \Carbon\Carbon::parse($attendance->check_in);
                                    $checkOut = \Carbon\Carbon::parse($attendance->check_out);
                                    $duration = $checkIn->diff($checkOut);
                                @endphp
                                {{ $duration->h }}h {{ $duration->i }}m
                            @else
                                <span class="text-green-600 dark:text-green-300">{{ __('messages.attendance.in_progress') }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($attendance->check_out)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-100">
                                {{ __('messages.attendance.completed') }}
                            </span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1.5 animate-pulse"></span>
                                {{ __('messages.attendance.active') }}
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if(!$attendance->check_out)
                            <form action="{{ route('admin.attendance.checkout', $attendance) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1 bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-200 dark:hover:bg-orange-900/50 rounded-lg hover:bg-orange-200 transition text-sm">
                                    <i class="fas fa-sign-out-alt mr-1"></i>{{ __('messages.attendance.check_out') }}
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                            <i class="fas fa-clipboard-list text-4xl mb-4 text-gray-300"></i>
                            <p>{{ __('messages.attendance.no_records_for_date') }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($attendances->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700">
            {{ $attendances->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
