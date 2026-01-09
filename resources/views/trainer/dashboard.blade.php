@extends('layouts.app')

@section('title', __('messages.dashboard'))
@section('page-title', __('messages.dashboard'))

@section('content')
<div class="space-y-6">
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl p-8 text-white">
        <h2 class="text-2xl font-bold mb-2">{{ __('messages.welcome_back_name', ['name' => auth()->user()->name]) }}</h2>
        <p class="text-blue-100">{{ __('messages.dashboard') }}</p>
    </div>

    @if($trainer)
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- My Courses -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">{{ __('messages.nav.my_courses') }}</p>
                <p class="text-3xl font-bold text-gray-800 dark:text-gray-100 mt-1">{{ $courses->count() }}</p>
            </div>
        </div>

        <!-- Total Students -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">{{ __('messages.nav.my_students') }}</p>
                <p class="text-3xl font-bold text-gray-800 dark:text-gray-100 mt-1">{{ $totalStudents }}</p>
            </div>
        </div>

        <!-- Today's Classes -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">{{ __('messages.schedule.today') }}</p>
                <p class="text-3xl font-bold text-gray-800 dark:text-gray-100 mt-1">{{ $todaySchedules->count() }}</p>
            </div>
        </div>

        <!-- Specialty -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">{{ __('messages.trainer.specialty') }}</p>
                <p class="text-lg font-bold text-gray-800 dark:text-gray-100 mt-1">{{ $trainer->specialty ?? __('messages.general') }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Today's Schedule -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                <i class="fas fa-clock text-blue-600 mr-2"></i>{{ __('messages.nav.my_schedule') }}
            </h3>
            @if($todaySchedules->count() > 0)
            <div class="space-y-3">
                @foreach($todaySchedules as $schedule)
                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-900/40 rounded-lg">
                    <div>
                        <p class="font-semibold text-gray-900 dark:text-gray-100">{{ $schedule->course->name }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }} -
                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}
                        </p>
                    </div>
                    <span class="px-3 py-1 bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-200 rounded-full text-sm font-medium">
                        {{ __('messages.schedule.' . strtolower($schedule->day_of_week)) }}
                    </span>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                <i class="fas fa-calendar-times text-4xl text-gray-300 dark:text-gray-600 mb-3"></i>
                <p>{{ __('messages.schedule.no_classes') }}</p>
            </div>
            @endif
        </div>

        <!-- My Courses -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">{{ __('messages.nav.my_courses') }}</h3>
            @if($courses->count() > 0)
            <div class="space-y-3">
                @foreach($courses as $course)
                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-900/40 rounded-lg">
                    <div>
                        <p class="font-semibold text-gray-900 dark:text-gray-100">{{ $course->name }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ ucfirst($course->difficulty_level) }} •
                            {{ $course->max_members ?? 'Unlimited' }} max members
                        </p>
                    </div>
                    <span class="px-3 py-1 {{ $course->is_active ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-200' : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-100' }} rounded-full text-sm font-medium">
                        {{ $course->is_active ? __('messages.active') : __('messages.inactive') }}
                    </span>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                <i class="fas fa-dumbbell text-4xl text-gray-300 dark:text-gray-600 mb-3"></i>
                <p>{{ __('messages.trainer.no_courses_assigned') }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Trainer Profile Card -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">{{ __('messages.trainer.my_profile') }}</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('messages.user.email') }}</p>
                <p class="font-medium text-gray-900 dark:text-gray-100">{{ $trainer->email }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('messages.user.phone') }}</p>
                <p class="font-medium text-gray-900 dark:text-gray-100">{{ $trainer->phone ?? 'Not set' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('messages.trainer.experience') }}</p>
                <p class="font-medium text-gray-900 dark:text-gray-100">{{ $trainer->experience_years ?? 0 }} {{ __('messages.trainer.years') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('messages.status') }}</p>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $trainer->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-200' }}">
                    {{ $trainer->is_active ? __('messages.active') : __('messages.inactive') }}
                </span>
            </div>
        </div>
        @if($trainer->bio)
        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700">
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">{{ __('messages.trainer.bio') }}</p>
            <p class="text-gray-700 dark:text-gray-200">{{ $trainer->bio }}</p>
        </div>
        @endif
    </div>

    @else
    <!-- No Trainer Profile -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-12 text-center">
        <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-exclamation-triangle text-3xl text-yellow-600"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">{{ __('messages.trainer.profile_not_found') }}</h3>
        <p class="text-gray-500 dark:text-gray-400 mb-4">{{ __('messages.trainer.profile_not_setup') }}</p>
        <p class="text-sm text-gray-400 dark:text-gray-500">{{ __('messages.trainer.email_must_match', ['email' => auth()->user()->email]) }}</p>
    </div>
    @endif
</div>
@endsection
