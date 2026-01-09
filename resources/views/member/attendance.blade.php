@extends('layouts.app')

@section('title', __('messages.member.my_attendance'))
@section('page-title', __('messages.member.my_attendance'))

@section('content')
<div class="space-y-6">
    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-indigo-200">{{ __('messages.attendance.this_month') }}</p>
                    <p class="text-4xl font-bold">{{ $thisMonthCount }}</p>
                    <p class="text-indigo-200 text-sm mt-1">{{ __('messages.member.visits') }}</p>
                </div>
                <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-check text-3xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-200">{{ __('messages.member.total_visits') }}</p>
                    <p class="text-4xl font-bold">{{ $totalCount }}</p>
                    <p class="text-green-200 text-sm mt-1">{{ __('messages.member.all_time') }}</p>
                </div>
                <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-trophy text-3xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Motivational Message -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center mr-4">
                <i class="fas fa-fire text-2xl text-yellow-500"></i>
            </div>
            <div>
                <h3 class="font-semibold text-gray-900 dark:text-gray-100">{{ __('messages.member.keep_up_great_work') }}</h3>
                <p class="text-gray-600 dark:text-gray-300 text-sm">
                    @if($thisMonthCount >= 20)
                        {{ __('messages.member.motivation.champion') }}
                    @elseif($thisMonthCount >= 12)
                        {{ __('messages.member.motivation.great_consistency') }}
                    @elseif($thisMonthCount >= 8)
                        {{ __('messages.member.motivation.good_progress') }}
                    @elseif($thisMonthCount >= 4)
                        {{ __('messages.member.motivation.nice_start') }}
                    @else
                        {{ __('messages.member.motivation.every_journey') }}
                    @endif
                </p>
            </div>
        </div>
    </div>

    <!-- Attendance History -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('messages.member.attendance_history') }}</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-900/50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.member.name') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.attendance.date') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.attendance.check_in') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.attendance.check_out') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase">{{ __('messages.attendance.duration') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($attendances as $attendance)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40 {{ $attendance->user_id === auth()->id() ? 'bg-indigo-50/50 dark:bg-indigo-900/20' : '' }}">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-{{ $attendance->user_id === auth()->id() ? 'indigo' : 'gray' }}-100 dark:bg-{{ $attendance->user_id === auth()->id() ? 'indigo' : 'gray' }}-900/40 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-{{ $attendance->user_id === auth()->id() ? 'indigo' : 'gray' }}-600 dark:text-{{ $attendance->user_id === auth()->id() ? 'indigo' : 'gray' }}-300 font-semibold text-sm">
                                        {{ strtoupper(substr($attendance->user->name ?? 'U', 0, 1)) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-gray-100">{{ $attendance->user->name ?? __('messages.unknown') }}</p>
                                    @if($attendance->user_id === auth()->id())
                                        <span class="text-xs text-indigo-600 dark:text-indigo-400">({{ __('messages.member.you') }})</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center mr-3">
                                    <span class="text-indigo-600 font-semibold text-sm">
                                        {{ \Carbon\Carbon::parse($attendance->attendance_date)->format('d') }}
                                    </span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-gray-100">{{ \Carbon\Carbon::parse($attendance->attendance_date)->format('l') }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($attendance->attendance_date)->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center text-green-600 dark:text-green-300">
                                <i class="fas fa-sign-in-alt mr-2"></i>
                                {{ $attendance->check_in ?? __('messages.na') }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($attendance->check_out)
                            <span class="inline-flex items-center text-orange-600 dark:text-orange-300">
                                <i class="fas fa-sign-out-alt mr-2"></i>
                                {{ $attendance->check_out }}
                            </span>
                            @else
                            <span class="inline-flex items-center text-gray-400 dark:text-gray-500">
                                <i class="fas fa-clock mr-2"></i>
                                {{ __('messages.member.not_recorded') }}
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($attendance->check_out && $attendance->check_in)
                                @php
                                    $checkIn = \Carbon\Carbon::parse($attendance->check_in);
                                    $checkOut = \Carbon\Carbon::parse($attendance->check_out);
                                    $duration = $checkIn->diff($checkOut);
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-200 rounded-full text-sm">
                                    <i class="fas fa-stopwatch mr-1"></i>
                                    {{ $duration->h }}h {{ $duration->i }}m
                                </span>
                            @else
                                <span class="text-gray-400 dark:text-gray-500">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                            <div class="w-16 h-16 bg-gray-100 dark:bg-gray-900/40 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-clipboard-list text-2xl text-gray-400 dark:text-gray-500"></i>
                            </div>
                            <p>{{ __('messages.member.no_attendance_records_yet') }}</p>
                            <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">{{ __('messages.member.visit_gym_to_start_tracking') }}</p>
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
