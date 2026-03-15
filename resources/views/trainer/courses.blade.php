@extends('layouts.app')

@section('title', __('messages.nav.my_courses'))
@section('page-title', __('messages.nav.my_courses'))

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl p-8 text-white">
        <h2 class="text-2xl font-bold mb-2">{{ __('messages.nav.my_courses') }}</h2>
        <p class="text-blue-100">{{ __('messages.trainer.view_manage_courses') }}</p>
    </div>

    @if(isset($trainer) && $trainer)
    <!-- Courses Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($courses as $course)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-lg transition-all duration-300">
            <div class="h-3 bg-gradient-to-r from-blue-500 to-indigo-500"></div>
            <div class="p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ $course->name }}</h3>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-2
                            {{ $course->difficulty_level === 'beginner' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200' : '' }}
                            {{ $course->difficulty_level === 'intermediate' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-200' : '' }}
                            {{ $course->difficulty_level === 'advanced' ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-200' : '' }}">
                            {{ __('messages.course.' . $course->difficulty_level) }}
                        </span>
                    </div>
                    <span class="px-3 py-1 {{ $course->is_active ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-200' : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-100' }} rounded-full text-sm font-semibold">
                        {{ $course->is_active ? __('messages.active') : __('messages.inactive') }}
                    </span>
                </div>

                @if($course->description)
                <p class="text-gray-600 dark:text-gray-300 text-sm mb-4 line-clamp-2">{{ $course->description }}</p>
                @endif

                <div class="space-y-2 text-sm text-gray-600 dark:text-gray-300">
                    <div class="flex items-center">
                        <i class="fas fa-users w-5 text-blue-500"></i>
                        <span class="ml-2">{{ __('messages.trainer.students_enrolled_count', ['count' => $course->enrollments_count ?? 0]) }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-user-friends w-5 text-blue-500"></i>
                        <span class="ml-2">{{ __('messages.trainer.max_capacity') }}: {{ $course->max_members ?? __('messages.trainer.unlimited') }}</span>
                    </div>
                    @if($course->price_per_session)
                    <div class="flex items-center">
                        <i class="fas fa-dollar-sign w-5 text-blue-500"></i>
                        <span class="ml-2">{{ number_format($course->price_per_session, 2) }} IQD {{ __('messages.trainer.per_session') }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-12 text-center">
            <i class="fas fa-dumbbell text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 dark:text-gray-400">{{ __('messages.trainer.no_courses_assigned') }}</p>
            <p class="text-gray-400 dark:text-gray-500 text-sm mt-2">{{ __('messages.trainer.contact_admin_for_courses') }}</p>
        </div>
        @endforelse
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
