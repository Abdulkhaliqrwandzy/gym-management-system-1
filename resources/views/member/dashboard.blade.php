@extends('layouts.app')

@section('title', __('messages.dashboard'))
@section('page-title', __('messages.dashboard'))

@section('content')
<div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl p-6 text-white">
        <h1 class="text-2xl font-bold mb-2">{{ __('messages.welcome_back_name', ['name' => auth()->user()->name]) }}</h1>
        <p class="text-indigo-100">{{ __('messages.member.track_journey') }}</p>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <!-- Membership Status -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">{{ __('messages.nav.my_membership') }}</p>
                @if($membership)
                    <p class="text-xl font-bold text-green-600">{{ __('messages.active') }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        {{ __('messages.member.expires_on', ['date' => \Carbon\Carbon::parse($membership->end_date)->format('M d, Y')]) }}
                    </p>
                @else
                    <p class="text-xl font-bold text-red-600">{{ __('messages.inactive') }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ __('messages.membership.no_membership') }}</p>
                @endif
            </div>
        </div>

        <!-- Enrolled Courses -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">{{ __('messages.member.enrolled_courses') }}</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $enrollmentCount }}</p>
                <p class="text-xs text-indigo-600 dark:text-indigo-300 mt-1">
                    <i class="fas fa-book-open mr-1"></i>
                    {{ __('messages.member.active_enrollments') }}
                </p>
            </div>
        </div>

        <!-- Monthly Attendance -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">{{ __('messages.attendance.this_month') }}</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $attendanceCount }}</p>
                <p class="text-xs text-purple-600 dark:text-purple-300 mt-1">
                    <i class="fas fa-calendar-check mr-1"></i>
                    {{ __('messages.member.days_attended') }}
                </p>
            </div>
        </div>
    </div>

    <!-- My Courses Section -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ __('messages.nav.my_courses') }}</h3>
                <a href="{{ route('member.courses') }}" class="text-sm text-indigo-600 hover:text-indigo-700 dark:text-indigo-300 dark:hover:text-indigo-200">
                    {{ __('messages.view_all_arrow') }}
                </a>
            </div>
        </div>
        <div class="p-6">
            @if($enrollments->count() > 0)
                <div class="space-y-4">
                    @foreach($enrollments as $enrollment)
                        <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-900/40 rounded-xl">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-dumbbell text-white"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-gray-100">{{ $enrollment->course->name ?? __('messages.unknown_course') }}</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        <i class="fas fa-user mr-1"></i>
                                        {{ $enrollment->course->trainer->name ?? __('messages.unknown_trainer') }}
                                    </p>
                                </div>
                            </div>
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-sm rounded-full">
                                {{ __('messages.course.enrolled') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-gray-100 dark:bg-gray-900/40 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-book-open text-2xl text-gray-400"></i>
                    </div>
                    <p class="text-gray-500 dark:text-gray-400 mb-4">{{ __('messages.member.no_courses_yet') }}</p>
                    <a href="{{ route('member.courses') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-search mr-2"></i>
                        {{ __('messages.member.browse_courses') }}
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <a href="{{ route('member.courses') }}" class="p-4 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 hover:border-indigo-300 dark:hover:border-indigo-600 transition">
            <p class="font-medium text-gray-900 dark:text-gray-100">{{ __('messages.member.browse_courses') }}</p>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('messages.member.find_new_classes') }}</p>
        </a>
        <a href="{{ route('member.membership') }}" class="p-4 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 hover:border-indigo-300 dark:hover:border-indigo-600 transition">
            <p class="font-medium text-gray-900 dark:text-gray-100">{{ __('messages.nav.my_membership') }}</p>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('messages.member.view_your_plan') }}</p>
        </a>
        <a href="{{ route('member.attendance') }}" class="p-4 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 hover:border-indigo-300 dark:hover:border-indigo-600 transition">
            <p class="font-medium text-gray-900 dark:text-gray-100">{{ __('messages.nav.attendance') }}</p>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('messages.member.track_visits') }}</p>
        </a>
    </div>
</div>
@endsection
