@extends('layouts.app')

@section('title', __('messages.nav.courses'))
@section('page-title', __('messages.nav.courses'))

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl p-8 text-white">
        <h2 class="text-2xl font-bold mb-2">{{ __('messages.nav.courses') }}</h2>
        <p class="text-indigo-100">{{ __('messages.nav.courses') }}</p>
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

    <!-- Online Payment -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">{{ __('messages.member_courses.online_payment.title') }}</h3>
        <p class="text-gray-600 dark:text-gray-300 text-sm">
            {{ __('messages.member_courses.online_payment.description_prefix') }}
            <span class="font-semibold text-gray-900 dark:text-gray-100">FIB</span>,
            <span class="font-semibold text-gray-900 dark:text-gray-100">Q Card</span>,
            <span class="font-semibold text-gray-900 dark:text-gray-100">FastPay</span>.
        </p>
        <p class="text-gray-600 dark:text-gray-300 text-sm mt-1">
            {{ __('messages.member_courses.online_payment.number_label') }}
            <span class="font-semibold text-indigo-600 dark:text-indigo-300">0751 892 4189</span>
        </p>
    </div>

    <!-- Courses Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($courses as $course)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
            <div class="h-3 bg-gradient-to-r from-indigo-500 to-purple-500"></div>
            <div class="p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ $course->name }}</h3>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-2
                            {{ $course->difficulty_level === 'beginner' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200' : '' }}
                            {{ $course->difficulty_level === 'intermediate' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-200' : '' }}
                            {{ $course->difficulty_level === 'advanced' ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-200' : '' }}">
                            @if($course->difficulty_level === 'beginner'){{ __('messages.course.beginner') }}
                            @elseif($course->difficulty_level === 'intermediate'){{ __('messages.course.intermediate') }}
                            @else{{ __('messages.course.advanced') }}@endif
                        </span>
                    </div>
                    @if($course->price > 0)
                    <span class="text-2xl font-bold text-indigo-600">{{ number_format($course->price, 0) }} IQD</span>
                    @else
                    <span class="px-3 py-1 bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-200 rounded-full text-sm font-semibold">Free</span>
                    @endif
                </div>

                @if($course->description)
                <p class="text-gray-600 dark:text-gray-300 text-sm mb-4 line-clamp-2">{{ $course->description }}</p>
                @endif

                <div class="space-y-2 text-sm text-gray-600 dark:text-gray-300 mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-user-tie w-5 text-indigo-500"></i>
                        <span class="ml-2">{{ __('messages.course.trainer') }}: {{ $course->trainer->name ?? 'TBA' }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock w-5 text-indigo-500"></i>
                        <span class="ml-2">{{ __('messages.course.duration') }}: {{ $course->duration_minutes }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-users w-5 text-indigo-500"></i>
                        <span class="ml-2">{{ __('messages.course.capacity') }}: {{ $course->capacity }}</span>
                    </div>
                </div>

                @if(in_array($course->id, $enrolledCourseIds))
                <form action="{{ route('member.courses.unenroll', $course) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full py-3 bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-200 dark:hover:bg-red-900/50 rounded-lg font-semibold hover:bg-red-200 transition"
                            data-confirm="{{ __('messages.messages.confirm_delete') }}"
                            onclick="return confirm(this.dataset.confirm);">
                        <i class="fas fa-times mr-2"></i>{{ __('messages.course.unenroll') }}
                    </button>
                </form>
                @else
                <form action="{{ route('member.courses.enroll', $course) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg font-semibold hover:from-indigo-700 hover:to-purple-700 transition shadow-lg">
                        <i class="fas fa-plus mr-2"></i>{{ __('messages.course.enroll') }}
                    </button>
                </form>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-12 text-center">
            <i class="fas fa-dumbbell text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 dark:text-gray-400">{{ __('messages.messages.no_data') }}</p>
        </div>
        @endforelse
    </div>

    @if($courses->hasPages())
    <div class="flex justify-center">
        {{ $courses->links() }}
    </div>
    @endif
</div>
@endsection
