@extends('layouts.app')

@section('title', __('messages.nav.my_schedule'))
@section('page-title', __('messages.nav.my_schedule'))

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-xl p-8 text-white">
        <h2 class="text-2xl font-bold mb-2">{{ __('messages.nav.my_schedule') }}</h2>
        <p class="text-purple-100">{{ __('messages.trainer.view_weekly_schedule') }}</p>
    </div>

    @if(isset($trainer) && $trainer)
    <!-- Schedule by Day -->
    @php
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        $schedulesByDay = $schedules->groupBy('day_of_week');
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($days as $day)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="px-4 py-3 {{ strtolower(now()->format('l')) === $day ? 'bg-gradient-to-r from-purple-500 to-pink-500 text-white' : 'bg-gray-50 dark:bg-gray-900/50' }}">
                <h3 class="font-semibold {{ strtolower(now()->format('l')) === $day ? 'text-white' : 'text-gray-900 dark:text-gray-100' }}">
                    {{ __('messages.schedule.' . $day) }}
                    @if(strtolower(now()->format('l')) === $day)
                    <span class="ml-2 text-xs bg-white text-purple-600 px-2 py-0.5 rounded-full">{{ __('messages.schedule.today') }}</span>
                    @endif
                </h3>
            </div>
            <div class="p-4">
                @if(isset($schedulesByDay[$day]) && $schedulesByDay[$day]->count() > 0)
                <div class="space-y-3">
                    @foreach($schedulesByDay[$day] as $schedule)
                    <div class="p-3 bg-gray-50 dark:bg-gray-900/40 rounded-lg">
                        <p class="font-semibold text-gray-900 dark:text-gray-100">{{ $schedule->course->name ?? __('messages.unknown') }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            <i class="fas fa-clock mr-1"></i>
                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }} -
                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}
                        </p>
                        @if($schedule->location)
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            <i class="fas fa-map-marker-alt mr-1"></i>
                            {{ $schedule->location }}
                        </p>
                        @endif
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-gray-400 dark:text-gray-500 text-sm text-center py-4">{{ __('messages.schedule.no_classes') }}</p>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <!-- All Schedules Table -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('messages.schedule.all_scheduled_classes') }}</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-100 dark:border-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">{{ __('messages.trainer.course') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">{{ __('messages.schedule.day') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">{{ __('messages.schedule.time') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">{{ __('messages.schedule.location') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">{{ __('messages.status') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($schedules as $schedule)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40 transition">
                        <td class="px-6 py-4">
                            <span class="font-medium text-gray-900 dark:text-gray-100">{{ $schedule->course->name ?? __('messages.unknown') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ strtolower(now()->format('l')) === $schedule->day_of_week ? 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-100' }}">
                                {{ __('messages.schedule.' . strtolower($schedule->day_of_week)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }} -
                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $schedule->location ?? __('messages.schedule.not_specified') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $schedule->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-100' }}">
                                {{ $schedule->is_active ? __('messages.active') : __('messages.inactive') }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                            <i class="fas fa-calendar-times text-4xl text-gray-300 mb-4"></i>
                            <p>{{ __('messages.schedule.no_schedules_found') }}</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-12 text-center">
        <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-exclamation-triangle text-3xl text-yellow-600"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">{{ __('messages.trainer.profile_not_found') }}</h3>
        <p class="text-gray-500 dark:text-gray-400">{{ __('messages.trainer.profile_contact_admin') }}</p>
    </div>
    @endif
</div>
@endsection
